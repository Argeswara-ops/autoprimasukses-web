<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class HomepageSetting extends Model
{
    protected $fillable = [
        'hero_badge',
        'hero_title',
        'hero_title_highlight',
        'hero_description',
        'hero_primary_cta_text',
        'hero_secondary_cta_text',
        'hero_image',
        'contact_email',
        'whatsapp_number',
        'highlights',
        'philosophy_label',
        'philosophy_quote',
        'philosophy_subquote',
        'vision_label',
        'vision_text',
        'mission_label',
        'mission_title',
        'mission_subtitle',
        'missions',
        'values_label',
        'values_title',
        'values_subtitle',
        'core_values',
        'cta_badge',
        'cta_title',
        'cta_description',
        'cta_button_text',
        'catalog_badge',
        'catalog_title',
        'catalog_description',
        'company_name',
        'company_tagline',
        'footer_quote',
        'website_domain',
        'office_address',
        'footer_copyright',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'missions' => 'array',
            'core_values' => 'array',
        ];
    }

    public static function defaults(): array
    {
        return [
            'hero_badge' => 'A Trusted Trading & Business Development Company',
            'hero_title' => 'CONNECTING BUSINESS,',
            'hero_title_highlight' => 'CREATING VALUE.',
            'hero_description' => 'PT Auto Prima Sukses bukan hanya menjalankan aktivitas jual beli, tetapi juga menghubungkan peluang usaha, mengembangkan pasar, dan membangun kemitraan strategis yang saling menguntungkan.',
            'hero_primary_cta_text' => 'Lihat Katalog Produk',
            'hero_secondary_cta_text' => 'Hubungi Kami',
            'hero_image' => 'images/logo-aps.jpeg',
            'contact_email' => 'info@autoprimasukses.my.id',
            'whatsapp_number' => '',
            'highlights' => [
                [
                    'title' => 'Distributor Resmi',
                    'description' => 'Produk cat & pelapis otomotif berkualitas tinggi langsung dari pabrik terpercaya.',
                ],
                [
                    'title' => 'Kemitraan Strategis',
                    'description' => 'Jaringan mitra dealer, bengkel, dan toko cat di seluruh Jawa Timur dan sekitarnya.',
                ],
                [
                    'title' => 'Pengiriman Terpercaya',
                    'description' => 'Sistem logistik yang andal dengan ketersediaan stok yang terjaga dan pengiriman tepat waktu.',
                ],
            ],
            'philosophy_label' => 'Filosofi Perusahaan',
            'philosophy_quote' => 'Menghubungkan peluang, membangun kemitraan terpercaya, dan menciptakan nilai yang berkelanjutan.',
            'philosophy_subquote' => '"We connect opportunities, build trusted partnerships, and create sustainable value."',
            'vision_label' => 'Visi Perusahaan',
            'vision_text' => 'Menjadi perusahaan perdagangan yang terpercaya, profesional, dan berdaya saing tinggi dengan membangun jaringan bisnis yang luas serta menciptakan nilai tambah dan pertumbuhan berkelanjutan bagi seluruh mitra usaha.',
            'mission_label' => 'Misi Perusahaan',
            'mission_title' => 'Komitmen dalam aktivitas perdagangan',
            'mission_subtitle' => 'Enam langkah konkret yang menjadi panduan operasional PT Auto Prima Sukses setiap harinya.',
            'missions' => [
                ['number' => '01', 'title' => 'Membangun Kemitraan Strategis', 'description' => 'Mengembangkan hubungan bisnis yang kuat dan saling menguntungkan dengan supplier, distributor, pelanggan, dan mitra usaha.'],
                ['number' => '02', 'title' => 'Mengutamakan Kepercayaan & Integritas', 'description' => 'Menjalankan setiap aktivitas perdagangan secara jujur, transparan, profesional, dan bertanggung jawab.'],
                ['number' => '03', 'title' => 'Menciptakan Nilai Tambah', 'description' => 'Memberikan produk, layanan, dan solusi perdagangan yang berkualitas serta kompetitif.'],
                ['number' => '04', 'title' => 'Mengembangkan Jaringan Perdagangan', 'description' => 'Memperluas jangkauan pasar dan peluang bisnis di tingkat regional, nasional, maupun internasional.'],
                ['number' => '05', 'title' => 'Mendorong Pertumbuhan Berkelanjutan', 'description' => 'Membangun perusahaan yang sehat, produktif, inovatif, dan memberikan keuntungan bagi seluruh pemangku kepentingan.'],
                ['number' => '06', 'title' => 'Membangun Sumber Daya Manusia Berkualitas', 'description' => 'Mengembangkan tim yang kompeten, berintegritas, berorientasi pada hasil, dan menjunjung tinggi kerja sama.'],
            ],
            'values_label' => 'Nilai-Nilai Perusahaan',
            'values_title' => 'Five Core Values',
            'values_subtitle' => 'Lima nilai inti yang mendasari setiap keputusan dan tindakan PT Auto Prima Sukses.',
            'core_values' => [
                ['title' => 'TRUST', 'description' => 'Kepercayaan adalah fondasi bisnis kami.'],
                ['title' => 'INTEGRITY', 'description' => 'Kejujuran dalam setiap transaksi.'],
                ['title' => 'PARTNERSHIP', 'description' => 'Tumbuh dan sukses bersama mitra.'],
                ['title' => 'EXCELLENCE', 'description' => 'Mengutamakan kualitas & pelayanan terbaik.'],
                ['title' => 'GROWTH', 'description' => 'Terus berkembang dan menciptakan peluang.'],
            ],
            'cta_badge' => 'Distribusi & Kemitraan',
            'cta_title' => 'Siap Bermitra dengan Kami?',
            'cta_description' => 'Jelajahi katalog lengkap produk cat & pelapis otomotif Huber yang kami distribusikan, atau hubungi tim kami untuk penawaran khusus distributor dan dealer.',
            'cta_button_text' => 'Lihat Katalog Produk →',
            'catalog_badge' => 'Distribusi Cat & Pelapis Otomotif',
            'catalog_title' => 'Katalog Produk Huber',
            'catalog_description' => 'Area distribusi: Jawa Timur & sekitarnya. Hubungi sales kami untuk penawaran distributor/dealer.',
            'company_name' => 'PT Auto Prima Sukses',
            'company_tagline' => 'Trusted Trading',
            'footer_quote' => '"CONNECTING BUSINESS, CREATING VALUE."',
            'website_domain' => 'autoprimasukses.my.id',
            'office_address' => 'Jawa Timur, Indonesia',
            'footer_copyright' => 'PT Auto Prima Sukses. All rights reserved.',
        ];
    }

    protected static ?self $cachedInstance = null;

    public static function current(): self
    {
        if (static::$cachedInstance !== null) {
            return static::$cachedInstance;
        }

        $defaults = static::defaults();

        try {
            $setting = static::first();
            if (! $setting) {
                $setting = static::create($defaults);
            }
        } catch (\Throwable $e) {
            return new self($defaults);
        }

        foreach (['highlights', 'missions', 'core_values'] as $jsonField) {
            if (empty($setting->{$jsonField})) {
                $setting->{$jsonField} = $defaults[$jsonField];
            }
        }

        return static::$cachedInstance = $setting;
    }

    public function getHeroImageUrlAttribute(): string
    {
        if (! $this->hero_image) {
            return asset('images/logo-aps.jpeg');
        }

        if (str_starts_with($this->hero_image, 'images/')) {
            return asset($this->hero_image);
        }

        $disk = config('filesystems.media_disk', 'public');

        return $disk === 'public'
            ? asset('storage/'.$this->hero_image)
            : \Illuminate\Support\Facades\Storage::disk($disk)->url($this->hero_image);
    }

    public function whatsappUrl(string $message): string
    {
        $number = preg_replace('/\D+/', '', (string) $this->whatsapp_number);
        $base = $number !== '' ? "https://wa.me/{$number}" : 'https://wa.me/';

        return $base.'?text='.urlencode($message);
    }
}
