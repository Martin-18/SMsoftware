<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Código aleatorio (ULID) para las direcciones del panel, en lugar del número de la base de datos:
 * /admin/contacts/01jf3k... en vez de /admin/contacts/1, que se puede adivinar.
 */
return new class extends Migration
{
    private const TABLES = ['contacts', 'services'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->string('public_id', 26)->nullable()->after('id');
            });

            DB::table($table)->whereNull('public_id')->orderBy('id')->each(function (object $row) use ($table) {
                DB::table($table)->where('id', $row->id)->update(['public_id' => Str::lower((string) Str::ulid())]);
            });

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->string('public_id', 26)->nullable(false)->change();
                $blueprint->unique('public_id');
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropUnique(['public_id']);
                $blueprint->dropColumn('public_id');
            });
        }
    }
};
