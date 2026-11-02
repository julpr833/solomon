<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'habito' => 'habito_usuario_id_foreign',
        'preferencias_usuario' => 'preferencias_usuario_usuario_id_foreign',
        'recompensa' => 'recompensa_usuario_id_foreign',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('usuario')) {
            return;
        }

        foreach (self::TABLES as $table => $foreignKey) {
            if (! Schema::hasTable($table) || ! $this->referencesLegacyUserTable($table, $foreignKey)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($foreignKey) {
                $blueprint->dropForeign($foreignKey);
            });

            Schema::table($table, function (Blueprint $blueprint) use ($foreignKey) {
                $blueprint->foreign('Usuario_ID', $foreignKey)
                    ->references('ID_Usuario')
                    ->on('users')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('usuario')) {
            return;
        }

        foreach (self::TABLES as $table => $foreignKey) {
            if (! Schema::hasTable($table) || ! $this->referencesUsersTable($table, $foreignKey)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($foreignKey) {
                $blueprint->dropForeign($foreignKey);
            });

            Schema::table($table, function (Blueprint $blueprint) use ($foreignKey) {
                $blueprint->foreign('Usuario_ID', $foreignKey)
                    ->references('ID_Usuario')
                    ->on('usuario')
                    ->cascadeOnDelete();
            });
        }
    }

    private function referencesLegacyUserTable(string $table, string $foreignKey): bool
    {
        return DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $foreignKey)
            ->where('REFERENCED_TABLE_NAME', 'usuario')
            ->exists();
    }

    private function referencesUsersTable(string $table, string $foreignKey): bool
    {
        return DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $foreignKey)
            ->where('REFERENCED_TABLE_NAME', 'users')
            ->exists();
    }
};
