<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_inquilino') THEN CREATE TYPE estado_inquilino AS ENUM ('activo','suspendido','cerrado'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_usuario') THEN CREATE TYPE estado_usuario AS ENUM ('pendiente','activo','suspendido','bloqueado','eliminado'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_negocio') THEN CREATE TYPE estado_negocio AS ENUM ('borrador','enviado','en_revision','aprobado','rechazado','suspendido'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_pedido') THEN CREATE TYPE estado_pedido AS ENUM ('borrador','cotizado','pendiente','asignado','aceptado','recogido','en_transito','entregado','cancelado','fallido','reembolsado'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'tipo_servicio') THEN CREATE TYPE tipo_servicio AS ENUM ('mandado','entrega','encomienda','viaje_expreso','transporte','acarreo','mudanza'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'tipo_vehiculo') THEN CREATE TYPE tipo_vehiculo AS ENUM ('moto','auto','camioneta','camion','furgon'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_pago') THEN CREATE TYPE estado_pago AS ENUM ('pendiente','autorizado','capturado','fallido','reembolsado','contracargo'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_factura') THEN CREATE TYPE estado_factura AS ENUM ('borrador','emitida','pagada','anulada','vencida'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_subasta') THEN CREATE TYPE estado_subasta AS ENUM ('borrador','programada','activo','cerrado','liquidada','cancelado','rechazado'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_puja') THEN CREATE TYPE estado_puja AS ENUM ('activo','ganadora','superada','retirada','rechazado'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_oferta_despacho') THEN CREATE TYPE estado_oferta_despacho AS ENUM ('ofrecida','aceptado','rechazado','expirada','cancelado'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_notificacion') THEN CREATE TYPE estado_notificacion AS ENUM ('en_cola','enviada','entregado','fallido','leida'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_suscripcion') THEN CREATE TYPE estado_suscripcion AS ENUM ('en_prueba','activo','vencida_suscripcion','cancelado','suspendido'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_contenido') THEN CREATE TYPE estado_contenido AS ENUM ('borrador','programada','publicado','archivado'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_documento') THEN CREATE TYPE estado_documento AS ENUM ('pendiente','aprobado','rechazado','expirada'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_turno') THEN CREATE TYPE estado_turno AS ENUM ('abierto','cerrado','cerrado_auto'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_liquidacion_caja') THEN CREATE TYPE estado_liquidacion_caja AS ENUM ('pendiente','verificado','con_diferencia','bloqueado'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'severidad_incidente') THEN CREATE TYPE severidad_incidente AS ENUM ('sev1','sev2','sev3','sev4'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'clasificacion_dato') THEN CREATE TYPE clasificacion_dato AS ENUM ('publico','interno','confidencial','sensible','restringido'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'tipo_solicitud') THEN CREATE TYPE tipo_solicitud AS ENUM ('acceso','rectificacion','supresion','oposicion','portabilidad'); END IF; END $$;");
        DB::statement("DO $$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'estado_solicitud') THEN CREATE TYPE estado_solicitud AS ENUM ('recibida','en_proceso','resuelta','rechazado'); END IF; END $$;");
    }

    public function down(): void
    {
        DB::statement('DROP TYPE IF EXISTS estado_solicitud CASCADE');
        DB::statement('DROP TYPE IF EXISTS tipo_solicitud CASCADE');
        DB::statement('DROP TYPE IF EXISTS clasificacion_dato CASCADE');
        DB::statement('DROP TYPE IF EXISTS severidad_incidente CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_liquidacion_caja CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_turno CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_documento CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_contenido CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_suscripcion CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_notificacion CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_oferta_despacho CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_puja CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_subasta CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_factura CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_pago CASCADE');
        DB::statement('DROP TYPE IF EXISTS tipo_vehiculo CASCADE');
        DB::statement('DROP TYPE IF EXISTS tipo_servicio CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_pedido CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_negocio CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_usuario CASCADE');
        DB::statement('DROP TYPE IF EXISTS estado_inquilino CASCADE');
    }
};
