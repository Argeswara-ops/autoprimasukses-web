<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('bali_price', 15, 2)->nullable()->after('selling_price');
        });

        DB::table('products')
            ->whereNull('bali_price')
            ->update([
                'bali_price' => DB::raw('ROUND(selling_price * 1.05, 0)'),
            ]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('bali_price');
        });
    }
};
