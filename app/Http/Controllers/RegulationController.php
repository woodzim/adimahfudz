<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\SeoService; // ADD THIS LINE

class RegulationController extends Controller
{
    public function index()
    {
        $regulations = $this->getRegulations();
        
        $seo = SeoService::forRegulation(); // USE SEO SERVICE
        
        return view('landing.regulations.index', compact('regulations', 'seo'));
    }

    public function show($slug)
    {
        $regulations = $this->getRegulations();
        $regulation = collect($regulations)->firstWhere('slug', $slug);

        if (!$regulation) {
            abort(404, 'Regulasi tidak ditemukan');
        }

        $seo = SeoService::forRegulation($regulation); // USE SEO SERVICE
        
        return view('landing.regulations.index', compact('regulation', 'seo'));
    }

    public function viewPdf($slug)
    {
        $regulations = $this->getRegulations();
        
        // Find regulation by slug
        $regulation = collect($regulations)->firstWhere('slug', $slug);

        if (!$regulation) {
            abort(404, 'Regulasi tidak ditemukan');
        }

        $filename = $regulation['file'];
        $path = public_path('files/' . $filename);

        if (!file_exists($path)) {
            abort(404, 'File PDF tidak ditemukan.');
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }

    private function getRegulations(): array
    {
        $regulations = [
            [
                'id' => 0,
                'date' => '28 Oktober 2024',
                'title' => 'UNDANG-UNDANG NOMOR 66 TAHUN 2024',
                'type' => 'Undang-Undang',
                'number' => '66',
                'year' => '2024',
                'file' => 'uu-66-2024.pdf',
                'tentang' => 'Perubahan Ketiga atas Undang-Undang Nomor 17 Tahun 2009 Tentang Pelayaran'
            ],
            [
                'id' => 1,
                'date' => '20 Oktober 2009',
                'title' => 'PERATURAN PEMERINTAH REPUBLIK INDONESIA NOMOR 61 TAHUN 2009',
                'type' => 'Peraturan Pemerintah',
                'number' => '61',
                'year' => '2009',
                'file' => 'pp-61-2009.pdf',
                'tentang' => 'Kepelabuhan'
            ],
            [
                'id' => 2,
                'date' => '2 Februari 2021',
                'title' => 'PERATURAN PEMERINTAH REPUBLIK INDONESIA NOMOR 31 TAHUN 2021',
                'type' => 'Peraturan Pemerintah',
                'number' => '31',
                'year' => '2021',
                'file' => 'pp-31-2021.pdf',
                'tentang' => 'Penyelenggaraan Bidang Pelayaran'
            ],
            [
                'id' => 3,
                'date' => '1 April 2021',
                'title' => 'PERATURAN MENTERI PERHUBUNGAN REPUBLIK INDONESIA NOMOR PM 12 TAHUN 2021',
                'type' => 'Peraturan Menteri',
                'number' => '12',
                'year' => '2021',
                'file' => 'pm-12-2021.pdf',
                'tentang' => 'Standar Kegiatan Usaha dan Produk Pada Penyelenggaraan Perizinan Berusaha Berbasis Risiko Sektor Transportasi'
            ],
            [
                'id' => 4,
                'date' => '16 Juni 2021',
                'title' => 'PERATURAN MENTERI PERHUBUNGAN REPUBLIK INDONESIA NOMOR PM 59 TAHUN 2021',
                'type' => 'Peraturan Menteri',
                'number' => '59',
                'year' => '2021',
                'file' => 'pm-59-2021.pdf',
                'tentang' => 'Penyelenggaraan Usaha Jasa Terkait Dengan Angkutan Di Perairan'
            ],
            [
                'id' => 5,
                'date' => '17 Mei 1989',
                'title' => 'KEPMENHUB NO. KP 6 TAHUN 1989',
                'type' => 'Keputusan Menteri',
                'number' => '6',
                'year' => '1989',
                'file' => 'kp-6-1989.pdf',
                'tentang' => 'Asosisasi Perusahaan Bongkat Muat Indonesia'
            ],
            [
                'id' => 6,
                'date' => '9 Februari 2023',
                'title' => 'Skep Penetapan DEPALINDO Sebagai ALB KADIN Indonesia',
                'type' => 'Surat Keputusan',
                'number' => '-',
                'year' => '2023',
                'file' => 'skep-alb-kadin.pdf',
                'tentang' => 'Penetapan Asosiasi Perusahaan Bongkar Muat Indonesia (DEPALINDO) Sebagai Anggota Luar Biasa Kamar Dagang dan Industri'
            ]
        ];

        // Add slug to each regulation
        foreach ($regulations as &$regulation) {
            $regulation['slug'] = $this->generateSlug($regulation['title'], $regulation['type'], $regulation['number'], $regulation['year']);
        }

        return $regulations;
    }

    /**
     * Generate SEO-friendly slug from regulation data
     */
    private function generateSlug($title, $type, $number, $year): string
    {
        // Create a readable slug format: type-nomor-number-tahun-year
        $slug = Str::slug($type) . '-nomor-' . $number . '-tahun-' . $year;
        
        return $slug;
    }
}