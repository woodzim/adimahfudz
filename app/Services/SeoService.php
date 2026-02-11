<?php

namespace App\Services;

use Illuminate\Support\Str;

class SeoService
{
    public static function generate($type = 'website', $data = [])
    {
        $currentUrl = url()->current();
        
        $defaults = [
            'title' => 'ADI MAHFUDZ WUHADJI',
            'description' => 'ADI MAHFUDZ WUHADJI - Bridging the Gap Between Industry Needs and Human Capital Competence',
            'url' => $currentUrl,
            'image' => asset('images/logoadimahfudz.png'),
            'type' => $type,
            'robots' => 'index, follow',
            'keywords' => 'bongkar muat, logistik, pelabuhan, indonesia, adi mahfudz, asosiasi',
            'author' => 'ADI MAHFUDZ WUHADJI',
            'locale' => 'id_ID',
            'site_name' => 'ADI MAHFUDZ WUHADJI - Bridging the Gap Between Industry Needs and Human Capital Competence'
        ];

        // Merge with provided data
        $seo = array_merge($defaults, $data);

        return $seo;
    }

    public static function forHome()
    {
        return self::generate('website', [
            'title' => 'ADI MAHFUDZ WUHADJI',
            'description' => 'ADI MAHFUDZ WUHADJI - Bridging the Gap Between Industry Needs and Human Capital Competence.',
        ]);
    }

    public static function forAbout()
    {
        return self::generate('website', [
            'title' => 'Tentang - ADI MAHFUDZ WUHADJI',
            'description' => 'Profil ADI MAHFUDZ WUHADJI.',
        ]);
    }

    public static function forStructure()
    {
        return self::generate('website', [
            'title' => 'Struktur Organisasi - ADI MAHFUDZ WUHADJI',
            'description' => 'Struktur organisasi dan kepengurusan ADI MAHFUDZ WUHADJI.',
        ]);
    }

    public static function forContact()
    {
        return self::generate('website', [
            'title' => 'Kontak Kami - ADI MAHFUDZ WUHADJI',
            'description' => 'Hubungi ADI MAHFUDZ WUHADJI untuk informasi dan kerjasama.',
        ]);
    }

    public static function forNews($news = null)
    {
        if ($news) {
            return self::generate('article', [
                'title' => $news->title . ' - Berita ADI MAHFUDZ WUHADJI',
                'description' => $news->desc ?? Str::limit(strip_tags($news->content), 160),
                'url' => route('news.show', ['slug' => $news->slug]),
                'image' => $news->thumbnail ? asset('storage/' . $news->thumbnail) : asset('images/logoadimahfudz.png'),
                'published_time' => $news->publish_date ? $news->publish_date->toIso8601String() : null,
                'modified_time' => $news->updated_at->toIso8601String(),
                'tags' => implode(', ', is_array($news->tags) ? $news->tags : json_decode($news->tags ?? '[]', true) ?? []),
                'author' => $news->author ? $news->author->name : 'ADI MAHFUDZ WUHADJI'
            ]);
        }

        return self::generate('website', [
            'title' => 'Berita & Informasi - ADI MAHFUDZ WUHADJI',
            'description' => 'Berita terkini, informasi, dan update seputar industri bongkar muat dan kegiatan ADI MAHFUDZ WUHADJI.',
            'url' => route('news.index')
        ]);
    }

    public static function forNewsSearch($searchTerm)
    {
        return self::generate('website', [
            'title' => "Hasil Pencarian: '{$searchTerm}' - Berita ADI MAHFUDZ WUHADJI",
            'description' => "Hasil pencarian berita untuk '{$searchTerm}' di ADI MAHFUDZ WUHADJI.",
            'url' => route('news.index', ['search' => $searchTerm])
        ]);
    }

    public static function forNewsCategory($categoryName)
    {
        return self::generate('website', [
            'title' => "Berita Kategori {$categoryName} - ADI MAHFUDZ WUHADJI",
            'description' => "Kumpulan berita dan informasi tentang {$categoryName} dari ADI MAHFUDZ WUHADJI.",
            'url' => route('news.index', ['category' => $categoryName])
        ]);
    }

    public static function forGallery()
    {
        return self::generate('website', [
            'title' => 'Galeri Kegiatan - ADI MAHFUDZ WUHADJI',
            'description' => 'Dokumentasi kegiatan, acara, dan aktivitas ADI MAHFUDZ WUHADJI.',
            'url' => route('gallery.index')
        ]);
    }

    public static function forGallerySearch($searchTerm)
    {
        return self::generate('website', [
            'title' => "Hasil Pencarian: '{$searchTerm}' - Galeri ADI MAHFUDZ WUHADJI",
            'description' => "Hasil pencarian galeri untuk '{$searchTerm}' di ADI MAHFUDZ WUHADJI.",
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
            'image' => $news->thumbnail ? [asset('storage/' . $news->thumbnail)] : [asset('images/logoadimahfudz.png')],
            'datePublished' => $news->publish_date ? $news->publish_date->toIso8601String() : null,
            'dateModified' => $news->updated_at->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => $news->author ? $news->author->name : 'ADI MAHFUDZ WUHADJI',
                'url' => url('/')
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'ADI MAHFUDZ WUHADJI',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logoadimahfudz.png')
                ]
            ]
        ];
    }
}