<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_tentangs', function (Blueprint $table) {
            if (!Schema::hasColumn('landing_tentangs', 'status')) {
                $table->boolean('status')->default(1)->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('landing_tentangs', function (Blueprint $table) {
            if (Schema::hasColumn('landing_tentangs', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
