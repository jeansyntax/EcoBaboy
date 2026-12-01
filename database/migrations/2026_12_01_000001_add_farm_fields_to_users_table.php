<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('farmer')->after('password');
            $t->string('farm_name')->nullable()->after('role');
            $t->string('barangay')->nullable()->after('farm_name');
            $t->string('phone')->nullable()->after('barangay');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['role', 'farm_name', 'barangay', 'phone']);
        });
    }
};
