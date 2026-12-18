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
        DB::statement('DROP TABLE IF EXISTS chat.consentimientos_wa CASCADE');
        Schema::create('chat.consentimientos_wa', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('wa_id')->index();
            $table->boolean('acepta_mensajes')->default(false);
            $table->text('origen')->nullable();
            $table->timestampTz('registrado_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE chat.consentimientos_wa ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_consentimientos_wa_tenant_id ON chat.consentimientos_wa (tenant_id)');
        DB::statement('CREATE TRIGGER trg_consentimientos_wa_updated_at BEFORE UPDATE ON chat.consentimientos_wa FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS chat.eventos_webhook_wa CASCADE');
        Schema::create('chat.eventos_webhook_wa', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('wa_message_id')->unique();
            $table->text('tipo_evento');
            $table->jsonb('carga_util');
            $table->timestampTz('procesado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE chat.eventos_webhook_wa ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_eventos_webhook_wa_tenant_id ON chat.eventos_webhook_wa (tenant_id)');
        DB::statement('CREATE TRIGGER trg_eventos_webhook_wa_updated_at BEFORE UPDATE ON chat.eventos_webhook_wa FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS chat.mensajes_salientes CASCADE');
        Schema::create('chat.mensajes_salientes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('wa_id');
            $table->text('nombre_plantilla')->nullable();
            $table->jsonb('carga_util');
            $table->string('estado')->default('en_cola');
            $table->smallInteger('intentos')->default(0);
            $table->text('error')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE chat.mensajes_salientes ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE chat.mensajes_salientes ALTER COLUMN estado TYPE estado_notificacion USING estado::estado_notificacion');
        DB::statement("ALTER TABLE chat.mensajes_salientes ALTER COLUMN estado SET DEFAULT 'en_cola'::estado_notificacion");
        DB::statement('ALTER TABLE chat.mensajes_salientes ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE chat.mensajes_salientes ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_mensajes_salientes_tenant_id ON chat.mensajes_salientes (tenant_id)');
        DB::statement('CREATE TRIGGER trg_mensajes_salientes_updated_at BEFORE UPDATE ON chat.mensajes_salientes FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS chat.plantillas_wa CASCADE');
        Schema::create('chat.plantillas_wa', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('nombre');
            $table->text('idioma')->default('es');
            $table->text('estado')->default('pendiente');
            $table->integer('version')->default(1);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE chat.plantillas_wa ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_plantillas_wa_tenant_id ON chat.plantillas_wa (tenant_id)');
        DB::statement('CREATE TRIGGER trg_plantillas_wa_updated_at BEFORE UPDATE ON chat.plantillas_wa FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS chat.sesiones_chat CASCADE');
        Schema::create('chat.sesiones_chat', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->text('canal');
            $table->bigInteger('usuario_id')->nullable();
            $table->text('id_externo')->nullable();
            $table->text('estado')->default('abierto');
            $table->bigInteger('asignado_a')->nullable();
            $table->timestampTz('cerrado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE chat.sesiones_chat ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_sesiones_chat_tenant_id ON chat.sesiones_chat (tenant_id)');
        DB::statement('CREATE TRIGGER trg_sesiones_chat_updated_at BEFORE UPDATE ON chat.sesiones_chat FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS chat.intenciones_chat CASCADE');
        Schema::create('chat.intenciones_chat', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('sesion_id');
            $table->text('intencion');
            $table->decimal('confianza', 4, 3);
            $table->boolean('resuelto')->default(false);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE chat.intenciones_chat ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_intenciones_chat_tenant_id ON chat.intenciones_chat (tenant_id)');
        DB::statement('CREATE TRIGGER trg_intenciones_chat_updated_at BEFORE UPDATE ON chat.intenciones_chat FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS chat.mensajes_chat CASCADE');
        Schema::create('chat.mensajes_chat', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('sesion_id');
            $table->text('rol');
            $table->text('contenido');
            $table->integer('tokens_entrada')->nullable();
            $table->integer('tokens_salida')->nullable();
            $table->text('herramienta_usada')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE chat.mensajes_chat ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_mensajes_chat_tenant_id ON chat.mensajes_chat (tenant_id)');
        DB::statement('CREATE TRIGGER trg_mensajes_chat_updated_at BEFORE UPDATE ON chat.mensajes_chat FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS chat.metricas_conversacion CASCADE');
        Schema::create('chat.metricas_conversacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('sesion_id');
            $table->text('etapa');
            $table->text('servicio_seleccionado')->nullable();
            $table->boolean('solicitud_creada')->default(false);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE chat.metricas_conversacion ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_metricas_conversacion_tenant_id ON chat.metricas_conversacion (tenant_id)');
        DB::statement('CREATE TRIGGER trg_metricas_conversacion_updated_at BEFORE UPDATE ON chat.metricas_conversacion FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS chat.transferencias_chat CASCADE');
        Schema::create('chat.transferencias_chat', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('sesion_id');
            $table->text('motivo');
            $table->bigInteger('agente_id')->nullable();
            $table->timestampTz('solicitado_at')->useCurrent();
            $table->timestampTz('tomado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE chat.transferencias_chat ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_transferencias_chat_tenant_id ON chat.transferencias_chat (tenant_id)');
        DB::statement('CREATE TRIGGER trg_transferencias_chat_updated_at BEFORE UPDATE ON chat.transferencias_chat FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS chat.transferencias_chat CASCADE');
        DB::statement('DROP TABLE IF EXISTS chat.metricas_conversacion CASCADE');
        DB::statement('DROP TABLE IF EXISTS chat.mensajes_chat CASCADE');
        DB::statement('DROP TABLE IF EXISTS chat.intenciones_chat CASCADE');
        DB::statement('DROP TABLE IF EXISTS chat.sesiones_chat CASCADE');
        DB::statement('DROP TABLE IF EXISTS chat.plantillas_wa CASCADE');
        DB::statement('DROP TABLE IF EXISTS chat.mensajes_salientes CASCADE');
        DB::statement('DROP TABLE IF EXISTS chat.eventos_webhook_wa CASCADE');
        DB::statement('DROP TABLE IF EXISTS chat.consentimientos_wa CASCADE');
    }
};
