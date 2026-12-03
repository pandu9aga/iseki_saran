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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->string('text');
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            'akan dijadwalkan perbaikannya',
            'sangat memudahkan pekerjaan',
            'meningkatkan keselamatan',
            'meningkatkan kualitas',
            'lingkungan kerja tambah nyaman',
            'saran anda ditolak',
            'saran anda lumayan',
            'Saran anda bagus. -> Dear Leader tolong di jadwalkan pengerjaanya',
            'Terkait Hal ini, anda punya saran kek apa?',
            'Akan baik untuk keselamatan',
            'Akan baik untuk kualitas',
        ];

        foreach ($defaults as $text) {
            DB::table('comments')->insert([
                'text' => $text,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
