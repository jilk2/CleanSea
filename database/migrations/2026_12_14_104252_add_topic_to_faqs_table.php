<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The FAQ page groups its questions by topic. FAQ articles written before topics existed go under "About CleanSea".
     */
    public function up(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->string('topic')->default('about');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn('topic');
        });
    }
};
