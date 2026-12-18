<?php

/*====================ENCABEZADO====================
MIGRACIÓN: índices de llaves foráneas sin cobertura
ARCHIVO: database/migrations/2026_12_17_000020_agregar_indices_llaves_foraneas.php
==================================================*/

/*=====================DETALLES=====================
QUÉ HACE: crea un índice por columna de llave foránea que no está cubierta.
VINCULADO A: cierra DB-02 del contrato E01 y las uniones de los listados operativos.
SI SE ALTERA: las uniones vuelven a escaneo secuencial con crecimiento sin techo.
FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
==================================================*/

/* ================CUERPO DEL CÓDIGO================= */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * ====================ENCABEZADO====================
     * FUNCIÓN: up() | ROL: migración de esquema
     * =====================DETALLES=====================
     * QUÉ HACE: detecta FKs sin índice en sus tres primeras columnas y las indexa.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia | ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    public function up(): void
    {
        $llaves = DB::select("
            SELECT n.nspname AS esquema, cl.relname AS tabla, att.attname AS columna
            FROM pg_constraint c
            JOIN pg_namespace n ON n.oid = c.connamespace
            JOIN pg_class cl ON cl.oid = c.conrelid
            JOIN LATERAL unnest(c.conkey) AS k(attnum) ON true
            JOIN pg_attribute att ON att.attrelid = c.conrelid AND att.attnum = k.attnum
            WHERE c.contype = 'f'
              AND n.nspname NOT IN ('pg_catalog', 'information_schema')
              AND NOT EXISTS (
                SELECT 1 FROM pg_index i
                WHERE i.indrelid = c.conrelid
                  AND (i.indkey[0] = k.attnum OR i.indkey[1] = k.attnum OR i.indkey[2] = k.attnum)
              )
            ORDER BY n.nspname, cl.relname, att.attname
        ");

        foreach ($llaves as $llave) {
            $nombreIndice = mb_substr('idx_fk_'.$llave->esquema.'_'.$llave->tabla.'_'.$llave->columna, 0, 63);
            DB::statement(sprintf(
                'CREATE INDEX IF NOT EXISTS "%s" ON "%s"."%s" ("%s")',
                $nombreIndice,
                $llave->esquema,
                $llave->tabla,
                $llave->columna
            ));
        }
    }

    /**
     * ====================ENCABEZADO====================
     * FUNCIÓN: down() | ROL: migración de esquema
     * =====================DETALLES=====================
     * QUÉ HACE: retira únicamente los índices creados por esta migración.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia | ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    public function down(): void
    {
        $indices = DB::select("
            SELECT schemaname AS esquema, indexname AS nombre
            FROM pg_indexes
            WHERE schemaname NOT IN ('pg_catalog', 'information_schema')
              AND indexname LIKE 'idx_fk_%'
        ");

        foreach ($indices as $indice) {
            DB::statement(sprintf('DROP INDEX IF EXISTS "%s"."%s"', $indice->esquema, $indice->nombre));
        }
    }
};

/* ===========FIN DEL FRAGMENTO DE CÓDIGO============ */
