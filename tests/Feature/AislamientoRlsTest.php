<?php

/*====================ENCABEZADO====================
PRUEBA: AislamientoRlsTest — A/B real de RLS entre tenants
ARCHIVO: tests/Feature/AislamientoRlsTest.php
==================================================*/

/*=====================DETALLES=====================
QUÉ HACE: comprueba que un rol sin BYPASSRLS no ve ni inserta filas de otro tenant.
VINCULADO A: docs/01-datos/verificacion.md §5; migración 000019_aplicar_rls.
SI SE ALTERA: revisar las políticas de tenant y la evidencia de aislamiento de E01.
FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
==================================================*/

/* ================CUERPO DEL CÓDIGO================= */

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class AislamientoRlsTest extends TestCase
{
    use RefreshDatabase;

    /** @var bool Semilla mínima de E01 aplicada por RefreshDatabase. */
    protected $seed = true;

    /**
     * ====================ENCABEZADO====================
     * MÉTODO: test_bloquea_insercion_cruzada_entre_tenants() | ROL: prueba de integración
     * =====================DETALLES=====================
     * QUÉ HACE: aísla dos tenants y rechaza un insert cruzado con rol sin BYPASSRLS.
     * VINCULADO A: docs/01-datos/verificacion.md §5; core.roles y core.inquilinos.
     * SI SE ALTERA: revisar la política rls_roles_tenant y el tenant sembrado Ocotal.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
     * ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    public function test_bloquea_insercion_cruzada_entre_tenants(): void
    {
        $tenantA = $this->obtenerTenant('ocotal');
        $tenantB = $this->crearTenant('tenant-b-automatico');

        $this->prepararRolDePrueba();
        DB::statement('SET LOCAL ROLE rol_prueba_rls');

        $this->fijarTenant($tenantA);
        DB::table('core.roles')->insert([
            'id' => 900001,
            'uuid' => (string) Str::uuid(),
            'tenant_id' => $tenantA,
            'nombre' => 'rol-tenant-a',
        ]);
        $this->assertSame(1, DB::table('core.roles')->where('tenant_id', $tenantA)->count());

        $this->fijarTenant($tenantB);
        $this->assertSame(0, DB::table('core.roles')->where('tenant_id', $tenantA)->count());
        DB::table('core.roles')->insert([
            'id' => 900002,
            'uuid' => (string) Str::uuid(),
            'tenant_id' => $tenantB,
            'nombre' => 'rol-tenant-b',
        ]);
        $this->assertSame(1, DB::table('core.roles')->where('tenant_id', $tenantB)->count());

        $this->expectException(QueryException::class);
        $this->expectExceptionMessageMatches('/pol[ií]tica|viol|security|policy/i');
        DB::table('core.roles')->insert([
            'id' => 900003,
            'uuid' => (string) Str::uuid(),
            'tenant_id' => $tenantA,
            'nombre' => 'rol-cruzado-prohibido',
        ]);
    }

    /**
     * ====================ENCABEZADO====================
     * MÉTODO: obtenerTenant() | ROL: helper de prueba
     * =====================DETALLES=====================
     * QUÉ HACE: obtiene el uuid del tenant sembrado con un slug dado. SIN VÍNCULOS EXTERNOS.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
     * ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    private function obtenerTenant(string $slug): string
    {
        $uuid = DB::table('core.inquilinos')->where('slug', $slug)->value('uuid');
        $this->assertNotNull($uuid, sprintf('No existe el tenant %s en la semilla.', $slug));

        return (string) $uuid;
    }

    /**
     * ====================ENCABEZADO====================
     * MÉTODO: crearTenant() | ROL: helper de prueba
     * =====================DETALLES=====================
     * QUÉ HACE: crea un tenant temporal dentro de la transacción de RefreshDatabase. SIN VÍNCULOS EXTERNOS.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
     * ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    private function crearTenant(string $slug): string
    {
        $uuid = (string) Str::uuid();
        DB::table('core.inquilinos')->insert([
            'uuid' => $uuid,
            'slug' => $slug,
            'nombre' => 'Tenant temporal de prueba',
        ]);

        return $uuid;
    }

    /**
     * ====================ENCABEZADO====================
     * MÉTODO: prepararRolDePrueba() | ROL: helper de prueba
     * =====================DETALLES=====================
     * QUÉ HACE: asegura el rol sin BYPASSRLS y sus permisos mínimos sobre core.roles.
     * VINCULADO A: docs/01-datos/verificacion.md §5; rol_prueba_rls.
     * SI SE ALTERA: ampliar los grants si la prueba pasa a otra tabla con RLS.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
     * ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    private function prepararRolDePrueba(): void
    {
        DB::statement(
            'DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = \'rol_prueba_rls\') '
            .'THEN CREATE ROLE rol_prueba_rls NOLOGIN NOSUPERUSER NOBYPASSRLS; END IF; END $$;'
        );
        DB::statement('GRANT USAGE ON SCHEMA core TO rol_prueba_rls');
        DB::statement('GRANT SELECT, INSERT ON core.roles TO rol_prueba_rls');
        DB::statement('GRANT rol_prueba_rls TO CURRENT_USER');
    }

    /**
     * ====================ENCABEZADO====================
     * MÉTODO: fijarTenant() | ROL: helper de prueba
     * =====================DETALLES=====================
     * QUÉ HACE: fija app.tenant_id solo para la transacción activa mediante set_config. SIN VÍNCULOS EXTERNOS.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
     * ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    private function fijarTenant(string $tenantUuid): void
    {
        DB::statement('SELECT set_config(?, ?, true)', ['app.tenant_id', $tenantUuid]);
    }
}

/* ===========FIN DEL FRAGMENTO DE CÓDIGO============ */
