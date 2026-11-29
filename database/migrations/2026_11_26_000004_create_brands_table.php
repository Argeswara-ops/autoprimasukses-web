<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('image')->nullable();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        $existingBrands = DB::table('products')
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->pluck('brand');

        foreach ($existingBrands as $brandName) {
            DB::table('brands')->insertOrIgnore([
                'name' => $brandName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if ($existingBrands->isEmpty()) {
            DB::table('brands')->insertOrIgnore([
                'name' => 'Huber',
                'description' => 'Cat & pelapis otomotif berkualitas tinggi.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
