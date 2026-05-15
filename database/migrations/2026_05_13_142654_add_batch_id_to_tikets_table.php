<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('tikets', function (Blueprint $table) {
        // Menambahkan kolom batch_id setelah kolom kode_tiket
        $table->string('batch_id')->nullable()->after('kode_tiket');
    });
}

    
    public function down(): void
    {
        Schema::table('tikets', function (Blueprint $table) {
            //
        });
    }
};
