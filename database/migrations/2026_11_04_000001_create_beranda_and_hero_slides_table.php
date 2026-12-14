<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('beranda')) {
            Schema::create('beranda', function (Blueprint $table) {
                $table->increments('id');
                $table->string('badge_text')->default('REPOSITORI TUMBUHAN INDONESIA');
                $table->string('hero_title')->default('Tropical Inland Water');
                $table->text('hero_lead')->nullable();
                $table->string('btn1_text', 100)->default('Jelajahi Database Spesies');
                $table->string('btn1_url')->default('#database-spesies');
                $table->string('btn2_text', 100)->default('Unduh Publikasi Riset');
                $table->string('btn2_url')->default('#galeri');
                $table->timestamps();
            });

            DB::table('beranda')->insert([
                'id' => 1,
                'badge_text' => 'REPOSITORI TUMBUHAN INDONESIA',
                'hero_title' => 'Tropical Inland Water',
                'hero_lead' => 'Herbaquatic Indonesia bertujuan untuk mempromosikan studi, konservasi dan spesies tumbuhan air Indonesia dan dunia dan untuk menyediakan forum untuk pertukaran informasi.',
                'btn1_text' => 'Jelajahi Database Spesies',
                'btn1_url' => '#database-spesies',
                'btn2_text' => 'Unduh Publikasi Riset',
                'btn2_url' => '#galeri',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (!Schema::hasTable('hero_slides')) {
            Schema::create('hero_slides', function (Blueprint $table) {
                $table->increments('id_slide');
                $table->unsignedInteger('nomor_urut')->default(1);
                $table->string('gambar');
                $table->string('tag', 100)->nullable();
                $table->string('judul')->nullable();
                $table->string('deskripsi')->nullable();
                $table->timestamps();
            });

            DB::table('hero_slides')->insert([
                [
                    'nomor_urut' => 1,
                    'gambar' => 'hero-slide-1.jpg',
                    'tag' => 'HABITAT RIPARIAN ALAMI',
                    'judul' => 'Air Terjun Mata Buntu',
                    'deskripsi' => 'Luwu Timur, Sulawesi Selatan.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nomor_urut' => 2,
                    'gambar' => 'laut.jpg',
                    'tag' => 'EKOSISTEM PESISIR & LAUT',
                    'judul' => 'Danau Oemasapoka',
                    'deskripsi' => 'Rote Ndao, Nusa Tenggara Timur (NTT)',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nomor_urut' => 3,
                    'gambar' => 'laut2.jpg',
                    'tag' => 'BIODIVERSITAS TERUMBU & LAMUN',
                    'judul' => 'Danau Oemasapoka',
                    'deskripsi' => 'Rote Ndao, Nusa Tenggara Timur (NTT)',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('beranda');
    }
};

