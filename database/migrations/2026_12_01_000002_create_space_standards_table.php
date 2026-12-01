<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('space_standards', function (Blueprint $t) {
            $t->id();
            $t->string('stage')->unique();
            $t->string('label');
            $t->string('weight_range')->nullable();
            $t->decimal('space_per_pig', 4, 2);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('space_standards');
    }
};
