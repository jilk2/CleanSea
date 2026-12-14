<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The users table was created with the text 'false' as the default of the admin column, which
     * reads as true once cast to a boolean. Turn the stored text into real booleans and default to false.
     */
    public function up(): void
    {
        DB::table('users')->update([
            'admin' => DB::raw("CASE WHEN admin IN ('true', '1', 1) THEN 1 ELSE 0 END"),
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('admin')->default(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The text default was a defect, so there is nothing to restore.
    }
};
