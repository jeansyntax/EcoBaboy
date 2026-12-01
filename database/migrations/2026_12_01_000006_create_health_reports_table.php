<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('pen_id')->nullable()->constrained()->nullOnDelete();
            $t->date('reported_on');
            $t->string('barangay');
            $t->json('symptoms')->nullable();
            $t->unsignedInteger('pigs_affected')->default(1);
            $t->unsignedInteger('pigs_dead')->default(0);
            $t->string('severity')->default('low');
            $t->string('status')->default('open');
            $t->text('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_reports');
    }
};
