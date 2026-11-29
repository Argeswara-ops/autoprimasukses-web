<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_badge')->default('A Trusted Trading & Business Development Company');
            $table->string('hero_title')->default('CONNECTING BUSINESS,');
            $table->string('hero_title_highlight')->default('CREATING VALUE.');
            $table->text('hero_description')->nullable();
            $table->string('hero_primary_cta_text')->default('Lihat Katalog Produk');
            $table->string('hero_secondary_cta_text')->default('Hubungi Kami');
            $table->string('hero_image')->nullable();
            $table->string('contact_email')->default('info@autoprimasukses.my.id');
            $table->string('whatsapp_number')->nullable();

            $table->json('highlights')->nullable();

            $table->string('philosophy_label')->default('Filosofi Perusahaan');
            $table->text('philosophy_quote')->nullable();
            $table->string('philosophy_subquote')->nullable();
            $table->string('vision_label')->default('Visi Perusahaan');
            $table->text('vision_text')->nullable();

            $table->string('mission_label')->default('Misi Perusahaan');
            $table->string('mission_title')->default('Komitmen dalam aktivitas perdagangan');
            $table->text('mission_subtitle')->nullable();
            $table->json('missions')->nullable();

            $table->string('values_label')->default('Nilai-Nilai Perusahaan');
            $table->string('values_title')->default('Five Core Values');
            $table->text('values_subtitle')->nullable();
            $table->json('core_values')->nullable();

            $table->string('cta_badge')->default('Distribusi & Kemitraan');
            $table->string('cta_title')->default('Siap Bermitra dengan Kami?');
            $table->text('cta_description')->nullable();
            $table->string('cta_button_text')->default('Lihat Katalog Produk →');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_settings');
    }
};
