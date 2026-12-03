<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farm_alerts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('report_id')->nullable();
            $t->string('type', 40);
            $t->string('title');
            $t->text('body');
            $t->string('url')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'read_at']);
            $t->unique(['user_id', 'report_id', 'type']);
        });

        Schema::create('asf_case_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('health_report_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('stage', 30);
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::table('health_reports', function (Blueprint $t) {
            $t->string('asf_stage', 30)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('health_reports', fn (Blueprint $t) => $t->dropColumn('asf_stage'));
        Schema::dropIfExists('asf_case_events');
        Schema::dropIfExists('farm_alerts');
    }
};
