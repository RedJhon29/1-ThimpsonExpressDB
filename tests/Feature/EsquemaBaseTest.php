<?php

/*====================ENCABEZADO====================
PRUEBA: EsquemaBaseTest — verificación del esquema base de E01
ARCHIVO: tests/Feature/EsquemaBaseTest.php
==================================================*/

/*=====================DETALLES=====================
QUÉ HACE: comprueba tablas, extensiones, geografía, RLS y semilla en PostgreSQL de prueba.
VINCULADO A: docs/01-datos/verificacion.md; migraciones de E01; phpunit.xml.
SI SE ALTERA: actualizar la evidencia de E01 y esta suite en el mismo commit.
FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
==================================================*/

/* ================CUERPO DEL CÓDIGO================= */

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class EsquemaBaseTest extends TestCase
{
    use RefreshDatabase;

    /** @var bool Semilla mínima de E01 aplicada por RefreshDatabase. */
    protected $seed = true;

    /**
     * ====================ENCABEZADO====================
     * MÉTODO: test_esquema_y_extensiones() | ROL: prueba de integración
     * =====================DETALLES=====================
     * QUÉ HACE: verifica el conteo de tablas de dominio y las extensiones exigidas por E01.
     * VINCULADO A: docs/01-datos/verificacion.md; migración 000000_crear_extensiones_y_esquemas.
     * SI SE ALTERA: ajustar la evidencia y el conteo si cambia el modelo de datos.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
     * ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    public function test_esquema_y_extensiones(): void
    {
        $tablasDominio = DB::select(
            "SELECT count(*) AS total FROM pg_tables
             WHERE schemaname NOT IN ('pg_catalog', 'information_schema', 'public')"
        );

        $this->assertSame(112, (int) $tablasDominio[0]->total);

        $extensiones = DB::select('SELECT extname FROM pg_extension ORDER BY extname');
        $nombres = array_map(static fn (object $fila): string => $fila->extname, $extensiones);

        $this->assertContains('postgis', $nombres);
        $this->assertContains('citext', $nombres);
        $this->assertContains('pg_trgm', $nombres);
        $this->assertContains('pgcrypto', $nombres);
    }

    /**
     * ====================ENCABEZADO====================
     * MÉTODO: test_columnas_geograficas_con_indice_gist() | ROL: prueba de integración
     * =====================DETALLES=====================
     * QUÉ HACE: verifica columnas geography y sus índices GIST en orders y fleet.
     * VINCULADO A: docs/01-datos/verificacion.md; migraciones de orders y fleet.
     * SI SE ALTERA: revisar PostGIS y el plan de consultas si cambia el índice.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
     * ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    public function test_columnas_geograficas_con_indice_gist(): void
    {
        $columnas = DB::select(
            "SELECT count(*) AS total
             FROM information_schema.columns
             WHERE udt_name = 'geography'
               AND table_schema IN ('orders', 'fleet')"
        );

        $this->assertSame(4, (int) $columnas[0]->total);

        $indices = DB::select(
            "SELECT count(*) AS total FROM pg_indexes WHERE indexdef ILIKE '% USING gist %'"
        );

        $this->assertGreaterThanOrEqual(4, (int) $indices[0]->total);
    }

    /**
     * ====================ENCABEZADO====================
     * MÉTODO: test_aislamiento_por_fila_activo() | ROL: prueba de integración
     * =====================DETALLES=====================
     * QUÉ HACE: verifica que las 96 tablas de dominio tengan RLS y su política activa.
     * VINCULADO A: docs/01-datos/verificacion.md; migración 000019_aplicar_rls.
     * SI SE ALTERA: revisar AislamientoRlsTest y la matriz de tenants del corpus.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
     * ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    public function test_aislamiento_por_fila_activo(): void
    {
        $conRls = DB::select(
            "SELECT count(*) AS total FROM pg_tables
             WHERE rowsecurity
               AND schemaname NOT IN ('pg_catalog', 'information_schema', 'public')"
        );
        $politicas = DB::select(
            "SELECT count(*) AS total FROM pg_policies
             WHERE schemaname NOT IN ('pg_catalog', 'information_schema', 'public')"
        );

        $this->assertSame(96, (int) $conRls[0]->total);
        $this->assertSame(96, (int) $politicas[0]->total);
    }

    /**
     * ====================ENCABEZADO====================
     * MÉTODO: test_semilla_minima() | ROL: prueba de integración
     * =====================DETALLES=====================
     * QUÉ HACE: verifica la semilla mínima de planes, servicios y tenant operativo.
     * VINCULADO A: docs/01-datos/verificacion.md; database/seeders/.
     * SI SE ALTERA: actualizar la evidencia de semilla y los conteos de esta prueba.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
     * ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    public function test_semilla_minima(): void
    {
        $this->assertSame(4, DB::table('billing.planes')->count());
        $this->assertSame(7, DB::table('catalog.servicios')->count());
        $this->assertSame(1, DB::table('core.inquilinos')->count());
    }
}

/* ===========FIN DEL FRAGMENTO DE CÓDIGO============ */
