<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Archived articles and FAQ articles stay in the admin dashboard but are hidden from visitors.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->timestamp('archived_at')->nullable();
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->timestamp('archived_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('archived_at');
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn('archived_at');
        });
    }
};
