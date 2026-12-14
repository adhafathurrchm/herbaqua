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
        if (!Schema::hasTable('visi_misi')) {
            Schema::create('visi_misi', function (Blueprint $table) {
                $table->increments('id');
                $table->string('label_fondasi')->default('FONDASI KELEMBAGAAN');
                $table->string('judul_utama')->default('Visi, Misi & Tujuan Herbaquatic Indonesia');
                $table->text('subjudul')->nullable();
                $table->string('card1_judul')->default('Visi & Misi');
                $table->text('card1_isi')->nullable();
                $table->string('card1_badge')->default('Jaringan Komunitas & Akademisi Terpadu');
                $table->string('card2_judul')->default('Tujuan');
                $table->text('card2_isi')->nullable();
                $table->string('card2_badge')->default('Pertukaran Informasi Biodiversitas Global');
                $table->timestamps();
            });

            DB::table('visi_misi')->insert([
                'id' => 1,
                'label_fondasi' => 'FONDASI KELEMBAGAAN',
                'judul_utama' => 'Visi, Misi & Tujuan Herbaquatic Indonesia',
                'subjudul' => 'Komitmen ilmiah Herbaquatic Indonesia dalam melestarikan plasma nutfah perairan nusantara.',
                'card1_judul' => 'Visi & Misi',
                'card1_isi' => 'Herbaquatic Indonesia menyatukan orang-orang dengan minat yang sama dalam memahami dan mengenal tumbuhan air dan habitat perairan di Indonesia.',
                'card1_badge' => 'Jaringan Komunitas & Akademisi Terpadu',
                'card2_judul' => 'Tujuan',
                'card2_isi' => 'Herbaquatic Indonesia bertujuan untuk mempromosikan studi, konservasi dan spesies tumbuhan air Indonesia dan dunia dan untuk menyediakan forum untuk pertukaran informasi.',
                'card2_badge' => 'Pertukaran Informasi Biodiversitas Global',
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
        Schema::dropIfExists('visi_misi');
    }
};

