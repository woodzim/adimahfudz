<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Gallery;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q');
        
        Log::info('SearchController accessed', [
            'query' => $query,
            'request_all' => $request->all(),
            'has_query' => !empty($query)
        ]);
        
        if (!$query || strlen($query) < 2) {
            Log::warning('Search query too short', ['query' => $query]);
            return response()->json([
                'success' => false,
                'message' => 'Kata kunci terlalu pendek'
            ]);
        }

        $results = [];
        
        try {
            // 1. Search News
            Log::info('Searching news...');
            $newsResults = $this->searchNews($query);
            Log::info('News results found', ['count' => count($newsResults)]);
            
            // 2. Search Gallery
            Log::info('Searching gallery...');
            $galleryResults = $this->searchGallery($query);
            Log::info('Gallery results found', ['count' => count($galleryResults)]);
            
            // 3. Search Regulations
            Log::info('Searching regulations...');
            $regulationResults = $this->searchRegulations($query);
            Log::info('Regulation results found', ['count' => count($regulationResults)]);
            
            // 4. Search Static Pages
            Log::info('Searching static pages...');
            $pageResults = $this->searchStaticPages($query);
            Log::info('Page results found', ['count' => count($pageResults)]);
            
            // Gabungkan semua hasil
            $results = array_merge(
                $newsResults,
                $galleryResults,
                $regulationResults,
                $pageResults
            );
            
            Log::info('Total results before sorting', ['count' => count($results)]);
            
            // Sort by relevance (simplified - title match first)
            usort($results, function($a, $b) {
                return ($b['relevance'] ?? 0) <=> ($a['relevance'] ?? 0);
            });

            // Batasi total hasil
            $results = array_slice($results, 0, 10);
            
            Log::info('Final results', [
                'total' => count($results),
                'sample' => array_map(function($r) {
                    return ['type' => $r['type'] ?? 'unknown', 'title' => substr($r['title'] ?? '', 0, 30)];
                }, $results)
            ]);

        } catch (\Exception $e) {
            Log::error('Error in search controller', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mencari',
                'error' => config('app.debug') ? $e->getMessage() : null
            ]);
        }

        return response()->json([
            'success' => true,
            'query' => $query,
            'results' => $results,
            'total' => count($results)
        ]);
    }

    private function searchNews($query)
    {
        try {
            $newsResults = News::where('publish_status', 'published')
                ->whereNotNull('publish_date')
                ->where('publish_date', '<=', Carbon::now())
                ->where(function($q) use ($query) {
                    $q->where('title', 'like', '%' . $query . '%')
                      ->orWhere('desc', 'like', '%' . $query . '%')
                      ->orWhere('content', 'like', '%' . $query . '%')
                      ->orWhere('caption', 'like', '%' . $query . '%');
                })
                ->with('category')
                ->limit(5)
                ->get()
                ->map(function($item) use ($query) {
                    // Calculate relevance score
                    $relevance = 0;
                    $lowerTitle = strtolower($item->title);
                    $lowerQuery = strtolower($query);
                    
                    // Exact match in title gets highest score
                    if (strpos($lowerTitle, $lowerQuery) !== false) {
                        $relevance += 100;
                    }
                    
                    // Partial word matches
                    $words = explode(' ', $lowerQuery);
                    foreach ($words as $word) {
                        if (strlen($word) > 2 && strpos($lowerTitle, $word) !== false) {
                            $relevance += 30;
                        }
                    }
                    
                    // Highlight matching text
                    $highlightedTitle = $this->highlightText($item->title, $query);
                    $description = $item->desc ?? substr(strip_tags($item->content), 0, 150);
                    $highlightedDescription = $this->highlightText($description, $query);
                    
                    return [
                        'type' => 'berita',
                        'title' => $item->title,
                        'highlighted_title' => $highlightedTitle,
                        'description' => $description . '...',
                        'highlighted_description' => $highlightedDescription,
                        'url' => url('/berita/' . $item->slug),
                        'image' => $item->thumbnail ? asset('storage/' . $item->thumbnail) : $this->getFallbackImage(),
                        'date' => $item->publish_date ? $item->publish_date->format('d M Y') : null,
                        'category' => $item->category ? $item->category->name : null,
                        'icon' => 'newspaper',
                        'relevance' => $relevance
                    ];
                })->toArray();
                
            return $newsResults;
            
        } catch (\Exception $e) {
            Log::error('Error in searchNews', [
                'error' => $e->getMessage(),
                'query' => $query
            ]);
            return [];
        }
    }

    private function searchGallery($query)
    {
        try {
            $galleryResults = Gallery::where(function($q) use ($query) {
                    $q->where('title', 'like', '%' . $query . '%')
                      ->orWhere('description', 'like', '%' . $query . '%');
                })
                ->with('category')
                ->limit(5)
                ->get()
                ->map(function($item) use ($query) {
                    // Calculate relevance
                    $relevance = 0;
                    $lowerTitle = strtolower($item->title);
                    $lowerQuery = strtolower($query);
                    
                    if (strpos($lowerTitle, $lowerQuery) !== false) {
                        $relevance += 100;
                    }
                    
                    // Highlight
                    $highlightedTitle = $this->highlightText($item->title, $query);
                    $highlightedDescription = $this->highlightText($item->description ?? '', $query);
                    
                    return [
                        'type' => 'galeri',
                        'title' => $item->title,
                        'highlighted_title' => $highlightedTitle,
                        'description' => $item->description ?? 'Foto dokumentasi',
                        'highlighted_description' => $highlightedDescription,
                        'url' => url('/galeri'), // Bisa diarahkan ke halaman galeri dengan filter
                        'image' => $item->image ? asset('storage/' . $item->image) : $this->getFallbackImage(),
                        'date' => $item->date ? Carbon::parse($item->date)->format('d M Y') : null,
                        'category' => $item->category ? $item->category->name : null,
                        'icon' => 'photo',
                        'relevance' => $relevance
                    ];
                })->toArray();
                
            return $galleryResults;
            
        } catch (\Exception $e) {
            Log::error('Error in searchGallery', [
                'error' => $e->getMessage(),
                'query' => $query
            ]);
            return [];
        }
    }

    private function searchRegulations($query)
    {
        try {
            // Get regulations from array (mimic RegulationController)
            $regulations = $this->getRegulationsData();
            
            $regulationResults = [];
            foreach ($regulations as $regulation) {
                // Check if matches query
                $matches = stripos($regulation['title'], $query) !== false ||
                          stripos($regulation['type'], $query) !== false ||
                          stripos((string)$regulation['number'], $query) !== false ||
                          stripos((string)$regulation['year'], $query) !== false;
                
                if ($matches) {
                    // Calculate relevance
                    $relevance = 0;
                    if (stripos($regulation['title'], $query) !== false) {
                        $relevance += 100;
                    }
                    
                    $highlightedTitle = $this->highlightText($regulation['title'], $query);
                    
                    $regulationResults[] = [
                        'type' => 'regulasi',
                        'title' => $regulation['title'],
                        'highlighted_title' => $highlightedTitle,
                        'description' => $regulation['type'] . ' Nomor ' . $regulation['number'] . ' Tahun ' . $regulation['year'],
                        'highlighted_description' => $this->highlightText(
                            $regulation['type'] . ' Nomor ' . $regulation['number'] . ' Tahun ' . $regulation['year'], 
                            $query
                        ),
                        'url' => url('/regulasi/' . $regulation['slug']),
                        'view_url' => url('/regulasi/' . $regulation['slug'] . '/view'),
                        'download_url' => url('/files/' . $regulation['file']),
                        'image' => asset('images/logo.webp'), // Default image
                        'date' => $regulation['date'],
                        'icon' => 'document-text',
                        'relevance' => $relevance
                    ];
                    
                    // Limit to 5 results
                    if (count($regulationResults) >= 5) {
                        break;
                    }
                }
            }
            
            return $regulationResults;
            
        } catch (\Exception $e) {
            Log::error('Error in searchRegulations', [
                'error' => $e->getMessage(),
                'query' => $query
            ]);
            return [];
        }
    }

    private function getRegulationsData()
    {
        // Direct array data (mimic RegulationController)
        return [
            [
                'id' => 0,
                'date' => '28 Oktober 2024',
                'title' => 'UNDANG-UNDANG NOMOR 66 TAHUN 2024',
                'type' => 'Undang-Undang',
                'number' => '66',
                'year' => '2024',
                'file' => 'uu-66-2024.pdf',
                'slug' => 'undang-undang-nomor-66-tahun-2024'
            ],
            [
                'id' => 1,
                'date' => '20 Oktober 2009',
                'title' => 'PERATURAN PEMERINTAH REPUBLIK INDONESIA NOMOR 61 TAHUN 2009',
                'type' => 'Peraturan Pemerintah',
                'number' => '61',
                'year' => '2009',
                'file' => 'pp-61-2009.pdf',
                'slug' => 'peraturan-pemerintah-nomor-61-tahun-2009'
            ],
            [
                'id' => 2,
                'date' => '2 Februari 2021',
                'title' => 'PERATURAN PEMERINTAH REPUBLIK INDONESIA NOMOR 31 TAHUN 2021',
                'type' => 'Peraturan Pemerintah',
                'number' => '31',
                'year' => '2021',
                'file' => 'pp-31-2021.pdf',
                'slug' => 'peraturan-pemerintah-nomor-31-tahun-2021'
            ],
            [
                'id' => 3,
                'date' => '1 April 2021',
                'title' => 'PERATURAN MENTERI PERHUBUNGAN REPUBLIK INDONESIA NOMOR PM 12 TAHUN 2021',
                'type' => 'Peraturan Menteri',
                'number' => '12',
                'year' => '2021',
                'file' => 'pm-12-2021.pdf',
                'slug' => 'peraturan-menteri-nomor-12-tahun-2021'
            ],
            [
                'id' => 4,
                'date' => '16 Juni 2021',
                'title' => 'PERATURAN MENTERI PERHUBUNGAN REPUBLIK INDONESIA NOMOR PM 59 TAHUN 2021',
                'type' => 'Peraturan Menteri',
                'number' => '59',
                'year' => '2021',
                'file' => 'pm-59-2021.pdf',
                'slug' => 'peraturan-menteri-nomor-59-tahun-2021'
            ],
            [
                'id' => 5,
                'date' => '17 Mei 1989',
                'title' => 'KEPMENHUB NO. KP 6 TAHUN 1989',
                'type' => 'Keputusan Menteri',
                'number' => '6',
                'year' => '1989',
                'file' => 'kp-6-1989.pdf',
                'slug' => 'kepmenhub-kp-6-tahun-1989'
            ],
            [
                'id' => 6,
                'date' => '9 Februari 2023',
                'title' => 'Skep Penetapan DEPALINDO Sebagai ALB KADIN Indonesia',
                'type' => 'Surat Keputusan',
                'number' => '-',
                'year' => '2023',
                'file' => 'skep-alb-kadin.pdf',
                'slug' => 'skep-penetapan-DEPALINDO-sebagai-alb-kadin-indonesia'
            ]
        ];
    }

    private function searchStaticPages($query)
    {
        $pages = [
            [
                'type' => 'halaman',
                'title' => 'Beranda',
                'description' => 'Halaman utama DEPALINDO',
                'url' => url('/'),
                'icon' => 'home'
            ],
            [
                'type' => 'halaman',
                'title' => 'Tentang DEPALINDO',
                'description' => 'Profil dan sejarah DEPALINDO',
                'url' => url('/tentang'),
                'icon' => 'information-circle'
            ],
            [
                'type' => 'halaman',
                'title' => 'Struktur Organisasi',
                'description' => 'Struktur kepengurusan DEPALINDO',
                'url' => url('/struktur-organisasi'),
                'icon' => 'user-group'
            ],
            [
                'type' => 'halaman',
                'title' => 'Regulasi',
                'description' => 'Peraturan dan kebijakan',
                'url' => url('/regulasi'),
                'icon' => 'document-text'
            ],
            [
                'type' => 'halaman',
                'title' => 'Berita',
                'description' => 'Berita dan informasi terbaru',
                'url' => url('/berita'),
                'icon' => 'newspaper'
            ],
            [
                'type' => 'halaman',
                'title' => 'Galeri',
                'description' => 'Foto dan dokumentasi kegiatan',
                'url' => url('/galeri'),
                'icon' => 'photo'
            ],
            [
                'type' => 'halaman',
                'title' => 'Kontak',
                'description' => 'Hubungi kami',
                'url' => url('/kontak'),
                'icon' => 'phone'
            ]
        ];

        // Filter berdasarkan query
        $filteredPages = array_filter($pages, function($page) use ($query) {
            $lowerQuery = strtolower($query);
            $lowerTitle = strtolower($page['title']);
            $lowerDesc = strtolower($page['description']);
            
            return strpos($lowerTitle, $lowerQuery) !== false || 
                   strpos($lowerDesc, $lowerQuery) !== false;
        });

        // Tambahkan highlight dan relevance
        return array_map(function($page) use ($query) {
            $relevance = 0;
            $lowerTitle = strtolower($page['title']);
            $lowerQuery = strtolower($query);
            
            if (strpos($lowerTitle, $lowerQuery) !== false) {
                $relevance = 100;
            }
            
            $page['highlighted_title'] = $this->highlightText($page['title'], $query);
            $page['highlighted_description'] = $this->highlightText($page['description'], $query);
            $page['relevance'] = $relevance;
            $page['image'] = asset('images/logo.webp'); // Default image
            
            return $page;
        }, array_values($filteredPages));
    }

    /**
     * Highlight text that matches the query
     */
    private function highlightText($text, $query)
    {
        if (empty($text) || empty($query)) {
            return htmlspecialchars($text);
        }

        $text = htmlspecialchars($text);
        $pattern = '/(' . preg_quote(htmlspecialchars($query), '/') . ')/i';
        $replacement = '<mark class="bg-yellow-200 text-yellow-900 px-1 rounded">$1</mark>';
        
        return preg_replace($pattern, $replacement, $text);
    }

    private function getFallbackImage()
    {
        return asset('images/logo.webp');
    }
}