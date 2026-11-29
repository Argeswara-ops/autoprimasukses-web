<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('admin')->after('email');
        });

        $primaryEmail = env('ADMIN_EMAIL', 'admin@autoprimasukses.com');
        $updated = DB::table('users')->where('email', $primaryEmail)->update(['role' => 'super_admin']);

        if ($updated === 0) {
            $firstUserId = DB::table('users')->orderBy('id')->value('id');
            if ($firstUserId) {
                DB::table('users')->where('id', $firstUserId)->update(['role' => 'super_admin']);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
