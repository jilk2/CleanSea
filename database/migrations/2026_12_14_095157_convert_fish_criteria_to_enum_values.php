<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Old criteria sentences mapped to their FishCriterion type and value.
     *
     * @var array<string, array{0: string, 1: string|null}>
     */
    private array $criteria = [
        'Make an account.' => ['registered', null],
        'Make your first donation.' => ['donation_count', '1'],
        'Make a donation to Thailand.' => ['donated_to_country', 'Thailand'],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('fish', function (Blueprint $table) {
            $table->string('criteria_value')->nullable()->after('criteria');
        });

        foreach ($this->criteria as $sentence => [$type, $value]) {
            DB::table('fish')
                ->where('criteria', $sentence)
                ->update(['criteria' => $type, 'criteria_value' => $value]);
        }

        Schema::table('fish_users', function (Blueprint $table) {
            $table->timestamp('collected_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fish_users', function (Blueprint $table) {
            $table->dropColumn('collected_at');
        });

        foreach ($this->criteria as $sentence => [$type, $value]) {
            DB::table('fish')
                ->where('criteria', $type)
                ->where('criteria_value', $value)
                ->update(['criteria' => $sentence]);
        }

        Schema::table('fish', function (Blueprint $table) {
            $table->dropColumn('criteria_value');
        });
    }
};
