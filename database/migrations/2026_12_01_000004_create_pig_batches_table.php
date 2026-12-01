<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pig_batches', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('pen_id')->nullable()->constrained()->nullOnDelete();
            $t->string('batch_name');
            $t->string('stage')->default('grower');
            $t->unsignedInteger('head_count');
            $t->decimal('avg_weight_kg', 6, 2)->nullable();
            $t->date('date_in');
            $t->string('status')->default('active');
            $t->text('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pig_batches');
    }
};
