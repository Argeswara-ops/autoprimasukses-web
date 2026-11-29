<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homepage_settings', function (Blueprint $table) {
            $table->string('catalog_badge')->default('Distribusi Cat & Pelapis Otomotif')->after('cta_button_text');
            $table->string('catalog_title')->default('Katalog Produk Huber')->after('catalog_badge');
            $table->text('catalog_description')->nullable()->after('catalog_title');

            $table->string('company_name')->default('PT Auto Prima Sukses')->after('catalog_description');
            $table->string('company_tagline')->default('Trusted Trading')->after('company_name');
            $table->string('footer_quote')->default('"CONNECTING BUSINESS, CREATING VALUE."')->after('company_tagline');
            $table->string('website_domain')->default('autoprimasukses.my.id')->after('footer_quote');
            $table->string('office_address')->default('Jawa Timur, Indonesia')->after('website_domain');
            $table->string('footer_copyright')->default('PT Auto Prima Sukses. All rights reserved.')->after('office_address');
        });
    }

    public function down(): void
    {
        Schema::table('homepage_settings', function (Blueprint $table) {
            $table->dropColumn([
                'catalog_badge',
                'catalog_title',
                'catalog_description',
                'company_name',
                'company_tagline',
                'footer_quote',
                'website_domain',
                'office_address',
                'footer_copyright',
            ]);
        });
    }
};
