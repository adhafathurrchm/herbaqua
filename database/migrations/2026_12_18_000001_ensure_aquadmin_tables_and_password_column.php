<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Admin login table (expand password column from char(32) to varchar(255) for bcrypt)
        if (!Schema::hasTable('login')) {
            Schema::create('login', function (Blueprint $table) {
                $table->string('user', 100)->primary();
                $table->string('password', 255);
            });
        } else {
            $driver = DB::connection()->getDriverName();
            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                DB::statement('ALTER TABLE `login` MODIFY `password` VARCHAR(255) NOT NULL');
            }
        }

        // 2. Extend tentang with region4 columns if missing
        if (Schema::hasTable('tentang')) {
            Schema::table('tentang', function (Blueprint $table) {
                if (!Schema::hasColumn('tentang', 'region4_nama')) {
                    $table->string('region4_nama', 100)->nullable()->default('GULMA');
                }
                if (!Schema::hasColumn('tentang', 'region4_spesies')) {
                    $table->string('region4_spesies', 255)->nullable()->default('Koleksi Gulma');
                }
            });
        }

        // 3. About & section settings
        if (!Schema::hasTable('about')) {
            Schema::create('about', function (Blueprint $table) {
                $table->increments('id_about');
                $table->text('visi');
                $table->text('misi');
                $table->string('judul_about', 100);
                $table->text('isi_about');
                $table->string('foto_about', 200)->default('');
            });
        }

        foreach (['berita_settings', 'blog_settings', 'galeri_settings'] as $settingsTable) {
            if (!Schema::hasTable($settingsTable)) {
                Schema::create($settingsTable, function (Blueprint $table) {
                    $table->increments('id');
                    $table->string('label_bagian', 150)->default('');
                    $table->string('judul_bagian', 255)->default('');
                    $table->text('subjudul_bagian')->nullable();
                    $table->timestamp('updated_at')->nullable();
                });
            }
        }

        // 4. Artikel (Berita) & Galeri & Member & Region Visibility
        if (!Schema::hasTable('artikel')) {
            Schema::create('artikel', function (Blueprint $table) {
                $table->increments('id_artikel');
                $table->text('judul');
                $table->date('tanggal')->nullable();
                $table->longText('isi');
                $table->string('foto', 200)->default('');
            });
        }

        if (!Schema::hasTable('galeri')) {
            Schema::create('galeri', function (Blueprint $table) {
                $table->increments('id_galeri');
                $table->string('judul', 200);
                $table->text('video');
                $table->string('url', 200)->default('');
                $table->string('tipe', 20)->default('youtube');
                $table->text('thumb')->nullable();
            });
        }

        if (!Schema::hasTable('member')) {
            Schema::create('member', function (Blueprint $table) {
                $table->increments('id_member');
                $table->integer('nomor_urut')->default(1);
                $table->string('nama', 255);
                $table->string('afiliasi', 255);
                $table->string('keahlian', 255);
                $table->string('badge', 100)->nullable();
                $table->string('badge_style', 50)->default('default');
                $table->tinyInteger('col_span')->default(1);
                $table->timestamp('created_at')->nullable();
            });
        }

        if (!Schema::hasTable('region_visibility')) {
            Schema::create('region_visibility', function (Blueprint $table) {
                $table->string('region_key', 32)->primary();
                $table->boolean('is_visible')->default(true);
                $table->timestamp('updated_at')->nullable();
            });

            DB::table('region_visibility')->insert([
                ['region_key' => 'kalimantan', 'is_visible' => 1, 'updated_at' => now()],
                ['region_key' => 'sulawesi', 'is_visible' => 0, 'updated_at' => now()],
                ['region_key' => 'dunia', 'is_visible' => 1, 'updated_at' => now()],
                ['region_key' => 'gulma', 'is_visible' => 1, 'updated_at' => now()],
            ]);
        }

        // 5. Master Morphology Tables (Kalimantan)
        $masterTables = [
            'spesies'   => ['id_spesies', 'nama_spesies'],
            'ujungdaun' => ['id_ujungdaun', 'bentuk_ujungdaun'],
            'tepidaun'  => ['id_tepidaun', 'tepi_daun'],
            'permukaan' => ['id_permukaan', 'permukaan_daun'],
            'dudukan'   => ['id_dudukan', 'dudukan_daun'],
            'pangkal'   => ['id_pangkal', 'pangkal_daun'],
            'bentuk'    => ['id_bentuk', 'bentuk_daun'],
            'tulang'    => ['id_tulang', 'tulang_daun'],
        ];

        foreach ($masterTables as $tableName => [$pk, $labelCol]) {
            if (!Schema::hasTable($tableName)) {
                Schema::create($tableName, function (Blueprint $table) use ($pk, $labelCol) {
                    $table->increments($pk);
                    $table->string($labelCol, 100);
                });
            }
        }

        // 6. Plant & Compound Tables
        if (!Schema::hasTable('data')) {
            Schema::create('data', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nama_daun', 1000);
                $table->integer('id_spesies')->default(0);
                $table->integer('id_ujungdaun')->default(0);
                $table->integer('id_tepidaun')->default(0);
                $table->string('warna_tua', 100)->default('');
                $table->string('warna_muda', 100)->default('');
                $table->string('ukuran_panjang', 100)->default('');
                $table->string('ukuran_lebar', 100)->default('');
                $table->integer('id_permukaan')->default(0);
                $table->integer('id_dudukan')->default(0);
                $table->integer('id_pangkal')->default(0);
                $table->integer('id_bentuk')->default(0);
                $table->integer('id_tulang')->default(0);
                $table->text('nama')->nullable();
                $table->string('panjang_dna', 100)->default('');
                $table->text('dna')->nullable();
                $table->string('foto', 200)->default('');
            });
        }

        if (!Schema::hasTable('data_sulawesi')) {
            Schema::create('data_sulawesi', function (Blueprint $table) {
                $table->increments('id_sulawesi');
                $table->string('no_kol', 1000)->default('');
                $table->string('jenis', 1000);
                $table->string('suku', 1000)->default('');
                $table->string('foto_sulawesi', 200)->default('');
            });
        }

        if (!Schema::hasTable('dunia')) {
            Schema::create('dunia', function (Blueprint $table) {
                $table->increments('id_dunia');
                $table->string('commoname', 200);
                $table->string('kingdom', 200)->default('');
                $table->string('ordo', 200)->default('');
                $table->string('family', 200)->default('');
                $table->string('genus', 200)->default('');
                $table->string('species', 200)->default('');
                $table->string('foto', 200)->default('');
            });
        }

        if (!Schema::hasTable('data_gulma')) {
            Schema::create('data_gulma', function (Blueprint $table) {
                $table->increments('id_gulma');
                $table->string('nama_gulma', 255);
                $table->string('foto', 255)->nullable();
                $table->longText('deskripsi')->nullable();
                $table->longText('atribut_dinamis')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('data_senyawa')) {
            Schema::create('data_senyawa', function (Blueprint $table) {
                $table->increments('id_senyawa');
                $table->string('nama_tanaman', 1000);
                $table->string('senyawa', 200)->default('');
            });
        }
    }

    public function down(): void
    {
        // Non-destructive: legacy tables may hold production data
    }
};
