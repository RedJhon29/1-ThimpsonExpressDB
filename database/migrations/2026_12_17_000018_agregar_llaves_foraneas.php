<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        try {
            DB::statement('ALTER TABLE core.inquilinos ADD CONSTRAINT fk_inquilinos_plan_id FOREIGN KEY (plan_id) REFERENCES billing.planes(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.usuarios ADD CONSTRAINT fk_usuarios_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.roles ADD CONSTRAINT fk_roles_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.permisos ADD CONSTRAINT fk_permisos_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.registros_auditoria ADD CONSTRAINT fk_registros_auditoria_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.registros_auditoria ADD CONSTRAINT fk_registros_auditoria_actor_id FOREIGN KEY (actor_id) REFERENCES core.usuarios(uuid)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.eventos_salida ADD CONSTRAINT fk_eventos_salida_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.claves_idempotencia ADD CONSTRAINT fk_claves_idempotencia_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.tokens_acceso_personal ADD CONSTRAINT fk_tokens_acceso_personal_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.endpoints_webhook ADD CONSTRAINT fk_endpoints_webhook_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.entregas_webhook ADD CONSTRAINT fk_entregas_webhook_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.entregas_webhook ADD CONSTRAINT fk_entregas_webhook_endpoint_id FOREIGN KEY (endpoint_id) REFERENCES core.endpoints_webhook(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.intentos_inicio_sesion ADD CONSTRAINT fk_intentos_inicio_sesion_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.codigos_otp ADD CONSTRAINT fk_codigos_otp_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.dispositivos ADD CONSTRAINT fk_dispositivos_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.dispositivos ADD CONSTRAINT fk_dispositivos_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.registros_acceso ADD CONSTRAINT fk_registros_acceso_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.registros_acceso ADD CONSTRAINT fk_registros_acceso_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.identidades_bloqueadas ADD CONSTRAINT fk_identidades_bloqueadas_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.identidades_bloqueadas ADD CONSTRAINT fk_identidades_bloqueadas_bloqueado_por FOREIGN KEY (bloqueado_por) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.preferencias_usuario ADD CONSTRAINT fk_preferencias_usuario_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.preferencias_usuario ADD CONSTRAINT fk_preferencias_usuario_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.vistas_guardadas ADD CONSTRAINT fk_vistas_guardadas_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.vistas_guardadas ADD CONSTRAINT fk_vistas_guardadas_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE analytics.instantaneas_kpi ADD CONSTRAINT fk_instantaneas_kpi_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE support.tiquetes ADD CONSTRAINT fk_tiquetes_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE support.tiquetes ADD CONSTRAINT fk_tiquetes_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE support.tiquetes ADD CONSTRAINT fk_tiquetes_abierto_por FOREIGN KEY (abierto_por) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE support.tiquetes ADD CONSTRAINT fk_tiquetes_asignado_a FOREIGN KEY (asignado_a) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE chat.sesiones_chat ADD CONSTRAINT fk_sesiones_chat_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE chat.sesiones_chat ADD CONSTRAINT fk_sesiones_chat_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE chat.sesiones_chat ADD CONSTRAINT fk_sesiones_chat_asignado_a FOREIGN KEY (asignado_a) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE dispatch.eventos_despacho ADD CONSTRAINT fk_eventos_despacho_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE dispatch.eventos_despacho ADD CONSTRAINT fk_eventos_despacho_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE business.negocios ADD CONSTRAINT fk_negocios_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE business.negocios ADD CONSTRAINT fk_negocios_plan_id FOREIGN KEY (plan_id) REFERENCES billing.planes(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE business.miembros_negocio ADD CONSTRAINT fk_miembros_negocio_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE business.miembros_negocio ADD CONSTRAINT fk_miembros_negocio_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE business.miembros_negocio ADD CONSTRAINT fk_miembros_negocio_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE business.documentos_negocio ADD CONSTRAINT fk_documentos_negocio_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE business.documentos_negocio ADD CONSTRAINT fk_documentos_negocio_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE business.documentos_negocio ADD CONSTRAINT fk_documentos_negocio_revisado_por FOREIGN KEY (revisado_por) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE business.horarios_negocio ADD CONSTRAINT fk_horarios_negocio_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE business.horarios_negocio ADD CONSTRAINT fk_horarios_negocio_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE business.sucursales ADD CONSTRAINT fk_sucursales_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE business.sucursales ADD CONSTRAINT fk_sucursales_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE business.sucursales ADD CONSTRAINT fk_sucursales_direccion_id FOREIGN KEY (direccion_id) REFERENCES orders.direcciones(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.categorias ADD CONSTRAINT fk_categorias_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE catalog.categorias ADD CONSTRAINT fk_categorias_padre_id FOREIGN KEY (padre_id) REFERENCES catalog.categorias(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.productos ADD CONSTRAINT fk_productos_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE catalog.productos ADD CONSTRAINT fk_productos_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.productos ADD CONSTRAINT fk_productos_categoria_id FOREIGN KEY (categoria_id) REFERENCES catalog.categorias(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.variantes_producto ADD CONSTRAINT fk_variantes_producto_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE catalog.variantes_producto ADD CONSTRAINT fk_variantes_producto_producto_id FOREIGN KEY (producto_id) REFERENCES catalog.productos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.niveles_stock ADD CONSTRAINT fk_niveles_stock_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE catalog.niveles_stock ADD CONSTRAINT fk_niveles_stock_variante_id FOREIGN KEY (variante_id) REFERENCES catalog.variantes_producto(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.niveles_stock ADD CONSTRAINT fk_niveles_stock_sucursal_id FOREIGN KEY (sucursal_id) REFERENCES business.sucursales(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.movimientos_inventario ADD CONSTRAINT fk_movimientos_inventario_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE catalog.movimientos_inventario ADD CONSTRAINT fk_movimientos_inventario_variante_id FOREIGN KEY (variante_id) REFERENCES catalog.variantes_producto(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.movimientos_inventario ADD CONSTRAINT fk_movimientos_inventario_creado_por FOREIGN KEY (creado_por) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.promociones ADD CONSTRAINT fk_promociones_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE catalog.promociones ADD CONSTRAINT fk_promociones_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.canjes_promocion ADD CONSTRAINT fk_canjes_promocion_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE catalog.canjes_promocion ADD CONSTRAINT fk_canjes_promocion_promocion_id FOREIGN KEY (promocion_id) REFERENCES catalog.promociones(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE catalog.canjes_promocion ADD CONSTRAINT fk_canjes_promocion_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE analytics.ventas_diarias ADD CONSTRAINT fk_ventas_diarias_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE analytics.ventas_diarias ADD CONSTRAINT fk_ventas_diarias_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE cms.paginas_cms ADD CONSTRAINT fk_paginas_cms_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE cms.bloques_cms ADD CONSTRAINT fk_bloques_cms_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE cms.bloques_cms ADD CONSTRAINT fk_bloques_cms_pagina_id FOREIGN KEY (pagina_id) REFERENCES cms.paginas_cms(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE cms.versiones_bloque_cms ADD CONSTRAINT fk_versiones_bloque_cms_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE cms.versiones_bloque_cms ADD CONSTRAINT fk_versiones_bloque_cms_bloque_id FOREIGN KEY (bloque_id) REFERENCES cms.bloques_cms(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE cms.versiones_bloque_cms ADD CONSTRAINT fk_versiones_bloque_cms_creado_por FOREIGN KEY (creado_por) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE cms.programaciones_cms ADD CONSTRAINT fk_programaciones_cms_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE cms.programaciones_cms ADD CONSTRAINT fk_programaciones_cms_bloque_id FOREIGN KEY (bloque_id) REFERENCES cms.bloques_cms(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE cms.plantillas_formulario ADD CONSTRAINT fk_plantillas_formulario_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE cms.campos_formulario ADD CONSTRAINT fk_campos_formulario_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE cms.campos_formulario ADD CONSTRAINT fk_campos_formulario_plantilla_id FOREIGN KEY (plantilla_id) REFERENCES cms.plantillas_formulario(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE cms.envios_formulario ADD CONSTRAINT fk_envios_formulario_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE cms.envios_formulario ADD CONSTRAINT fk_envios_formulario_plantilla_id FOREIGN KEY (plantilla_id) REFERENCES cms.plantillas_formulario(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE cms.envios_formulario ADD CONSTRAINT fk_envios_formulario_asignado_a FOREIGN KEY (asignado_a) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE cms.valores_envio_formulario ADD CONSTRAINT fk_valores_envio_formulario_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE cms.valores_envio_formulario ADD CONSTRAINT fk_valores_envio_formulario_envio_id FOREIGN KEY (envio_id) REFERENCES cms.envios_formulario(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE cms.valores_envio_formulario ADD CONSTRAINT fk_valores_envio_formulario_campo_id FOREIGN KEY (campo_id) REFERENCES cms.campos_formulario(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.consentimientos ADD CONSTRAINT fk_consentimientos_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.consentimientos ADD CONSTRAINT fk_consentimientos_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.pedidos ADD CONSTRAINT fk_pedidos_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.pedidos ADD CONSTRAINT fk_pedidos_cliente_id FOREIGN KEY (cliente_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.pedidos ADD CONSTRAINT fk_pedidos_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.pedidos ADD CONSTRAINT fk_pedidos_servicio_id FOREIGN KEY (servicio_id) REFERENCES catalog.servicios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.pedidos ADD CONSTRAINT fk_pedidos_direccion_origen_id FOREIGN KEY (direccion_origen_id) REFERENCES orders.direcciones(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.pedidos ADD CONSTRAINT fk_pedidos_direccion_destino_id FOREIGN KEY (direccion_destino_id) REFERENCES orders.direcciones(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.paradas_pedido ADD CONSTRAINT fk_paradas_pedido_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.paradas_pedido ADD CONSTRAINT fk_paradas_pedido_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.paradas_pedido ADD CONSTRAINT fk_paradas_pedido_direccion_id FOREIGN KEY (direccion_id) REFERENCES orders.direcciones(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.direcciones ADD CONSTRAINT fk_direcciones_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.direcciones ADD CONSTRAINT fk_direcciones_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.carritos ADD CONSTRAINT fk_carritos_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.carritos ADD CONSTRAINT fk_carritos_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.carritos ADD CONSTRAINT fk_carritos_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.items_carrito ADD CONSTRAINT fk_items_carrito_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.items_carrito ADD CONSTRAINT fk_items_carrito_carrito_id FOREIGN KEY (carrito_id) REFERENCES orders.carritos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.items_carrito ADD CONSTRAINT fk_items_carrito_variante_id FOREIGN KEY (variante_id) REFERENCES catalog.variantes_producto(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.items_pedido ADD CONSTRAINT fk_items_pedido_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.items_pedido ADD CONSTRAINT fk_items_pedido_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.items_pedido ADD CONSTRAINT fk_items_pedido_variante_id FOREIGN KEY (variante_id) REFERENCES catalog.variantes_producto(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.historial_estado_pedido ADD CONSTRAINT fk_historial_estado_pedido_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.historial_estado_pedido ADD CONSTRAINT fk_historial_estado_pedido_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.historial_estado_pedido ADD CONSTRAINT fk_historial_estado_pedido_actor_id FOREIGN KEY (actor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.pagos ADD CONSTRAINT fk_pagos_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.pagos ADD CONSTRAINT fk_pagos_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.pedidos_entrega ADD CONSTRAINT fk_pedidos_entrega_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.pedidos_entrega ADD CONSTRAINT fk_pedidos_entrega_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.pedidos_entrega ADD CONSTRAINT fk_pedidos_entrega_pedido_logistico_id FOREIGN KEY (pedido_logistico_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.resenas ADD CONSTRAINT fk_resenas_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.resenas ADD CONSTRAINT fk_resenas_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.resenas ADD CONSTRAINT fk_resenas_autor_id FOREIGN KEY (autor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.resenas ADD CONSTRAINT fk_resenas_sujeto_id FOREIGN KEY (sujeto_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.asignaciones_pedido ADD CONSTRAINT fk_asignaciones_pedido_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.asignaciones_pedido ADD CONSTRAINT fk_asignaciones_pedido_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.asignaciones_pedido ADD CONSTRAINT fk_asignaciones_pedido_conductor_id FOREIGN KEY (conductor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE orders.pruebas_pedido ADD CONSTRAINT fk_pruebas_pedido_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE orders.pruebas_pedido ADD CONSTRAINT fk_pruebas_pedido_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.ubicaciones_conductor ADD CONSTRAINT fk_ubicaciones_conductor_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE fleet.ubicaciones_conductor ADD CONSTRAINT fk_ubicaciones_conductor_conductor_id FOREIGN KEY (conductor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.ubicaciones_conductor ADD CONSTRAINT fk_ubicaciones_conductor_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.turnos_conductor ADD CONSTRAINT fk_turnos_conductor_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE fleet.turnos_conductor ADD CONSTRAINT fk_turnos_conductor_conductor_id FOREIGN KEY (conductor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.ganancias_conductor ADD CONSTRAINT fk_ganancias_conductor_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE fleet.ganancias_conductor ADD CONSTRAINT fk_ganancias_conductor_conductor_id FOREIGN KEY (conductor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.ganancias_conductor ADD CONSTRAINT fk_ganancias_conductor_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.liquidaciones_conductor ADD CONSTRAINT fk_liquidaciones_conductor_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE fleet.liquidaciones_conductor ADD CONSTRAINT fk_liquidaciones_conductor_conductor_id FOREIGN KEY (conductor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.liquidaciones_conductor ADD CONSTRAINT fk_liquidaciones_conductor_verificado_por_id FOREIGN KEY (verificado_por_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.tasas_depreciacion_medio ADD CONSTRAINT fk_tasas_depreciacion_medio_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE fleet.tasas_depreciacion_medio ADD CONSTRAINT fk_tasas_depreciacion_medio_aprobado_por_id FOREIGN KEY (aprobado_por_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.penalizaciones_conductor ADD CONSTRAINT fk_penalizaciones_conductor_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE fleet.penalizaciones_conductor ADD CONSTRAINT fk_penalizaciones_conductor_conductor_id FOREIGN KEY (conductor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE fleet.penalizaciones_conductor ADD CONSTRAINT fk_penalizaciones_conductor_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.comisiones ADD CONSTRAINT fk_comisiones_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE billing.comisiones ADD CONSTRAINT fk_comisiones_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.comisiones ADD CONSTRAINT fk_comisiones_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.liquidaciones_negocio ADD CONSTRAINT fk_liquidaciones_negocio_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE billing.liquidaciones_negocio ADD CONSTRAINT fk_liquidaciones_negocio_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.liquidaciones_negocio ADD CONSTRAINT fk_liquidaciones_negocio_verificado_por_id FOREIGN KEY (verificado_por_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.tasas_cambio ADD CONSTRAINT fk_tasas_cambio_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE billing.tasas_cambio ADD CONSTRAINT fk_tasas_cambio_fijado_por_id FOREIGN KEY (fijado_por_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.subastas ADD CONSTRAINT fk_subastas_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE auction.subastas ADD CONSTRAINT fk_subastas_lote_id FOREIGN KEY (lote_id) REFERENCES auction.lotes_subasta(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.lotes_subasta ADD CONSTRAINT fk_lotes_subasta_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE auction.lotes_subasta ADD CONSTRAINT fk_lotes_subasta_vendedor_id FOREIGN KEY (vendedor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.pujas_subasta ADD CONSTRAINT fk_pujas_subasta_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE auction.pujas_subasta ADD CONSTRAINT fk_pujas_subasta_subasta_id FOREIGN KEY (subasta_id) REFERENCES auction.subastas(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.pujas_subasta ADD CONSTRAINT fk_pujas_subasta_postor_id FOREIGN KEY (postor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.cierres_subasta ADD CONSTRAINT fk_cierres_subasta_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE auction.cierres_subasta ADD CONSTRAINT fk_cierres_subasta_subasta_id FOREIGN KEY (subasta_id) REFERENCES auction.subastas(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.cierres_subasta ADD CONSTRAINT fk_cierres_subasta_ganador_id FOREIGN KEY (ganador_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.cierres_subasta ADD CONSTRAINT fk_cierres_subasta_puja_ganadora_id FOREIGN KEY (puja_ganadora_id) REFERENCES auction.pujas_subasta(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.republicaciones_subasta ADD CONSTRAINT fk_republicaciones_subasta_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE auction.republicaciones_subasta ADD CONSTRAINT fk_republicaciones_subasta_subasta_id FOREIGN KEY (subasta_id) REFERENCES auction.subastas(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.acciones_moderacion ADD CONSTRAINT fk_acciones_moderacion_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE auction.acciones_moderacion ADD CONSTRAINT fk_acciones_moderacion_subasta_id FOREIGN KEY (subasta_id) REFERENCES auction.subastas(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE auction.acciones_moderacion ADD CONSTRAINT fk_acciones_moderacion_moderador_id FOREIGN KEY (moderador_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE chat.mensajes_chat ADD CONSTRAINT fk_mensajes_chat_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE chat.mensajes_chat ADD CONSTRAINT fk_mensajes_chat_sesion_id FOREIGN KEY (sesion_id) REFERENCES chat.sesiones_chat(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE chat.intenciones_chat ADD CONSTRAINT fk_intenciones_chat_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE chat.intenciones_chat ADD CONSTRAINT fk_intenciones_chat_sesion_id FOREIGN KEY (sesion_id) REFERENCES chat.sesiones_chat(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE chat.transferencias_chat ADD CONSTRAINT fk_transferencias_chat_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE chat.transferencias_chat ADD CONSTRAINT fk_transferencias_chat_sesion_id FOREIGN KEY (sesion_id) REFERENCES chat.sesiones_chat(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE chat.transferencias_chat ADD CONSTRAINT fk_transferencias_chat_agente_id FOREIGN KEY (agente_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE chat.metricas_conversacion ADD CONSTRAINT fk_metricas_conversacion_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE chat.metricas_conversacion ADD CONSTRAINT fk_metricas_conversacion_sesion_id FOREIGN KEY (sesion_id) REFERENCES chat.sesiones_chat(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE chat.eventos_webhook_wa ADD CONSTRAINT fk_eventos_webhook_wa_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE chat.plantillas_wa ADD CONSTRAINT fk_plantillas_wa_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE chat.consentimientos_wa ADD CONSTRAINT fk_consentimientos_wa_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE chat.mensajes_salientes ADD CONSTRAINT fk_mensajes_salientes_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE dispatch.reglas_despacho ADD CONSTRAINT fk_reglas_despacho_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE dispatch.candidatos_despacho ADD CONSTRAINT fk_candidatos_despacho_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE dispatch.candidatos_despacho ADD CONSTRAINT fk_candidatos_despacho_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE dispatch.candidatos_despacho ADD CONSTRAINT fk_candidatos_despacho_conductor_id FOREIGN KEY (conductor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE dispatch.ofertas_despacho ADD CONSTRAINT fk_ofertas_despacho_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE dispatch.ofertas_despacho ADD CONSTRAINT fk_ofertas_despacho_pedido_id FOREIGN KEY (pedido_id) REFERENCES orders.pedidos(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE dispatch.ofertas_despacho ADD CONSTRAINT fk_ofertas_despacho_conductor_id FOREIGN KEY (conductor_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE notifications.notificaciones ADD CONSTRAINT fk_notificaciones_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE notifications.notificaciones ADD CONSTRAINT fk_notificaciones_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE notifications.preferencias_notificacion ADD CONSTRAINT fk_preferencias_notificacion_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE notifications.preferencias_notificacion ADD CONSTRAINT fk_preferencias_notificacion_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE notifications.tokens_push ADD CONSTRAINT fk_tokens_push_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE notifications.tokens_push ADD CONSTRAINT fk_tokens_push_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE notifications.entregas_notificacion ADD CONSTRAINT fk_entregas_notificacion_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE notifications.entregas_notificacion ADD CONSTRAINT fk_entregas_notificacion_notificacion_id FOREIGN KEY (notificacion_id) REFERENCES notifications.notificaciones(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.suscripciones_canal ADD CONSTRAINT fk_suscripciones_canal_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.suscripciones_canal ADD CONSTRAINT fk_suscripciones_canal_usuario_id FOREIGN KEY (usuario_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.caracteristicas_plan ADD CONSTRAINT fk_caracteristicas_plan_plan_id FOREIGN KEY (plan_id) REFERENCES billing.planes(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.suscripciones ADD CONSTRAINT fk_suscripciones_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE billing.suscripciones ADD CONSTRAINT fk_suscripciones_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.suscripciones ADD CONSTRAINT fk_suscripciones_plan_id FOREIGN KEY (plan_id) REFERENCES billing.planes(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.facturas ADD CONSTRAINT fk_facturas_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE billing.facturas ADD CONSTRAINT fk_facturas_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.lineas_factura ADD CONSTRAINT fk_lineas_factura_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE billing.lineas_factura ADD CONSTRAINT fk_lineas_factura_factura_id FOREIGN KEY (factura_id) REFERENCES billing.facturas(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.pagos ADD CONSTRAINT fk_pagos_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE billing.pagos ADD CONSTRAINT fk_pagos_factura_id FOREIGN KEY (factura_id) REFERENCES billing.facturas(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.metodos_pago ADD CONSTRAINT fk_metodos_pago_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE billing.metodos_pago ADD CONSTRAINT fk_metodos_pago_negocio_id FOREIGN KEY (negocio_id) REFERENCES business.negocios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE billing.tasas_impuesto ADD CONSTRAINT fk_tasas_impuesto_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE ops.incidentes ADD CONSTRAINT fk_incidentes_runbook_id FOREIGN KEY (runbook_id) REFERENCES ops.runbooks(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE ops.metricas_piloto ADD CONSTRAINT fk_metricas_piloto_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE ops.sesiones_capacitacion ADD CONSTRAINT fk_sesiones_capacitacion_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE ops.lista_verificacion_lanzamiento ADD CONSTRAINT fk_lista_verificacion_lanzamiento_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.registros_consentimiento ADD CONSTRAINT fk_registros_consentimiento_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.registros_consentimiento ADD CONSTRAINT fk_registros_consentimiento_sujeto_id FOREIGN KEY (sujeto_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
        try {
            DB::statement('ALTER TABLE core.solicitudes_titular_datos ADD CONSTRAINT fk_solicitudes_titular_datos_tenant FOREIGN KEY (tenant_id) REFERENCES core.inquilinos(uuid)');
        } catch (Throwable $e) { /* ya existe o incompatible */
        }
        try {
            DB::statement('ALTER TABLE core.solicitudes_titular_datos ADD CONSTRAINT fk_solicitudes_titular_datos_sujeto_id FOREIGN KEY (sujeto_id) REFERENCES core.usuarios(id)');
        } catch (Throwable $e) { /* FK omitida: " . $e->getMessage() . " */
        }
    }

    public function down(): void
    {
        // Las FKs se eliminan con DROP TABLE CASCADE.
    }
};
