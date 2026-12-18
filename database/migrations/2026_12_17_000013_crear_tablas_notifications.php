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
        DB::statement('DROP TABLE IF EXISTS notifications.notificaciones CASCADE');
        Schema::create('notifications.notificaciones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id');
            $table->text('tipo');
            $table->text('canal');
            $table->string('estado')->default('en_cola');
            $table->jsonb('carga_util')->default('{}');
            $table->timestampTz('leido_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE notifications.notificaciones ALTER COLUMN estado DROP DEFAULT');
        DB::statement('ALTER TABLE notifications.notificaciones ALTER COLUMN estado TYPE estado_notificacion USING estado::estado_notificacion');
        DB::statement("ALTER TABLE notifications.notificaciones ALTER COLUMN estado SET DEFAULT 'en_cola'::estado_notificacion");
        DB::statement('ALTER TABLE notifications.notificaciones ALTER COLUMN estado SET NOT NULL');
        DB::statement('ALTER TABLE notifications.notificaciones ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_notificaciones_tenant_id ON notifications.notificaciones (tenant_id)');
        DB::statement('CREATE TRIGGER trg_notificaciones_updated_at BEFORE UPDATE ON notifications.notificaciones FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS notifications.entregas_notificacion CASCADE');
        Schema::create('notifications.entregas_notificacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('notificacion_id');
            $table->text('proveedor');
            $table->text('codigo_respuesta')->nullable();
            $table->integer('latencia_ms')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE notifications.entregas_notificacion ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_entregas_notificacion_tenant_id ON notifications.entregas_notificacion (tenant_id)');
        DB::statement('CREATE TRIGGER trg_entregas_notificacion_updated_at BEFORE UPDATE ON notifications.entregas_notificacion FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS notifications.preferencias_notificacion CASCADE');
        Schema::create('notifications.preferencias_notificacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id');
            $table->text('tipo');
            $table->text('canal');
            $table->boolean('habilitado')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE notifications.preferencias_notificacion ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_preferencias_notificacion_tenant_id ON notifications.preferencias_notificacion (tenant_id)');
        DB::statement('CREATE TRIGGER trg_preferencias_notificacion_updated_at BEFORE UPDATE ON notifications.preferencias_notificacion FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS notifications.tokens_push CASCADE');
        Schema::create('notifications.tokens_push', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('usuario_id');
            $table->text('token')->unique();
            $table->text('plataforma');
            $table->timestampTz('invalidado_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE notifications.tokens_push ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_tokens_push_tenant_id ON notifications.tokens_push (tenant_id)');
        DB::statement('CREATE TRIGGER trg_tokens_push_updated_at BEFORE UPDATE ON notifications.tokens_push FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS notifications.tokens_push CASCADE');
        DB::statement('DROP TABLE IF EXISTS notifications.preferencias_notificacion CASCADE');
        DB::statement('DROP TABLE IF EXISTS notifications.entregas_notificacion CASCADE');
        DB::statement('DROP TABLE IF EXISTS notifications.notificaciones CASCADE');
    }
};
