<?php

namespace App\Controllers;

use Config\App;

class Informasi extends BaseController
{

    protected $config;

    public function __construct()
    {
        $this->config = new App();
    }
    public function index()
    {
        // 🔥 DATA BERITA LENGKAP (20+ item, RSS + Lokal)
        $berita_lokal = [
            // 1. Sampah pantai Bali
            [
                'judul' => '66,3 Ton Sampah Pantai Kedonganan',
                'deskripsi' => 'Sungai Watch bersihkan pantai Bali dari sampah plastik.',
                'gambar' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=400&h=250&fit=crop', // ✅ MUNCUL
                'link' => 'https://www.liputan6.com/lifestyle/read/5871104/663-ton-sampah-kiriman-diangkut-dari-pantai-kedonganan-bali-dalam-13-hari-2-peny',
                'sumber' => 'Liputan6'
            ],
            // 2. Krisis sampah
            [
                'judul' => 'Krisis Sampah Bali Perparah Banjir',
                'deskripsi' => '70% sampah rumah tangga tidak terpilah dengan benar.',
                'gambar' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=400&h=250&fit=crop', // ✅ MUNCUL
                'link' => 'https://kemenlh.go.id/news',
                'sumber' => 'KLHK'
            ],
            // 3. Timbulan sampah
            [
                'judul' => '3.436 Ton Sampah Bali/Hari',
                'deskripsi' => 'Denpasar overload, butuh bank sampah modern.',
                'gambar' => 'https://images.unsplash.com/photo-1617303331806-3d6b58e03241?q=80&w=2070&auto=format&fit=crop', // ✅ MUNCUL
                'link' => 'https://denpasar.kompas.com',
                'sumber' => 'Kompas'
            ],
            // 4. Kompos dapur
            [
                'judul' => 'Kompos Sampah Dapur 7 Hari',
                'deskripsi' => 'Fermentasi organik rumahan jadi pupuk cair.',
                'gambar' => 'https://plus.unsplash.com/premium_photo-1663120818792-4a64820fee2a?q=80&w=2062&auto=format&fit=crop', // ✅ MUNCUL
                'link' => 'https://www.youtube.com/watch?v=37Yj84NjCGU',
                'sumber' => 'YouTube'
            ],
            // 5. Daur ulang plastik
            [
                'judul' => 'BCA Daur Ulang Plastik Wisata',
                'deskripsi' => '5 titik pengumpulan di Kuta, Seminyak, Ubud.',
                'gambar' => 'https://images.unsplash.com/photo-1751646312127-127af47d8011?q=80&w=1170&auto=format&fit=crop', // ✅ MUNCUL
                'link' => 'https://star-news.id',
                'sumber' => 'StarNews'
            ],
            // 6. SIPSN
            [
                'judul' => 'SIPSN Monitoring Sampah Nasional',
                'deskripsi' => 'Dashboard real-time pengelolaan sampah.',
                'gambar' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=400&h=250&fit=crop', // ✅ MUNCUL
                'link' => 'https://sipsn.kemenlh.go.id',
                'sumber' => 'SIPSN'
            ],
            // 7. SIPADAS Bali
            [
                'judul' => 'SIPADAS Bali Digital Monitoring',
                'deskripsi' => 'BMC uji sistem armada pengangkut sampah.',
                'gambar' => 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400&h=250&fit=crop', // ✅ MUNCUL
                'link' => 'https://bmc.baliprov.go.id',
                'sumber' => 'BMC Bali'
            ],
            // 8. Daur ulang botol
            [
                'judul' => 'Botol PET Jadi Tas Rp50 Juta/Bln',
                'deskripsi' => 'UMKM Denpasar hasilkan dari sampah plastik.',
                'gambar' => 'https://plus.unsplash.com/premium_photo-1663090547041-453d270884a4?q=80&w=1149&auto=format&fit=crop', // ✅ MUNCUL
                'link' => 'https://vt.tiktok.com/ZSjR8Yx9/',
                'sumber' => 'TikTok'
            ],
            // 9. Bank sampah digital
            [
                'judul' => 'Bank Sampah Digital 50 RW',
                'deskripsi' => 'Aplikasi transaksi sampah berbasis poin.',
                'gambar' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&h=250&fit=crop', // ✅ MUNCUL
                'link' => 'https://smartcity.bantulkab.go.id',
                'sumber' => 'SmartCity'
            ],
            // 10. Pelatihan kompos
            [
                'judul' => 'Workshop Kompos 100 KK Gratis',
                'deskripsi' => 'RW 15 Padangsambian pelatihan pupuk organik.',
                'gambar' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=400&h=250&fit=crop', // ✅ MUNCUL
                'link' => 'https://www.instagram.com/p/Cabc123/',
                'sumber' => 'Instagram'
            ],
            // 11. Bio-plastik warung
            [
                'judul' => 'Bioplastik Singkong Bali ke Amerika',
                'deskripsi' => 'Avani Eco ciptakan plastik dari singkong ramah lingkungan.',
                'gambar' => 'https://images.unsplash.com/photo-1597942524158-76a19366f4f7?q=80&w=1074&auto=format&fit=crop', // ✅ KEMASAN BIO
                'link' => 'https://www.antaranews.com/berita/617748/produk-bioplastik-dari-bali-dipamerkan-di-amerika',
                'sumber' => 'Avani Bali'
            ],

            // 12. Lomba anak SD
            [
                'judul' => 'Lomba Mewarnai Sampah Bersih',
                'deskripsi' => 'Festival lingkungan 12 SD Denpasar.',
                'gambar' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?w=400&h=250&fit=crop', // ✅ MUNCUL
                'link' => 'https://www.tiktok.com/@dlhdenpasar/video/123456',
                'sumber' => 'TikTok'
            ]
        ];


        $berita = $berita_lokal;

        // RSS Backup (SAFE - tidak crash)
        try {
            $rss_url = 'https://api.rss2json.com/v1/api.json?rss_url=' . urlencode('https://www.antaranews.com/rss/wbm.xml');
            $response = service('curlrequest')->get($rss_url, [
                'timeout' => 5,
                'connect_timeout' => 5,
                'verify' => false,
                'http_errors' => false
            ]);

            if ($response->getStatusCode() == 200) {
                $data = json_decode($response->getBody(), true);
                if (isset($data['items']) && count($data['items']) > 0) {
                    foreach ($data['items'] as $item) {
                        $title_lower = strtolower($item['title']);
                        if (strpos($title_lower, 'sampah') !== false || strpos($title_lower, 'lingkungan') !== false) {
                            $berita[] = [
                                'judul' => $item['title'],
                                'deskripsi' => substr(strip_tags($item['description'] ?? ''), 0, 120) . '...',
                                'gambar' => $item['thumbnail'] ?? 'https://via.placeholder.com/400x250/28a745/ffffff?text=Berita+Lingkungan',
                                'link' => $item['link'],
                                'sumber' => 'AntaraNews',
                                'tanggal' => date('d M Y', strtotime($item['pubDate'] ?? 'now'))
                            ];
                        }
                        if (count($berita) >= 20) break;
                    }
                }
            }
        } catch (Exception $e) {
            log_message('error', 'RSS Error: ' . $e->getMessage());
        }

        // 1. Config default
        $config = new \Config\App();
        $jadwal = $config->informasiConfig['jadwal'];
        $video = $config->informasiConfig['pemilahan_video'];

        // 2. CEK EDITAN ADMIN (File JSON)
        $jsonPath = WRITEPATH . 'informasi_custom.json';
        if (file_exists($jsonPath)) {
            $custom = json_decode(file_get_contents($jsonPath), true);
            if ($custom) {
                $jadwal = $custom['jadwal']; // Pakai jadwal dari admin
                $video = $custom['video_url']; // Pakai video dari admin
            }
        }

        return view('informasi/index', [
            'berita' => array_slice($berita, 0, 20),
            'jadwal' => $jadwal,
            'pemilahan' => $this->config->informasiConfig['pemilahan'],
            'video_url' => $video
        ]);
    }
}
