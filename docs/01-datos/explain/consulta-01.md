# Consulta 1 — pedidos activos

Fecha: 2026-12-18. Rol: `rol_prueba_rls` (NOBYPASSRLS). Tenant: Ocotal. Dataset temporal: 20.000 pedidos, 20.000 paradas, 12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones, 10.000 turnos y 12.000 facturas.

```sql
SELECT id, uuid, estado, created_at FROM orders.pedidos WHERE tenant_id = ? AND estado IN ('pendiente','asignado','aceptado','recogido','en_transito') ORDER BY created_at DESC LIMIT 50
```

Parámetros: ["a56a47b5-0b63-493c-98cd-00d43ae10b13"]

Uso de índice: **NO (el planificador prefiere secuencial con el dataset actual)**. Tiempo de ejecución: **6.661 ms**.

### Plan real

```text
Limit  (cost=1177.58..1177.71 rows=50 width=36) (actual time=6.625..6.630 rows=50.00 loops=1)
  Buffers: shared hit=328
  ->  Sort  (cost=1177.58..1213.30 rows=14286 width=36) (actual time=6.622..6.624 rows=50.00 loops=1)
        Sort Key: created_at DESC
        Sort Method: top-N heapsort  Memory: 28kB
        Buffers: shared hit=328
        ->  Result  (cost=0.01..703.01 rows=14286 width=36) (actual time=0.019..5.059 rows=14286.00 loops=1)
              One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
              Buffers: shared hit=328
              ->  Seq Scan on pedidos  (cost=0.01..703.01 rows=14286 width=36) (actual time=0.011..3.373 rows=14286.00 loops=1)
                    Filter: ((tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid) AND (estado = ANY ('{pendiente,asignado,aceptado,recogido,en_transito}'::estado_pedido[])))
                    Rows Removed by Filter: 5714
                    Buffers: shared hit=328
Planning:
  Buffers: shared hit=81
Planning Time: 1.039 ms
Execution Time: 6.661 ms
```

### Ruta por índice (enable_seqscan = off)

```text
Limit  (cost=1352.86..1352.98 rows=50 width=36) (actual time=7.903..7.908 rows=50.00 loops=1)
  Buffers: shared hit=345
  ->  Sort  (cost=1352.86..1388.57 rows=14286 width=36) (actual time=7.902..7.905 rows=50.00 loops=1)
        Sort Key: created_at DESC
        Sort Method: top-N heapsort  Memory: 28kB
        Buffers: shared hit=345
        ->  Result  (cost=0.29..878.29 rows=14286 width=36) (actual time=0.025..5.447 rows=14286.00 loops=1)
              One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
              Buffers: shared hit=345
              ->  Index Scan using idx_pedidos_tenant_id on pedidos  (cost=0.29..878.29 rows=14286 width=36) (actual time=0.020..3.935 rows=14286.00 loops=1)
                    Index Cond: (tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
                    Filter: (estado = ANY ('{pendiente,asignado,aceptado,recogido,en_transito}'::estado_pedido[]))
                    Rows Removed by Filter: 5714
                    Index Searches: 1
                    Buffers: shared hit=345
Planning Time: 0.134 ms
Execution Time: 7.933 ms
```
