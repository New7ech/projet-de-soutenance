<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('notifications')) {
            return;
        }

        $addMensuelsId = !Schema::hasColumn('notifications', 'mensuels_id');
        $addFormulairebarsId = !Schema::hasColumn('notifications', 'formulairebars_id');

        if ($addMensuelsId || $addFormulairebarsId) {
            Schema::table('notifications', function (Blueprint $table) use ($addMensuelsId, $addFormulairebarsId) {
                if ($addMensuelsId) {
                    $table->integer('mensuels_id')->nullable();
                }

                if ($addFormulairebarsId) {
                    $table->integer('formulairebars_id')->nullable();
                }
            });
        }

        $readAtType = Schema::hasColumn('notifications', 'read_at')
            ? Schema::getColumnType('notifications', 'read_at')
            : null;

        if ($readAtType === null) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->timestamp('read_at')->nullable();
            });
        }

        if (in_array($readAtType, ['bool', 'boolean'], true)) {
            DB::statement('ALTER TABLE notifications ALTER COLUMN read_at DROP DEFAULT');
            DB::statement(
                "ALTER TABLE notifications ALTER COLUMN read_at TYPE TIMESTAMP WITHOUT TIME ZONE USING CASE WHEN read_at IS TRUE THEN CURRENT_TIMESTAMP ELSE NULL END"
            );
        }

        if ($addMensuelsId && Schema::hasTable('mensuels')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->foreign('mensuels_id', 'notifications_mensuels_id_foreign')
                    ->references('id')
                    ->on('mensuels')
                    ->nullOnDelete();
            });
        }

        if ($addFormulairebarsId && Schema::hasTable('formulairebars')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->foreign('formulairebars_id', 'notifications_formulairebars_id_foreign')
                    ->references('id')
                    ->on('formulairebars')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('notifications')) {
            return;
        }

        if (Schema::hasColumn('notifications', 'mensuels_id')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropForeign('notifications_mensuels_id_foreign');
            });
        }

        if (Schema::hasColumn('notifications', 'formulairebars_id')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropForeign('notifications_formulairebars_id_foreign');
            });
        }

        $readAtType = Schema::hasColumn('notifications', 'read_at')
            ? Schema::getColumnType('notifications', 'read_at')
            : null;

        if (in_array($readAtType, ['timestamp', 'datetime'], true)) {
            DB::statement('ALTER TABLE notifications ALTER COLUMN read_at DROP DEFAULT');
            DB::statement(
                "ALTER TABLE notifications ALTER COLUMN read_at TYPE BOOLEAN USING CASE WHEN read_at IS NULL THEN NULL ELSE TRUE END"
            );
        }

        $columnsToDrop = [];

        if (Schema::hasColumn('notifications', 'mensuels_id')) {
            $columnsToDrop[] = 'mensuels_id';
        }

        if (Schema::hasColumn('notifications', 'formulairebars_id')) {
            $columnsToDrop[] = 'formulairebars_id';
        }

        if ($columnsToDrop !== []) {
            Schema::table('notifications', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }
};
