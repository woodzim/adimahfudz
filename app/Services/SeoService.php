<?php

namespace App\Services;

use Illuminate\Support\Str;

class SeoService
{
    public static function generate($type = 'website', $data = [])
    {
        $currentUrl = url()->current();
        
        $defaults = [
            'title' => 'Dewan Pengguna Angkutan & Logistik Indonesia - DEPALINDO',
            'description' => 'DEPALINDO adalah Dewan Pengguna Angkutan & Logistik Indonesia yang berfokus pada pengembangan industri bongkar muat nasional.',
            'url' => $currentUrl,
            'image' => asset('images/logodepalindo.png'),
            'type' => $type,
            'robots' => 'index, follow',
            'keywords' => 'bongkar muat, logistik, pelabuhan, indonesia, depalindo, asosiasi',
            'author' => 'DEPALINDO',
            'locale' => 'id_ID',
            'site_name' => 'DEPALINDO - Dewan Pengguna Angkutan & Logistik Indonesia'
        ];

        // Merge with provided data
        $seo = array_merge($defaults, $data);

        return $seo;
    }

    public static function forHome()
    {
        return self::generate('website', [
            'title' => 'Beranda - Dewan Pengguna Angkutan & Logistik Indonesia (DEPALINDO)',
            'description' => 'Dewan Pengguna Angkutan & Logistik Indonesia (DEPALINDO) - Organisasi profesional yang menaungi perusahaan bongkar muat di seluruh Indonesia.',
        ]);
    }

    public static function forAbout()
    {
        return self::generate('website', [
            'title' => 'Tentang Kami - DEPALINDO',
            'description' => 'Profil, sejarah, dan visi misi Dewan Pengguna Angkutan & Logistik Indonesia (DEPALINDO).',
        ]);
    }

    public static function forStructure()
    {
        return self::generate('website', [
            'title' => 'Struktur Organisasi - DEPALINDO',
            'description' => 'Struktur organisasi dan kepengurusan Dewan Pengguna Angkutan & Logistik Indonesia (DEPALINDO).',
        ]);
    }

    public static function forContact()
    {
        return self::generate('website', [
            'title' => 'Kontak Kami - DEPALINDO',
            'description' => 'Hubungi Dewan Pengguna Angkutan & Logistik Indonesia (DEPALINDO) untuk informasi dan kerjasama.',
        ]);
    }

    public static function forNews($news = null)
    {
        if ($news) {
            return self::generate('article', [
                'title' => $news->title . ' - Berita DEPALINDO',
                'description' => $news->desc ?? Str::limit(strip_tags($news->content), 160),
                'url' => route('news.show', ['slug' => $news->slug]),
                'image' => $news->thumbnail ? asset('storage/' . $news->thumbnail) : asset('images/logodepalindo.png'),
                'published_time' => $news->publish_date ? $news->publish_date->toIso8601String() : null,
                'modified_time' => $news->updated_at->toIso8601String(),
                'tags' => implode(', ', is_array($news->tags) ? $news->tags : json_decode($news->tags ?? '[]', true) ?? []),
                'author' => $news->author ? $news->author->name : 'DEPALINDO'
            ]);
        }

        return self::generate('website', [
            'title' => 'Berita & Informasi - DEPALINDO',
            'description' => 'Berita terkini, informasi, dan update seputar industri bongkar muat dan kegiatan DEPALINDO.',
            'url' => route('news.index')
        ]);
    }

    public static function forNewsSearch($searchTerm)
    {
        return self::generate('website', [
            'title' => "Hasil Pencarian: '{$searchTerm}' - Berita DEPALINDO",
            'description' => "Hasil pencarian berita untuk '{$searchTerm}' di Dewan Pengguna Angkutan & Logistik Indonesia.",
            'url' => route('news.index', ['search' => $searchTerm])
        ]);
    }

    public static function forNewsCategory($categoryName)
    {
        return self::generate('website', [
            'title' => "Berita Kategori {$categoryName} - DEPALINDO",
            'description' => "Kumpulan berita dan informasi tentang {$categoryName} dari Dewan Pengguna Angkutan & Logistik Indonesia.",
            'url' => route('news.index', ['category' => $categoryName])
        ]);
    }

    public static function forGallery()
    {
        return self::generate('website', [
            'title' => 'Galeri Kegiatan - DEPALINDO',
            'description' => 'Dokumentasi kegiatan, acara, dan aktivitas Dewan Pengguna Angkutan & Logistik Indonesia (DEPALINDO).',
            'url' => route('gallery.index')
        ]);
    }

    public static function forGallerySearch($searchTerm)
    {
        return self::generate('website', [
            'title' => "Hasil Pencarian: '{$searchTerm}' - Galeri DEPALINDO",
            'description' => "Hasil pencarian galeri untuk '{$searchTerm}' di Dewan Pengguna Angkutan & Logistik Indonesia.",
            'url' => route('gallery.index', ['search' => $searchTerm])
        ]);
    }

    public static function forRegulation($regulation = null)
    {
        if ($regulation) {
            return self::generate('article', [
                'title' => $regulation['title'] . ' - Regulasi DEPALINDO',
                'description' => 'Baca ' . $regulation['type'] . ' Nomor ' . $regulation['number'] . ' Tahun ' . $regulation['year'] . ' - ' . $regulation['title'],
                'url' => url()->current(),
                'published_time' => isset($regulation['date']) ? date('c', strtotime($regulation['date'])) : null,
                'tags' => $regulation['type'] . ', regulasi, peraturan, DEPALINDO',
                'author' => 'Pemerintah Indonesia'
            ]);
        }

        return self::generate('website', [
            'title' => 'Regulasi & Peraturan - DEPALINDO',
            'description' => 'Kumpulan regulasi, peraturan, dan kebijakan terkait industri bongkar muat di Indonesia.',
            'url' => route('regulations.index')
        ]);
    }

    public static function getNewsStructuredData($news)
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $news->title,
            'description' => $news->desc ?? Str::limit(strip_tags($news->content), 160),
            'image' => $news->thumbnail ? [asset('storage/' . $news->thumbnail)] : [asset('images/logodepalindo.png')],
            'datePublished' => $news->publish_date ? $news->publish_date->toIso8601String() : null,
            'dateModified' => $news->updated_at->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => $news->author ? $news->author->name : 'DEPALINDO',
                'url' => url('/')
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'DEPALINDO',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logodepalindo.png')
                ]
            ]
        ];
    }
}