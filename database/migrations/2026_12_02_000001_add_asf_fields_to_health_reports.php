<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('health_reports', function (Blueprint $t) {
            // null = not an ASF report; suspected -> confirmed / ruled_out (set by the admin)
            $t->string('asf_status')->nullable()->after('status')->index();
            $t->decimal('latitude', 10, 7)->nullable()->after('barangay');
            $t->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('health_reports', function (Blueprint $t) {
            $t->dropColumn(['asf_status', 'latitude', 'longitude']);
        });
    }
};
