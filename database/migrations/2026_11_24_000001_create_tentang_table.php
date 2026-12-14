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
        if (!Schema::hasTable('tentang')) {
            Schema::create('tentang', function (Blueprint $table) {
                $table->increments('id');
                $table->string('badge_text')->default('DIDIRIKAN 17 AGUSTUS 2019');
                $table->string('judul')->default('Tentang Herbaquatic');
                $table->text('ringkasan')->nullable();
                $table->text('konten')->nullable();
                $table->string('katalog_judul')->default('Katalog Limnologi Nasional');
                $table->string('katalog_subjudul')->default('Dokumentasi Tumbuhan Air Nusantara');
                $table->string('region1_nama')->default('KALIMANTAN');
                $table->string('region1_spesies')->default('Bucephalandra');
                $table->string('region2_nama')->default('SULAWESI');
                $table->string('region2_spesies')->default('Ottelia & Eriocaulon');
                $table->string('region3_nama')->default('DUNIA');
                $table->string('region3_spesies')->default('Cryptocoryne sp.');
                $table->timestamps();
            });

            DB::table('tentang')->insert([
                'id' => 1,
                'badge_text' => 'DIDIRIKAN 17 AGUSTUS 2019',
                'judul' => 'Tentang Herbaquatic',
                'ringkasan' => 'Herbaquatic Indonesia merupakan pusat riset biosistematika, repositori herbarium digital, dan konservasi plasma nutfah tumbuhan perairan nusantara yang menyatukan peneliti Badan Riset dan Inovasi Nasional (BRIN), akademisi perguruan tinggi, serta penggiat lingkungan perairan.',
                'konten' => 'Herbaquatic Indonesia, yang didirikan pada 17 Agustus 2019 oleh Media Fitri Isma Nugraha, Helmy, dan Eni Dwi Wardhani, adalah basis data tumbuhan air nusantara dan dunia yang memuat informasi spesies serta data biologinya untuk mendukung potensi perairan Indonesia seluas 6.400.000 km², sekaligus berfungsi sebagai pusat informasi bagi masyarakat, mahasiswa, konservasionis, dan penghobi dalam mengenali tanaman air endemik maupun komersial.',
                'katalog_judul' => 'Katalog Limnologi Nasional',
                'katalog_subjudul' => 'Dokumentasi Tumbuhan Air Nusantara',
                'region1_nama' => 'KALIMANTAN',
                'region1_spesies' => 'Bucephalandra',
                'region2_nama' => 'SULAWESI',
                'region2_spesies' => 'Ottelia & Eriocaulon',
                'region3_nama' => 'DUNIA',
                'region3_spesies' => 'Cryptocoryne sp.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tentang');
    }
};
