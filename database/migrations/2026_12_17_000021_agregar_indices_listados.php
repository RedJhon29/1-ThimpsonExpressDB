<?php

/*====================ENCABEZADO====================
MIGRACIÓN: índices compuestos de listados operativos
ARCHIVO: database/migrations/2026_12_17_000021_agregar_indices_listados.php
==================================================*/

/*=====================DETALLES=====================
QUÉ HACE: indexa las diez consultas de listado con (tenant, estado, fecha) u order.
VINCULADO A: cierra DB-03 del contrato E01 y los EXPLAIN de docs/01-datos.
SI SE ALTERA: los listados crecen a escaneo secuencial y rompen el p95 de 80 ms.
FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia
ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
==================================================*/

/* ================CUERPO DEL CÓDIGO================= */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** @var array<int, array{0: string, 1: string, 2: string, 3: string}> */
    private array $indices = [
        ['orders', 'pedidos', 'idx_listado_pedidos_tenant_estado_fecha', 'tenant_id, estado, created_at DESC'],
        ['orders', 'paradas_pedido', 'idx_listado_paradas_pedido_tenant_pedido_secuencia', 'tenant_id, pedido_id, secuencia'],
        ['orders', 'historial_estado_pedido', 'idx_listado_historial_tenant_pedido_fecha', 'tenant_id, pedido_id, created_at DESC'],
        ['catalog', 'servicios', 'idx_listado_servicios_activo_orden', 'activo, orden'],
        ['catalog', 'productos', 'idx_listado_productos_tenant_negocio_estado', 'tenant_id, negocio_id, estado, nombre'],
        ['business', 'negocios', 'idx_listado_negocios_tenant_estado_fecha', 'tenant_id, estado, created_at DESC'],
        ['auction', 'subastas', 'idx_listado_subastas_tenant_estado_termina', 'tenant_id, estado, termina_at'],
        ['auction', 'pujas_subasta', 'idx_listado_pujas_tenant_subasta_monto', 'tenant_id, subasta_id, monto_centavos DESC'],
        ['fleet', 'ubicaciones_conductor', 'idx_listado_ubicaciones_tenant_conductor_fecha', 'tenant_id, conductor_id, registrado_at DESC'],
        ['fleet', 'turnos_conductor', 'idx_listado_turnos_tenant_estado_fecha', 'tenant_id, estado, iniciado_at DESC'],
        ['billing', 'facturas', 'idx_listado_facturas_tenant_estado_vence', 'tenant_id, estado, vence_at'],
    ];

    /**
     * ====================ENCABEZADO====================
     * FUNCIÓN: up() | ROL: migración de esquema
     * =====================DETALLES=====================
     * QUÉ HACE: crea los índices compuestos declarados en $indices de forma idempotente.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia | ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    public function up(): void
    {
        foreach ($this->indices as [$esquema, $tabla, $nombre, $columnas]) {
            DB::statement(sprintf(
                'CREATE INDEX IF NOT EXISTS "%s" ON "%s"."%s" (%s)',
                $nombre,
                $esquema,
                $tabla,
                $columnas
            ));
        }
    }

    /**
     * ====================ENCABEZADO====================
     * FUNCIÓN: down() | ROL: migración de esquema
     * =====================DETALLES=====================
     * QUÉ HACE: retira solo los índices compuestos de listados declarados arriba.
     * FECHA: 2026-12-18 | LUGAR: Ocotal, Nueva Segovia | ESCRITO POR: ING. DENIS MANUEL LÓPEZ MOLINA.
     * ==================================================
     */
    public function down(): void
    {
        foreach ($this->indices as [$esquema, , $nombre]) {
            DB::statement(sprintf('DROP INDEX IF EXISTS "%s"."%s"', $esquema, $nombre));
        }
    }
};

/* ===========FIN DEL FRAGMENTO DE CÓDIGO============ */
