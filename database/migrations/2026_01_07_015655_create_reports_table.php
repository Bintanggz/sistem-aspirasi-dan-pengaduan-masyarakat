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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Masyarakat yang submit
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->string('image_path')->nullable(); // Path ke file gambar
            $table->enum('status', ['submitted', 'verified', 'in_process', 'completed'])->default('submitted');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null'); // Petugas yang ditugaskan
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null'); // Admin yang verifikasi
            $table->timestamp('verified_at')->nullable();
            $table->text('action_notes')->nullable(); // Catatan tindakan dari petugas
            $table->string('completion_proof_image')->nullable(); // Bukti penyelesaian dari petugas
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
