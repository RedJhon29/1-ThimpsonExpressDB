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
        DB::statement('DROP TABLE IF EXISTS catalog.categorias CASCADE');
        Schema::create('catalog.categorias', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('padre_id')->nullable();
            $table->text('nombre');
            $table->text('slug')->unique();
            $table->smallInteger('orden')->default(0);
            $table->text('estado')->default('activo');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE catalog.categorias ALTER COLUMN slug TYPE citext');
        DB::statement('ALTER TABLE catalog.categorias ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_categorias_tenant_id ON catalog.categorias (tenant_id)');
        DB::statement('CREATE TRIGGER trg_categorias_updated_at BEFORE UPDATE ON catalog.categorias FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS catalog.productos CASCADE');
        Schema::create('catalog.productos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->bigInteger('categoria_id')->nullable();
            $table->text('nombre');
            $table->text('slug');
            $table->text('sku')->nullable();
            $table->text('descripcion')->nullable();
            $table->bigInteger('precio_centavos');
            $table->char('moneda', 3)->default('NIO');
            $table->integer('stock')->default(0);
            $table->text('estado')->default('activo');
            $table->jsonb('imagenes')->default('[]');
            // tsvector column vector_busqueda added via raw SQL below
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE catalog.productos ADD COLUMN vector_busqueda tsvector NULL');
        DB::statement('ALTER TABLE catalog.productos ALTER COLUMN slug TYPE citext');
        DB::statement('ALTER TABLE catalog.productos ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_productos_tenant_id ON catalog.productos (tenant_id)');
        DB::statement('CREATE TRIGGER trg_productos_updated_at BEFORE UPDATE ON catalog.productos FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS catalog.promociones CASCADE');
        Schema::create('catalog.promociones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('negocio_id');
            $table->text('codigo')->nullable();
            $table->text('clase');
            $table->bigInteger('valor_centavos')->nullable();
            $table->smallInteger('porcentaje')->nullable();
            $table->timestampTz('inicia_at');
            $table->timestampTz('termina_at');
            $table->integer('canjes_maximos')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE catalog.promociones ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_promociones_tenant_id ON catalog.promociones (tenant_id)');
        DB::statement('CREATE TRIGGER trg_promociones_updated_at BEFORE UPDATE ON catalog.promociones FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS catalog.servicios CASCADE');
        Schema::create('catalog.servicios', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->text('codigo')->unique();
            $table->text('nombre');
            $table->string('tipo_servicio');
            $table->text('descripcion')->nullable();
            $table->bigInteger('precio_base_centavos')->default(0);
            $table->bigInteger('precio_parada_centavos')->default(0);
            $table->char('moneda', 3)->default('NIO');
            $table->boolean('activo')->default(true);
            $table->smallInteger('orden')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE catalog.servicios ALTER COLUMN tipo_servicio TYPE tipo_servicio USING tipo_servicio::tipo_servicio');
        DB::statement('ALTER TABLE catalog.servicios ALTER COLUMN tipo_servicio SET NOT NULL');
        DB::statement('ALTER TABLE catalog.servicios ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE TRIGGER trg_servicios_updated_at BEFORE UPDATE ON catalog.servicios FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS catalog.variantes_producto CASCADE');
        Schema::create('catalog.variantes_producto', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('producto_id');
            $table->text('sku');
            $table->text('nombre');
            $table->bigInteger('precio_centavos');
            $table->jsonb('atributos')->default('{}');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE catalog.variantes_producto ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_variantes_producto_tenant_id ON catalog.variantes_producto (tenant_id)');
        DB::statement('CREATE TRIGGER trg_variantes_producto_updated_at BEFORE UPDATE ON catalog.variantes_producto FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS catalog.movimientos_inventario CASCADE');
        Schema::create('catalog.movimientos_inventario', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('variante_id');
            $table->text('tipo');
            $table->integer('cantidad');
            $table->text('motivo')->nullable();
            $table->text('referencia')->nullable();
            $table->bigInteger('creado_por')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE catalog.movimientos_inventario ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_movimientos_inventario_tenant_id ON catalog.movimientos_inventario (tenant_id)');
        DB::statement('CREATE TRIGGER trg_movimientos_inventario_updated_at BEFORE UPDATE ON catalog.movimientos_inventario FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS catalog.niveles_stock CASCADE');
        Schema::create('catalog.niveles_stock', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('variante_id');
            $table->bigInteger('sucursal_id');
            $table->integer('cantidad')->default(0);
            $table->integer('cantidad_minima')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE catalog.niveles_stock ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_niveles_stock_tenant_id ON catalog.niveles_stock (tenant_id)');
        DB::statement('CREATE TRIGGER trg_niveles_stock_updated_at BEFORE UPDATE ON catalog.niveles_stock FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

        DB::statement('DROP TABLE IF EXISTS catalog.canjes_promocion CASCADE');
        Schema::create('catalog.canjes_promocion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->uuid('tenant_id')->index();
            $table->bigInteger('promocion_id');
            $table->bigInteger('pedido_id');
            $table->bigInteger('descuento_centavos');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        DB::statement('ALTER TABLE catalog.canjes_promocion ALTER COLUMN uuid SET DEFAULT gen_random_uuid()');
        DB::statement('CREATE INDEX IF NOT EXISTS idx_canjes_promocion_tenant_id ON catalog.canjes_promocion (tenant_id)');
        DB::statement('CREATE TRIGGER trg_canjes_promocion_updated_at BEFORE UPDATE ON catalog.canjes_promocion FOR EACH ROW EXECUTE FUNCTION public.actualizar_updated_at()');

    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS catalog.canjes_promocion CASCADE');
        DB::statement('DROP TABLE IF EXISTS catalog.niveles_stock CASCADE');
        DB::statement('DROP TABLE IF EXISTS catalog.movimientos_inventario CASCADE');
        DB::statement('DROP TABLE IF EXISTS catalog.variantes_producto CASCADE');
        DB::statement('DROP TABLE IF EXISTS catalog.servicios CASCADE');
        DB::statement('DROP TABLE IF EXISTS catalog.promociones CASCADE');
        DB::statement('DROP TABLE IF EXISTS catalog.productos CASCADE');
        DB::statement('DROP TABLE IF EXISTS catalog.categorias CASCADE');
    }
};
