<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->enum('ingatkan_setelah_kadaluwarsa', ['ya', 'tidak'])
                  ->default('tidak')
                  ->after('diperingatkan_h'); // letakkan setelah kolom diperingatkan_h
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn('ingatkan_setelah_kadaluwarsa');
        });
    }
};
