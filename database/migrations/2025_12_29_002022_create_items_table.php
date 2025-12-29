<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            // ÖNEMLİ: Kategoriye bağlı item varsa kategori SİLİNEMESİN
            // Bu yüzden cascade değil restrict kullanıyoruz.
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Durum
            $table->string('status')->default('available');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Rollback'te tabloyu komple kaldırmak en temizidir
        Schema::dropIfExists('items');
    }
};
