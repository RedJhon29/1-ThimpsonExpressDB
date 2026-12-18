# Consulta 10 — facturas pendientes

Fecha: 2026-12-18. Rol: `rol_prueba_rls` (NOBYPASSRLS). Tenant: Ocotal. Dataset temporal: 20.000 pedidos, 20.000 paradas, 12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones, 10.000 turnos y 12.000 facturas.

```sql
SELECT id, uuid, numero, total_centavos, vence_at FROM billing.facturas WHERE tenant_id = ? AND estado = 'emitida' ORDER BY vence_at LIMIT 50
```

Parámetros: ["a56a47b5-0b63-493c-98cd-00d43ae10b13"]

Uso de índice: **NO (el planificador prefiere secuencial con el dataset actual)**. Tiempo de ejecución: **3.797 ms**.

### Plan real

```text
Limit  (cost=797.64..797.77 rows=50 width=49) (actual time=3.768..3.773 rows=50.00 loops=1)
  Buffers: shared hit=219
  ->  Sort  (cost=797.64..827.64 rows=12000 width=49) (actual time=3.767..3.770 rows=50.00 loops=1)
        Sort Key: vence_at
        Sort Method: top-N heapsort  Memory: 31kB
        Buffers: shared hit=219
        ->  Result  (cost=0.01..399.01 rows=12000 width=49) (actual time=0.018..2.350 rows=12000.00 loops=1)
              One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
              Buffers: shared hit=219
              ->  Seq Scan on facturas  (cost=0.01..399.01 rows=12000 width=49) (actual time=0.011..1.372 rows=12000.00 loops=1)
                    Filter: ((tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid) AND (estado = 'emitida'::estado_factura))
                    Buffers: shared hit=219
Planning:
  Buffers: shared hit=42
Planning Time: 0.945 ms
Execution Time: 3.797 ms
```

### Ruta por índice (enable_seqscan = off)

```text
Limit  (cost=908.92..909.04 rows=50 width=49) (actual time=5.588..5.593 rows=50.00 loops=1)
  Buffers: shared hit=230
  ->  Sort  (cost=908.92..938.92 rows=12000 width=49) (actual time=5.586..5.588 rows=50.00 loops=1)
        Sort Key: vence_at
        Sort Method: top-N heapsort  Memory: 31kB
        Buffers: shared hit=230
        ->  Result  (cost=0.29..510.29 rows=12000 width=49) (actual time=0.025..3.731 rows=12000.00 loops=1)
              One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
              Buffers: shared hit=230
              ->  Index Scan using idx_facturas_tenant_id on facturas  (cost=0.29..510.29 rows=12000 width=49) (actual time=0.020..2.392 rows=12000.00 loops=1)
                    Index Cond: (tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
                    Filter: (estado = 'emitida'::estado_factura)
                    Index Searches: 1
                    Buffers: shared hit=230
Planning Time: 0.113 ms
Execution Time: 5.610 ms
```
