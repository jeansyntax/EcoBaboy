<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bedding_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('pen_id')->constrained()->cascadeOnDelete();
            $t->date('logged_at');
            $t->unsignedSmallInteger('depth_cm');
            $t->string('moisture')->default('good');
            $t->decimal('temperature_c', 4, 1)->nullable();
            $t->string('action')->default('none');
            $t->text('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bedding_logs');
    }
};
