<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('absens', function (Blueprint $table) {
            $table->id(); // Auto increment
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('foto');
            $table->timestamp('waktu')->useCurrent();
            $table->string('doorprize')->nullable();
            $table->boolean('ambil')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absens');
    }
};
