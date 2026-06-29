<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('position_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users');
            $table->text('manifesto')->nullable();
            $table->string('photo_url')->nullable();
            $table->string('party_affiliation')->nullable();
            $table->string('slogan')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->integer('display_order')->default(0);
            $table->timestamps();
            
            $table->unique(['position_id', 'student_id']);
            $table->index(['position_id', 'is_approved']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};