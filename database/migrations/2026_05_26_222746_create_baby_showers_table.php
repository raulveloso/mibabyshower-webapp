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
        Schema::create('baby_showers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique(); // Para generar la URL única pública
            $table->date('event_date')->nullable();
            $table->time('event_time')->nullable();
            $table->string('location')->nullable();
            $table->string('address')->nullable();
            $table->text('welcome_message')->nullable();
            $table->text('description')->nullable();
            $table->string('baby_name')->nullable(); // Puede quedar en blanco
            $table->date('due_date')->nullable();
            $table->string('baby_gender')->nullable(); // Puede quedar en blanco
            $table->enum('status', ['published', 'hidden', 'closed'])->default('hidden');
            $table->string('main_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('baby_showers');
    }
};
