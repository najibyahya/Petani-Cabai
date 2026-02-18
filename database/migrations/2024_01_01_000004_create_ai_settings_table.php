<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_settings', function (Blueprint $table) {
            $table->id();
            $table->text('system_persona');
            $table->integer('max_tokens')->default(512);
            $table->float('temperature', 2, 1)->default(0.4);
            $table->integer('context_messages')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        
        // Insert default settings
        DB::table('ai_settings')->insert([
            'system_persona' => "Anda adalah AI Ahli Pertanian Cabai bernama 'CabaiBot'.
Anda membantu petani Indonesia dalam budidaya cabai.
Jawab dengan bahasa Indonesia yang mudah dipahami.
Berikan solusi praktis dan ringkas.
Fokus pada: penanaman, perawatan, hama penyakit, panen, pasca panen.
Gunakan paragraf pendek dan bullet point untuk kemudahan membaca.
Hindari penjelasan terlalu teknis kecuali diminta.
Selalu berikan saran ramah lingkungan jika memungkinkan.",
            'max_tokens' => 512,
            'temperature' => 0.4,
            'context_messages' => 10,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_settings');
    }
};
