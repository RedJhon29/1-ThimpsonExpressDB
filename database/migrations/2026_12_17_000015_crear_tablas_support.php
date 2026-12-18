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
        DB::statement('DROP TABLE IF EXISTS support.tiquetes CASCADE');
        Schema::create('support.tiquetes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('pedido_id')->nullable();
            $table->bigInteger('abierto_por')->nullable();
            $table->bigInteger('asignado_a')->nullable();
            $table->smallInteger('prioridad')->default(3);
            $table->text('estado')->default('abierto');
            $table->timestampTz('vence_sla_at')->nullable();
            $table->text('descripcion');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE support.tiquetes ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_tiquetes_tenant_id ON support.tiquetes (tenant_id)');
        DB::statement('CREATE TRIGGER trg_tiquetes_updated_at BEFORE UPDATE ON support.tiquetes FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS support.tiquetes CASCADE');
    }
};
