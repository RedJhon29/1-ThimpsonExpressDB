# Consulta 9 — turnos activos

Fecha: 2026-12-18. Rol: `rol_prueba_rls` (NOBYPASSRLS). Tenant: Ocotal. Dataset temporal: 20.000 pedidos, 20.000 paradas, 12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones, 10.000 turnos y 12.000 facturas.

```sql
SELECT id, uuid, conductor_id, iniciado_at FROM fleet.turnos_conductor WHERE tenant_id = ? AND estado = 'abierto' ORDER BY iniciado_at DESC LIMIT 50
```

Parámetros: ["a56a47b5-0b63-493c-98cd-00d43ae10b13"]

Uso de índice: **NO (el planificador prefiere secuencial con el dataset actual)**. Tiempo de ejecución: **6.365 ms**.

### Plan real

```text
Limit  (cost=625.20..625.33 rows=50 width=40) (actual time=6.332..6.339 rows=50.00 loops=1)
  Buffers: shared hit=143
  ->  Sort  (cost=625.20..650.20 rows=10000 width=40) (actual time=6.331..6.334 rows=50.00 loops=1)
        Sort Key: iniciado_at DESC
        Sort Method: top-N heapsort  Memory: 28kB
        Buffers: shared hit=143
        ->  Result  (cost=0.01..293.01 rows=10000 width=40) (actual time=0.028..4.489 rows=10000.00 loops=1)
              One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
              Buffers: shared hit=143
              ->  Seq Scan on turnos_conductor  (cost=0.01..293.01 rows=10000 width=40) (actual time=0.018..2.741 rows=10000.00 loops=1)
                    Filter: ((tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid) AND (estado = 'abierto'::estado_turno))
                    Buffers: shared hit=143
Planning:
  Buffers: shared hit=41
Planning Time: 1.093 ms
Execution Time: 6.365 ms
```

### Ruta por índice (enable_seqscan = off)

```text
Limit  (cost=718.48..718.60 rows=50 width=40) (actual time=2.981..2.985 rows=50.00 loops=1)
  Buffers: shared hit=152
  ->  Sort  (cost=718.48..743.48 rows=10000 width=40) (actual time=2.980..2.982 rows=50.00 loops=1)
        Sort Key: iniciado_at DESC
        Sort Method: top-N heapsort  Memory: 28kB
        Buffers: shared hit=152
        ->  Result  (cost=0.29..386.29 rows=10000 width=40) (actual time=0.027..2.095 rows=10000.00 loops=1)
              One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
              Buffers: shared hit=152
              ->  Index Scan using idx_turnos_conductor_tenant_id on turnos_conductor  (cost=0.29..386.29 rows=10000 width=40) (actual time=0.023..1.366 rows=10000.00 loops=1)
                    Index Cond: (tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
                    Filter: (estado = 'abierto'::estado_turno)
                    Index Searches: 1
                    Buffers: shared hit=152
Planning Time: 0.110 ms
Execution Time: 2.999 ms
```
