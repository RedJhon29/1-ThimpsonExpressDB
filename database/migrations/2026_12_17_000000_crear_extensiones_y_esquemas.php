<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        $extensiones = ['pgcrypto', '"uuid-ossp"', 'citext', 'postgis', 'pg_trgm'];
        foreach ($extensiones as $ext) {
            try {
                DB::statement("CREATE EXTENSION IF NOT EXISTS $ext");
            } catch (Throwable $e) {
                // Extensión no disponible en este entorno (p. ej. postgis); se continúa.
            }
        }
        DB::statement('CREATE SCHEMA IF NOT EXISTS core');
        DB::statement('CREATE SCHEMA IF NOT EXISTS billing');
        DB::statement('CREATE SCHEMA IF NOT EXISTS business');
        DB::statement('CREATE SCHEMA IF NOT EXISTS catalog');
        DB::statement('CREATE SCHEMA IF NOT EXISTS orders');
        DB::statement('CREATE SCHEMA IF NOT EXISTS fleet');
        DB::statement('CREATE SCHEMA IF NOT EXISTS auction');
        DB::statement('CREATE SCHEMA IF NOT EXISTS cms');
        DB::statement('CREATE SCHEMA IF NOT EXISTS chat');
        DB::statement('CREATE SCHEMA IF NOT EXISTS dispatch');
        DB::statement('CREATE SCHEMA IF NOT EXISTS notifications');
        DB::statement('CREATE SCHEMA IF NOT EXISTS analytics');
        DB::statement('CREATE SCHEMA IF NOT EXISTS support');
        DB::statement('CREATE SCHEMA IF NOT EXISTS ops');
        DB::statement('CREATE SCHEMA IF NOT EXISTS qa');
    }

    public function down(): void
    {
        DB::statement('DROP SCHEMA IF EXISTS qa CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS ops CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS support CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS analytics CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS notifications CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS dispatch CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS chat CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS cms CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS auction CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS fleet CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS orders CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS catalog CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS business CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS billing CASCADE');
        DB::statement('DROP SCHEMA IF EXISTS core CASCADE');
    }
};
