<?php

namespace App\Support;

use App\Models\LandingPageSetting;

class LandingPageContent
{
    public static function defaults(): array
    {
        return [
            'brand' => [
                'title' => 'CekKos',
                'subtitle' => 'Survey kos anti ribet',
            ],
            'hero' => [
                'eyebrow' => 'Survey kos • pindahan • packing • bersih kos',
                'title' => 'Rombak cara cari kos jadi lebih cepat, rapi, dan jelas.',
                'lead' => 'CekKos bantu survey kos, kontrakan, pindahan, packing, dan bersih-bersih di Yogyakarta. Semua dibuat simpel supaya kamu tinggal terima hasilnya.',
                'primary_cta_label' => 'Chat WhatsApp',
                'primary_cta_url' => 'https://wa.me/6281234567890?text=Halo%20CekKos%2C%20saya%20butuh%20bantuan%20survey%20kos',
                'secondary_cta_label' => 'Lihat layanan',
                'secondary_cta_url' => '#layanan',
            ],
            'stats' => [
                ['value' => '150+', 'label' => 'survey selesai'],
                ['value' => '24 jam', 'label' => 'update laporan'],
                ['value' => 'Yogyakarta', 'label' => 'area layanan'],
            ],
            'panel' => [
                'tag' => 'Ringkasan cepat',
                'live_label' => 'Respons aktif',
                'items' => [
                    ['title' => 'Survey kos', 'description' => 'Foto, video, dan catatan detail'],
                    ['title' => 'Pindahan & packing', 'description' => 'Tim bantu angkat dan rapikan barang'],
                    ['title' => 'Bersih kos', 'description' => 'Rapi sebelum atau sesudah ditempati'],
                ],
                'footer' => [
                    ['label' => 'Jam kerja', 'value' => '08.00 - 21.00'],
                    ['label' => 'WhatsApp', 'value' => '6281234567890'],
                ],
            ],
            'services' => [
                [
                    'theme' => 'service-blue',
                    'index' => '01',
                    'tag' => 'Paling sering',
                    'title' => 'Survey Kos / Kontrakan',
                    'copy' => 'Cek lokasi, foto detail, dan kondisi real biar keputusan lebih aman.',
                    'bullets' => [
                        'Video call kondisi real',
                        'Foto detail kamar & lingkungan',
                        'Negosiasi dengan pemilik jika dibutuhkan',
                    ],
                    'cta_label' => 'Chat WA',
                    'cta_url' => 'https://wa.me/6281234567890?text=Saya%20mau%20survey%20kos',
                ],
                [
                    'theme' => 'service-green',
                    'index' => '02',
                    'tag' => 'Cepat',
                    'title' => 'Jasa Pindahan Kos',
                    'copy' => 'Pindahan jadi lebih ringan karena kami bantu angkat, rapi, dan aman.',
                    'bullets' => [
                        'Angkat barang & bongkar muat',
                        'Transportasi aman & cepat',
                        'Packing barang lebih teratur',
                    ],
                    'cta_label' => 'Chat WA',
                    'cta_url' => 'https://wa.me/6281234567890?text=Saya%20butuh%20jasa%20pindahan',
                ],
                [
                    'theme' => 'service-violet',
                    'index' => '03',
                    'tag' => 'Rapi',
                    'title' => 'Jasa Packing Barang',
                    'copy' => 'Packing yang aman dan tertata bikin barang lebih siap dibawa jauh.',
                    'bullets' => [
                        'Packing profesional & rapi',
                        'Material berkualitas anti rusak',
                        'Cocok untuk pindahan jarak jauh',
                    ],
                    'cta_label' => 'Chat WA',
                    'cta_url' => 'https://wa.me/6281234567890?text=Saya%20butuh%20packing%20barang',
                ],
                [
                    'theme' => 'service-amber',
                    'index' => '04',
                    'tag' => 'Bersih',
                    'title' => 'Jasa Bersih Kos',
                    'copy' => 'Bersih total untuk kos yang siap ditempati tanpa repot sendiri.',
                    'bullets' => [
                        'Bersih total pre/post occupancy',
                        'Deep cleaning sesuai request',
                        'Peralatan lengkap & terpercaya',
                    ],
                    'cta_label' => 'Chat WA',
                    'cta_url' => 'https://wa.me/6281234567890?text=Saya%20butuh%20bersih%20kos',
                ],
            ],
            'process' => [
                'eyebrow' => 'Kenapa dipilih',
                'title' => 'Alur kerja pendek, komunikasi jelas, dan hasil mudah dipahami.',
                'lead' => 'Cukup kirim kebutuhan lewat WhatsApp. Tim kami bantu eksekusi dan laporannya disusun biar kamu cepat ambil keputusan.',
                'points' => [
                    'Data lapangan dibuat ringkas dan gampang dibaca',
                    'Komunikasi tetap di WhatsApp supaya cepat',
                    'Fleksibel untuk survey, pindahan, atau bersih kos',
                ],
                'cards' => [
                    ['title' => 'Survey real', 'description' => 'Fokus pada detail yang penting: kamar, akses, lingkungan, dan catatan khusus.'],
                    ['title' => 'Update cepat', 'description' => 'Hasil survey dikirim dengan alur yang rapi agar lebih gampang dibaca.'],
                    ['title' => 'Komunikasi simpel', 'description' => 'Semua tetap di WhatsApp supaya koordinasi lebih cepat dan tidak ribet.'],
                ],
            ],
            'steps' => [
                ['number' => '01', 'title' => 'Kirim kebutuhan', 'description' => 'Beritahu lokasi, budget, dan kebutuhan survey kos atau pindahan kamu.'],
                ['number' => '02', 'title' => 'Tim turun lapangan', 'description' => 'Kami cek detail langsung, ambil dokumentasi, dan koordinasi sesuai request.'],
                ['number' => '03', 'title' => 'Terima hasilnya', 'description' => 'Kamu dapat rangkuman yang mudah dibaca untuk bantu ambil keputusan.'],
            ],
            'testimonials' => [
                ['text' => 'Aku tinggal kirim kriteria, lalu CekKos bantu survey dengan detail. Jadi lebih aman sebelum bayar.', 'name' => 'Rani', 'role' => 'mahasiswa'],
                ['text' => 'Pindahan kos jadi jauh lebih rapi. Timnya datang tepat waktu dan komunikasinya enak.', 'name' => 'Dimas', 'role' => 'karyawan'],
                ['text' => 'Packing barang terasa lebih tenang karena semuanya ditangani dengan rapi dan cepat.', 'name' => 'Shinta', 'role' => 'perantau baru'],
            ],
            'facts' => [
                ['title' => 'Survey detail', 'description' => 'Lokasi, kamar, akses, dan lingkungan'],
                ['title' => 'Update cepat', 'description' => 'Komunikasi tetap lewat WhatsApp'],
                ['title' => 'Empat layanan', 'description' => 'Survey, pindahan, packing, dan bersih kos'],
                ['title' => 'Area layanan', 'description' => 'Yogyakarta dan sekitarnya'],
            ],
            'faq' => [
                ['question' => 'Apakah bisa survey dadakan?', 'answer' => 'Bisa, selama slot hari itu masih tersedia. Lebih cepat chat, lebih mudah dicek.'],
                ['question' => 'Apakah bisa minta fokus ke detail tertentu?', 'answer' => 'Bisa. Kamu bisa minta fokus ke kamar mandi, akses parkir, atau area lain yang penting.'],
                ['question' => 'Apakah hanya melayani kos?', 'answer' => 'Tidak. Kami juga bantu pindahan, packing, dan bersih kos sesuai kebutuhan kamu.'],
            ],
            'closing' => [
                'eyebrow' => 'Siap mulai?',
                'title' => 'Kalau mau cepat, langsung chat dan kirim lokasi kosnya.',
                'lead' => 'Kami bantu pilih layanan yang paling pas, lalu lanjut ke proses berikutnya tanpa ribet.',
                'primary_label' => 'Chat WhatsApp Sekarang',
                'primary_url' => 'https://wa.me/6281234567890?text=Halo%20CekKos%2C%20saya%20mau%20booking%20survey',
                'secondary_label' => 'Lihat layanan dulu',
                'secondary_url' => '#layanan',
            ],
            'footer' => [
                'brand' => 'CekKos',
                'text' => 'Jasa survey kos, pindahan, packing, dan bersih kos di Yogyakarta.',
                'contact_title' => 'Kontak',
                'whatsapp' => '6281234567890',
                'hours' => '08.00 - 21.00',
                'area_title' => 'Area layanan',
                'area' => 'Yogyakarta dan sekitarnya',
            ],
            'meta' => [
                'title' => 'CekKos - Jasa Titip Survei Kos di Yogyakarta',
                'description' => 'CekKos bantu survey kos, kontrakan, pindahan, packing, dan bersih kos di Yogyakarta dengan tampilan rapi dan hasil cepat.',
            ],
        ];
    }

