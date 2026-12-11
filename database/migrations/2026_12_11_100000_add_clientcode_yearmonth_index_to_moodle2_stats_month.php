<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds a (non-unique) index on clientcode + yearmonth to agoraportal_moodle2_stats_month, as agoraportal_nodes_stats_month
 * already has. Without it, statistics.php reads the whole table twice for every Moodle school every night.
 */
return new class extends Migration
{
    private const TABLE = 'agoraportal_moodle2_stats_month';
    private const INDEX = 'clientcodeyearmonth';

    public function up(): void
    {
        if (!Schema::hasIndex(self::TABLE, self::INDEX)) {
            Schema::table(self::TABLE, static function (Blueprint $table) {
                $table->index(['clientcode', 'yearmonth'], self::INDEX);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex(self::TABLE, self::INDEX)) {
            Schema::table(self::TABLE, static function (Blueprint $table) {
                $table->dropIndex(self::INDEX);
            });
        }
    }
};
