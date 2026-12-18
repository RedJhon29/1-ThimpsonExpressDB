<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        DB::statement('DROP TABLE IF EXISTS core.clasificaciones_datos CASCADE');
        Schema::create('core.clasificaciones_datos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('tabla');
            $table->text('columna');
            $table->string('nivel');
            $table->text('justificacion');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.clasificaciones_datos ALTER COLUMN nivel TYPE clasificacion_dato USING nivel::clasificacion_dato');
        DB::statement('ALTER TABLE core.clasificaciones_datos ALTER COLUMN nivel SET NOT NULL');
        DB::statement('ALTER TABLE core.clasificaciones_datos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_clasificaciones_datos_updated_at BEFORE UPDATE ON core.clasificaciones_datos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.politicas_retencion CASCADE');
        Schema::create('core.politicas_retencion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('tipo_dato')->unique();
            $table->integer('dias_retencion');
            $table->text('accion');
            $table->text('justificacion');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.politicas_retencion ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_politicas_retencion_updated_at BEFORE UPDATE ON core.politicas_retencion FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.registro_incidentes CASCADE');
        Schema::create('core.registro_incidentes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->string('severidad');
            $table->text('categoria');
            $table->text('descripcion');
            $table->text('causa_raiz')->nullable();
            $table->text('lecciones')->nullable();
            $table->timestampTz('detectado_at');
            $table->timestampTz('resuelto_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.registro_incidentes ALTER COLUMN severidad TYPE severidad_incidente USING severidad::severidad_incidente');
        DB::statement('ALTER TABLE core.registro_incidentes ALTER COLUMN severidad SET NOT NULL');
        DB::statement('ALTER TABLE core.registro_incidentes ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_registro_incidentes_updated_at BEFORE UPDATE ON core.registro_incidentes FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.trabajos_fallidos CASCADE');
        Schema::create('core.trabajos_fallidos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('conexion');
            $table->text('cola');
            $table->jsonb('carga_util');
            $table->text('excepcion');
            $table->timestampTz('fallido_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.trabajos_fallidos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_trabajos_fallidos_updated_at BEFORE UPDATE ON core.trabajos_fallidos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.inquilinos CASCADE');
        Schema::create('core.inquilinos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('slug')->unique();
            $table->text('nombre');
            $table->string('estado')->default('activo');
            $table->bigInteger('plan_id')->nullable();
            $table->text('zona_horaria')->default('America/Managua');
            $table->text('idioma_local')->default('es-NI');
            $table->jsonb('configuracion')->default('{}');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.inquilinos ALTER COLUMN slug TYPE citext');
        DB::statement('ALTER TABLE core.inquilinos ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE core.inquilinos ALTER COLUMN estado TYPE estado_inquilino USING estado::estado_inquilino');
        DB::statement("ALTER TABLE core.inquilinos ALTER COLUMN estado SET DEFAULT 'activo'::estado_inquilino");
        DB::statement('ALTER TABLE core.inquilinos ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE core.inquilinos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_inquilinos_updated_at BEFORE UPDATE ON core.inquilinos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.claves_idempotencia CASCADE');
        Schema::create('core.claves_idempotencia', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('clave');
            $table->text('hash_solicitud');
            $table->smallInteger('codigo_respuesta')->nullable();
            $table->jsonb('cuerpo_respuesta')->nullable();
            $table->timestampTz('expira_at')->index();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.claves_idempotencia ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_claves_idempotencia_tenant_id ON core.claves_idempotencia (tenant_id)');
        DB::statement('CREATE TRIGGER trg_claves_idempotencia_updated_at BEFORE UPDATE ON core.claves_idempotencia FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.codigos_otp CASCADE');
        Schema::create('core.codigos_otp', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('identificador')->index();
            $table->text('hash_codigo');
            $table->text('proposito');
            $table->smallInteger('intentos')->default(0);
            $table->timestampTz('expira_at');
            $table->timestampTz('consumido_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.codigos_otp ALTER COLUMN identificador TYPE citext');
        DB::statement('ALTER TABLE core.codigos_otp ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_codigos_otp_tenant_id ON core.codigos_otp (tenant_id)');
        DB::statement('CREATE TRIGGER trg_codigos_otp_updated_at BEFORE UPDATE ON core.codigos_otp FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.endpoints_webhook CASCADE');
        Schema::create('core.endpoints_webhook', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('url');
            $table->text('hash_secreto');
            $table->jsonb('eventos');
            $table->string('estado')->default('pendiente');
            $table->smallInteger('conteo_fallos')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.endpoints_webhook ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE core.endpoints_webhook ALTER COLUMN estado TYPE estado_documento USING estado::estado_documento');
        DB::statement("ALTER TABLE core.endpoints_webhook ALTER COLUMN estado SET DEFAULT 'pendiente'::estado_documento");
        DB::statement('ALTER TABLE core.endpoints_webhook ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE core.endpoints_webhook ALTER COLUMN eventos DROP DEFAULT');
        DB::statement('ALTER TABLE core.endpoints_webhook ALTER COLUMN eventos TYPE text[] USING ARRAY[]::text[]');
        DB::statement('ALTER TABLE core.endpoints_webhook ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_endpoints_webhook_tenant_id ON core.endpoints_webhook (tenant_id)');
        DB::statement('CREATE TRIGGER trg_endpoints_webhook_updated_at BEFORE UPDATE ON core.endpoints_webhook FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.entregas_webhook CASCADE');
        Schema::create('core.entregas_webhook', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('endpoint_id');
            $table->text('tipo_evento');
            $table->jsonb('carga_util');
            $table->smallInteger('intento')->default(1);
            $table->smallInteger('codigo_respuesta')->nullable();
            $table->integer('latencia_ms')->nullable();
            $table->text('cuerpo_respuesta')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.entregas_webhook ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_entregas_webhook_tenant_id ON core.entregas_webhook (tenant_id)');
        DB::statement('CREATE TRIGGER trg_entregas_webhook_updated_at BEFORE UPDATE ON core.entregas_webhook FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.eventos_salida CASCADE');
        Schema::create('core.eventos_salida', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('agregado_tipo');
            $table->text('agregado_id');
            $table->text('tipo_evento')->index();
            $table->jsonb('carga_util');
            $table->timestampTz('disponible_at')->useCurrent();
            $table->timestampTz('publicado_at')->nullable()->index();
            $table->smallInteger('intentos')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.eventos_salida ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_eventos_salida_tenant_id ON core.eventos_salida (tenant_id)');
        DB::statement('CREATE TRIGGER trg_eventos_salida_updated_at BEFORE UPDATE ON core.eventos_salida FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.intentos_inicio_sesion CASCADE');
        Schema::create('core.intentos_inicio_sesion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('identificador')->index();
            $table->ipAddress('ip');
            $table->boolean('exitoso')->default(false);
            $table->text('agente_usuario')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.intentos_inicio_sesion ALTER COLUMN identificador TYPE citext');
        DB::statement('ALTER TABLE core.intentos_inicio_sesion ALTER COLUMN ip TYPE inet USING ip::inet');
        DB::statement('ALTER TABLE core.intentos_inicio_sesion ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_intentos_inicio_sesion_tenant_id ON core.intentos_inicio_sesion (tenant_id)');
        DB::statement('CREATE TRIGGER trg_intentos_inicio_sesion_updated_at BEFORE UPDATE ON core.intentos_inicio_sesion FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.permisos CASCADE');
        Schema::create('core.permisos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('nombre');
            $table->text('guard_name')->default('web');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.permisos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_permisos_tenant_id ON core.permisos (tenant_id)');
        DB::statement('CREATE TRIGGER trg_permisos_updated_at BEFORE UPDATE ON core.permisos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.roles CASCADE');
        Schema::create('core.roles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('nombre');
            $table->text('guard_name')->default('web');
            $table->smallInteger('nivel')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.roles ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_roles_tenant_id ON core.roles (tenant_id)');
        DB::statement('CREATE TRIGGER trg_roles_updated_at BEFORE UPDATE ON core.roles FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.tokens_acceso_personal CASCADE');
        Schema::create('core.tokens_acceso_personal', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('tokenable_type');
            $table->bigInteger('tokenable_id');
            $table->text('nombre');
            $table->text('hash_token')->unique();
            $table->jsonb('habilidades')->default('{}');
            $table->timestampTz('usado_por_ultima_vez_at')->nullable();
            $table->timestampTz('expira_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.tokens_acceso_personal ALTER COLUMN habilidades DROP DEFAULT');
        DB::statement('ALTER TABLE core.tokens_acceso_personal ALTER COLUMN habilidades TYPE text[] USING ARRAY[]::text[]');
        DB::statement("ALTER TABLE core.tokens_acceso_personal ALTER COLUMN habilidades SET DEFAULT '{}'::text[]");
        DB::statement('ALTER TABLE core.tokens_acceso_personal ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_tokens_acceso_personal_tenant_id ON core.tokens_acceso_personal (tenant_id)');
        DB::statement('CREATE TRIGGER trg_tokens_acceso_personal_updated_at BEFORE UPDATE ON core.tokens_acceso_personal FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.usuarios CASCADE');
        Schema::create('core.usuarios', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('correo')->nullable()->unique();
            $table->text('telefono')->nullable()->index();
            $table->text('hash_contrasena')->nullable();
            $table->string('estado')->default('pendiente');
            $table->text('idioma_local')->default('es-NI');
            $table->text('zona_horaria')->default('America/Managua');
            $table->timestampTz('correo_verificado_at')->nullable();
            $table->timestampTz('telefono_verificado_at')->nullable();
            $table->timestampTz('ultimo_acceso_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
            $table->timestampTz('deleted_at')->nullable();
        });
        DB::statement('ALTER TABLE core.usuarios ALTER COLUMN correo TYPE citext');
        DB::statement('ALTER TABLE core.usuarios ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE core.usuarios ALTER COLUMN estado TYPE estado_usuario USING estado::estado_usuario');
        DB::statement("ALTER TABLE core.usuarios ALTER COLUMN estado SET DEFAULT 'pendiente'::estado_usuario");
        DB::statement('ALTER TABLE core.usuarios ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE core.usuarios ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_usuarios_tenant_id ON core.usuarios (tenant_id)');
        DB::statement('CREATE TRIGGER trg_usuarios_updated_at BEFORE UPDATE ON core.usuarios FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.consentimientos CASCADE');
        Schema::create('core.consentimientos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id');
            $table->text('version_politica');
            $table->timestampTz('aceptado_at');
            $table->ipAddress('ip')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.consentimientos ALTER COLUMN ip TYPE inet USING ip::inet');
        DB::statement('ALTER TABLE core.consentimientos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_consentimientos_tenant_id ON core.consentimientos (tenant_id)');
        DB::statement('CREATE TRIGGER trg_consentimientos_updated_at BEFORE UPDATE ON core.consentimientos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.dispositivos CASCADE');
        Schema::create('core.dispositivos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id');
            $table->text('plataforma');
            $table->text('token_push')->unique();
            $table->text('version_app')->nullable();
            $table->timestampTz('visto_por_ultima_vez_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.dispositivos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_dispositivos_tenant_id ON core.dispositivos (tenant_id)');
        DB::statement('CREATE TRIGGER trg_dispositivos_updated_at BEFORE UPDATE ON core.dispositivos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.identidades_bloqueadas CASCADE');
        Schema::create('core.identidades_bloqueadas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('identificador')->index();
            $table->text('motivo');
            $table->bigInteger('bloqueado_por')->nullable();
            $table->timestampTz('expira_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.identidades_bloqueadas ALTER COLUMN identificador TYPE citext');
        DB::statement('ALTER TABLE core.identidades_bloqueadas ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_identidades_bloqueadas_tenant_id ON core.identidades_bloqueadas (tenant_id)');
        DB::statement('CREATE TRIGGER trg_identidades_bloqueadas_updated_at BEFORE UPDATE ON core.identidades_bloqueadas FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.preferencias_usuario CASCADE');
        Schema::create('core.preferencias_usuario', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id');
            $table->text('tema_visual')->default('dark');
            $table->jsonb('columnas')->default('{}');
            $table->jsonb('filtros')->default('{}');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.preferencias_usuario ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_preferencias_usuario_tenant_id ON core.preferencias_usuario (tenant_id)');
        DB::statement('CREATE TRIGGER trg_preferencias_usuario_updated_at BEFORE UPDATE ON core.preferencias_usuario FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.registros_acceso CASCADE');
        Schema::create('core.registros_acceso', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id')->nullable();
            $table->text('accion');
            $table->ipAddress('ip')->nullable();
            $table->text('agente_usuario')->nullable();
            $table->text('resultado');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.registros_acceso ALTER COLUMN ip TYPE inet USING ip::inet');
        DB::statement('ALTER TABLE core.registros_acceso ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_registros_acceso_tenant_id ON core.registros_acceso (tenant_id)');
        DB::statement('CREATE TRIGGER trg_registros_acceso_updated_at BEFORE UPDATE ON core.registros_acceso FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.registros_auditoria CASCADE');
        Schema::create('core.registros_auditoria', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->uuid('actor_id')->nullable();
            $table->text('entidad_tipo');
            $table->text('entidad_id');
            $table->text('accion');
            $table->jsonb('json_antes')->nullable();
            $table->jsonb('json_despues')->nullable();
            $table->text('id_solicitud')->index();
            $table->ipAddress('ip')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.registros_auditoria ALTER COLUMN ip TYPE inet USING ip::inet');
        DB::statement('ALTER TABLE core.registros_auditoria ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_registros_auditoria_tenant_id ON core.registros_auditoria (tenant_id)');
        DB::statement('CREATE TRIGGER trg_registros_auditoria_updated_at BEFORE UPDATE ON core.registros_auditoria FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.registros_consentimiento CASCADE');
        Schema::create('core.registros_consentimiento', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('sujeto_id');
            $table->text('proposito');
            $table->text('version_politica');
            $table->boolean('otorgado');
            $table->timestampTz('registrado_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.registros_consentimiento ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_registros_consentimiento_tenant_id ON core.registros_consentimiento (tenant_id)');
        DB::statement('CREATE TRIGGER trg_registros_consentimiento_updated_at BEFORE UPDATE ON core.registros_consentimiento FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.solicitudes_titular_datos CASCADE');
        Schema::create('core.solicitudes_titular_datos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('sujeto_id');
            $table->string('tipo');
            $table->string('estado')->default('recibida');
            $table->timestampTz('solicitado_at')->useCurrent();
            $table->timestampTz('vence_at')->nullable();
            $table->text('resolucion')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.solicitudes_titular_datos ALTER COLUMN tipo TYPE tipo_solicitud USING tipo::tipo_solicitud');
        DB::statement('ALTER TABLE core.solicitudes_titular_datos ALTER COLUMN tipo SET NOT NULL');
        DB::statement('ALTER TABLE core.solicitudes_titular_datos ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE core.solicitudes_titular_datos ALTER COLUMN estado TYPE estado_solicitud USING estado::estado_solicitud');
        DB::statement("ALTER TABLE core.solicitudes_titular_datos ALTER COLUMN estado SET DEFAULT 'recibida'::estado_solicitud");
        DB::statement('ALTER TABLE core.solicitudes_titular_datos ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE core.solicitudes_titular_datos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_solicitudes_titular_datos_tenant_id ON core.solicitudes_titular_datos (tenant_id)');
        DB::statement('CREATE TRIGGER trg_solicitudes_titular_datos_updated_at BEFORE UPDATE ON core.solicitudes_titular_datos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.suscripciones_canal CASCADE');
        Schema::create('core.suscripciones_canal', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('canal');
            $table->bigInteger('usuario_id');
            $table->text('socket_id')->nullable();
            $table->timestampTz('revocado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.suscripciones_canal ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_suscripciones_canal_tenant_id ON core.suscripciones_canal (tenant_id)');
        DB::statement('CREATE TRIGGER trg_suscripciones_canal_updated_at BEFORE UPDATE ON core.suscripciones_canal FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS core.vistas_guardadas CASCADE');
        Schema::create('core.vistas_guardadas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id');
            $table->text('recurso');
            $table->text('nombre');
            $table->jsonb('filtros');
            $table->boolean('compartido')->default(false);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE core.vistas_guardadas ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_vistas_guardadas_tenant_id ON core.vistas_guardadas (tenant_id)');
        DB::statement('CREATE TRIGGER trg_vistas_guardadas_updated_at BEFORE UPDATE ON core.vistas_guardadas FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS core.vistas_guardadas CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.suscripciones_canal CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.solicitudes_titular_datos CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.registros_consentimiento CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.registros_auditoria CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.registros_acceso CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.preferencias_usuario CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.identidades_bloqueadas CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.dispositivos CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.consentimientos CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.usuarios CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.tokens_acceso_personal CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.roles CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.permisos CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.intentos_inicio_sesion CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.eventos_salida CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.entregas_webhook CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.endpoints_webhook CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.codigos_otp CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.claves_idempotencia CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.inquilinos CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.trabajos_fallidos CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.registro_incidentes CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.politicas_retencion CASCADE');
        DB::statement('DROP TABLE IF EXISTS core.clasificaciones_datos CASCADE');
    }
};