    public static function resolve(?array $content = null): array
    {
        $resolved = array_replace_recursive(self::defaults(), $content ?? []);

        return self::syncWhatsappLinks($resolved);
    }

    public static function fromSetting(?LandingPageSetting $setting = null): array
    {
        return self::resolve($setting?->content);
    }

    private static function syncWhatsappLinks(array $content): array
    {
        $whatsappNumber = self::normalizeWhatsappNumber((string) data_get($content, 'footer.whatsapp', ''));

        if ($whatsappNumber === '') {
            return $content;
        }

        $whatsappPaths = [
            'hero.primary_cta_url',
            'services.0.cta_url',
            'services.1.cta_url',
            'services.2.cta_url',
            'services.3.cta_url',
            'closing.primary_url',
        ];

        foreach ($whatsappPaths as $path) {
            $currentUrl = (string) data_get($content, $path, '');

            if ($currentUrl !== '') {
                data_set($content, $path, self::replaceWhatsappNumber($currentUrl, $whatsappNumber));
            }
        }

        data_set($content, 'footer.whatsapp', $whatsappNumber);

        return $content;
    }

    private static function replaceWhatsappNumber(string $url, string $whatsappNumber): string
    {
        return preg_replace('/(wa\.me\/|phone=)\d+/', '$1' . $whatsappNumber, $url) ?? $url;
    }

    private static function normalizeWhatsappNumber(string $number): string
    {
        return preg_replace('/\D+/', '', $number) ?? '';
    }
}
