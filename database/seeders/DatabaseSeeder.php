<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed mínimo e idempotente para E01 (catálogos base).
     * No crea usuarios de aplicación: la identidad vive en core.usuarios (ADR-028).
     */
    public function run(): void
    {
        $ahora = now();

        // Planes (catálogo global)
        $planes = [
            ['codigo' => 'FREE', 'nombre' => 'Gratis', 'precio_centavos' => 0, 'moneda' => 'NIO', 'intervalo' => 'monthly', 'activo' => true],
            ['codigo' => 'PRO', 'nombre' => 'Pro', 'precio_centavos' => 0, 'moneda' => 'NIO', 'intervalo' => 'monthly', 'activo' => true],
            ['codigo' => 'PREMIUM', 'nombre' => 'Premium', 'precio_centavos' => 0, 'moneda' => 'NIO', 'intervalo' => 'monthly', 'activo' => true],
            ['codigo' => 'GOLD', 'nombre' => 'Gold', 'precio_centavos' => 0, 'moneda' => 'NIO', 'intervalo' => 'monthly', 'activo' => true],
        ];
        foreach ($planes as $plan) {
            $existe = DB::table('billing.planes')->where('codigo', $plan['codigo'])->exists();
            if (! $existe) {
                DB::table('billing.planes')->insert($plan + [
                    'uuid' => (string) Str::uuid(),
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);
            }
        }

        // Servicios base (catálogo global)
        $servicios = [
            ['codigo' => 'mandado', 'nombre' => 'Mandado', 'tipo_servicio' => 'mandado', 'descripcion' => 'Mandados y diligencias', 'orden' => 1],
            ['codigo' => 'entrega', 'nombre' => 'Entrega', 'tipo_servicio' => 'entrega', 'descripcion' => 'Entrega de paquetes', 'orden' => 2],
            ['codigo' => 'encomienda', 'nombre' => 'Encomienda', 'tipo_servicio' => 'encomienda', 'descripcion' => 'Encomiendas intermunicipales', 'orden' => 3],
            ['codigo' => 'viaje_expreso', 'nombre' => 'Viaje expreso', 'tipo_servicio' => 'viaje_expreso', 'descripcion' => 'Viaje punto a punto', 'orden' => 4],
            ['codigo' => 'transporte', 'nombre' => 'Transporte', 'tipo_servicio' => 'transporte', 'descripcion' => 'Transporte de personas', 'orden' => 5],
            ['codigo' => 'acarreo', 'nombre' => 'Acarreo', 'tipo_servicio' => 'acarreo', 'descripcion' => 'Acarreo de carga', 'orden' => 6],
            ['codigo' => 'mudanza', 'nombre' => 'Mudanza', 'tipo_servicio' => 'mudanza', 'descripcion' => 'Mudanza', 'orden' => 7],
        ];
        foreach ($servicios as $servicio) {
            $existe = DB::table('catalog.servicios')->where('codigo', $servicio['codigo'])->exists();
            if (! $existe) {
                DB::table('catalog.servicios')->insert($servicio + [
                    'uuid' => (string) Str::uuid(),
                    'precio_base_centavos' => 0,
                    'precio_parada_centavos' => 0,
                    'moneda' => 'NIO',
                    'activo' => true,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);
            }
        }

        // Tenant/sucursal inicial (Ocotal) para referencia operativa
        $planGold = DB::table('billing.planes')->where('codigo', 'GOLD')->value('id');
        $existeTenant = DB::table('core.inquilinos')->where('slug', 'ocotal')->exists();
        if (! $existeTenant) {
            DB::table('core.inquilinos')->insert([
                'uuid' => (string) Str::uuid(),
                'slug' => 'ocotal',
                'nombre' => 'Sucursal Ocotal',
                'estado' => 'activo',
                'plan_id' => $planGold,
                'zona_horaria' => 'America/Managua',
                'idioma_local' => 'es-NI',
                'configuracion' => json_encode(['moneda' => 'NIO', 'pais' => 'NI']),
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        }
    }
}
