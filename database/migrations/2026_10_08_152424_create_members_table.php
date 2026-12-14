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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('no');
            $table->string('name');
            $table->string('badge')->nullable();
            $table->string('badge_style')->nullable();
            $table->text('affiliation')->nullable();
            $table->string('specialty')->nullable();
            $table->unsignedSmallInteger('col_span')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
