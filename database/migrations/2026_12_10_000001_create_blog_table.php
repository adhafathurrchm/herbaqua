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
        if (!Schema::hasTable('blog')) {
            Schema::create('blog', function (Blueprint $table) {
                $table->increments('id_blog');
                $table->string('judul', 255);
                $table->string('kategori', 100)->default('Catatan Lapangan');
                $table->string('penulis', 150)->default('Tim Herbaquatic Indonesia');
                $table->date('tanggal')->nullable();
                $table->longText('isi');
                $table->string('gambar', 255)->nullable();
                $table->timestamps();
            });

            DB::table('blog')->insert([
                [
                    'judul' => 'Catatan Ekspedisi Sungai Arus Deras: Menemukan Populasi Bucephalandra di Pedalaman Kalimantan',
                    'kategori' => 'Ekspedisi Habitat',
                    'penulis' => 'Media Fitri Isma Nugraha',
                    'tanggal' => '2026-10-14',
                    'isi' => '<p>Perjalanan menyusuri aliran sungai berbatu di pedalaman Kalimantan selalu menghadirkan tantangan tersendiri. Di sela-sela bebatuan dengan arus air jernih dan sejuk, koloni <em>Bucephalandra</em> tumbuh menempel kuat menggunakan sistem perakaran reofitik yang khas.</p><p>Melalui dokumentasi lapangan yang tersimpan di Herbaquatic Indonesia, setiap spesimen dicatat parameter lingkungannya mulai dari pH air, suhu, intensitas naungan kanopi hutan, hingga karakter morfologi daun agar dapat menjadi rujukan konservasi jangka panjang.</p>',
                    'gambar' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'judul' => 'Danau Purba Matano dan Keunikan Flora Air Endemik Sulawesi Selatan',
                    'kategori' => 'Kisah Konservasi',
                    'penulis' => 'Tim Peneliti Herbaquatic',
                    'tanggal' => '2026-11-02',
                    'isi' => '<p>Kompleks Danau Malili—khususnya Danau Matano dan Towuti—merupakan ekosistem danau tektonik purba yang menyimpan kekayaan hayati luar biasa. Kandungan mineral alami perairan serta kejernihan airnya membentuk relung ekologi unik bagi spesies seperti <em>Ottelia</em> dan paku air endemik.</p><p>Upaya inventarisasi lintas lembaga antara BRIN dan perguruan tinggi terus dilakukan untuk memantau kondisi habitat in-situ dan menjaga keberlanjutan plasma nutfah perairan darat Nusantara.</p>',
                    'gambar' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'judul' => 'Mengapa Dokumentasi Morfologi Daun Penting untuk Pelestarian Tumbuhan Air Nusantara',
                    'kategori' => 'Catatan Lapangan',
                    'penulis' => 'Wening Enggarini',
                    'tanggal' => '2026-11-20',
                    'isi' => '<p>Variasi bentuk daun, tepi daun, ujung daun, hingga pola pertulangan menjadi kunci identifikasi awal di lapangan sebelum analisis molekuler dilakukan. Tanpa catatan morfologi yang terstandar, dua populasi dari aliran sungai berbeda sering kali sulit dibedakan secara cepat.</p><p>Repositori digital Herbaquatic membantu peneliti, mahasiswa, dan pecinta tanaman air membandingkan karakter morfologi dan data sekuens DNA secara terbuka dalam satu portal terpadu.</p>',
                    'gambar' => null,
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
        Schema::dropIfExists('blog');
    }
};
