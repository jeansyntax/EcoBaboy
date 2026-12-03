<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('farm_code', 20)->nullable()->unique();
            $t->decimal('latitude', 10, 7)->nullable();
            $t->decimal('longitude', 10, 7)->nullable();
        });

        // give every existing user an anonymous public code: EBF-001, EBF-002, ...
        $n = 0;
        foreach (DB::table('users')->orderBy('id')->pluck('id') as $id) {
            DB::table('users')->where('id', $id)->update(['farm_code' => sprintf('EBF-%03d', ++$n)]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['farm_code', 'latitude', 'longitude']);
        });
    }
};
