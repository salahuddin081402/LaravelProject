<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            // Add as nullable first to be safe on huge tables, then backfill, then make not null if you want.
            $table->tinyInteger('status')->nullable()->after('logo')->index();
        });

        // Backfill existing rows to Active (1)
        DB::table('companies')->whereNull('status')->update(['status' => 1]);

        // Optional: enforce not-null + default going forward
        Schema::table('companies', function (Blueprint $table) {
            $table->tinyInteger('status')->default(1)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
