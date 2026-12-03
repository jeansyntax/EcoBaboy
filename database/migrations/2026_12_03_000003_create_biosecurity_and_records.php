<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biosecurity_checks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('week_of');
            $t->json('answers');
            $t->unsignedTinyInteger('score');
            $t->timestamps();
            $t->unique(['user_id', 'week_of']);
        });

        Schema::table('pig_batches', function (Blueprint $t) {
            $t->unsignedInteger('initial_head_count')->nullable();
        });
        DB::table('pig_batches')->update(['initial_head_count' => DB::raw('head_count')]);

        Schema::create('batch_records', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pig_batch_id')->constrained('pig_batches')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('recorded_on');
            $t->string('type', 20); // feed, weight, death, sale, expense
            $t->decimal('quantity', 10, 2)->nullable();
            $t->decimal('amount', 12, 2)->nullable();
            $t->string('note', 255)->nullable();
            $t->timestamps();
            $t->index(['pig_batch_id', 'type']);
        });

        Schema::create('pig_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('pig_batch_id')->nullable()->constrained('pig_batches')->nullOnDelete();
            $t->date('moved_on');
            $t->string('direction', 3); // in, out
            $t->string('kind', 12);     // pigs, pork, other
            $t->unsignedInteger('quantity')->nullable();
            $t->string('party', 150);   // where it came from / went to
            $t->string('barangay', 120)->nullable();
            $t->string('vehicle', 40)->nullable();
            $t->string('note', 255)->nullable();
            $t->timestamps();
            $t->index(['user_id', 'moved_on']);
        });

        Schema::create('health_tasks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('pig_batch_id')->nullable()->constrained('pig_batches')->nullOnDelete();
            $t->string('type', 20); // vaccine, deworming, iron, treatment, other
            $t->string('title', 150);
            $t->date('due_on');
            $t->date('done_on')->nullable();
            $t->string('note', 255)->nullable();
            $t->timestamps();
            $t->index(['user_id', 'due_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_tasks');
        Schema::dropIfExists('pig_movements');
        Schema::dropIfExists('batch_records');
        Schema::table('pig_batches', fn (Blueprint $t) => $t->dropColumn('initial_head_count'));
        Schema::dropIfExists('biosecurity_checks');
    }
};
