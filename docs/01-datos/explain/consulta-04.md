# Consulta 4 — negocios aprobados

Fecha: 2026-12-18. Rol: `rol_prueba_rls` (NOBYPASSRLS). Tenant: Ocotal. Dataset temporal: 20.000 pedidos, 20.000 paradas, 12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones, 10.000 turnos y 12.000 facturas.

```sql
SELECT id, uuid, razon_social, created_at FROM business.negocios WHERE tenant_id = ? AND estado = 'aprobado' ORDER BY created_at DESC LIMIT 50
```

Parámetros: ["a56a47b5-0b63-493c-98cd-00d43ae10b13"]

Uso de índice: **NO (el planificador prefiere secuencial con el dataset actual)**. Tiempo de ejecución: **2.216 ms**.

### Plan real

```text
Limit  (cost=232.23..232.35 rows=50 width=44) (actual time=2.181..2.189 rows=50.00 loops=1)
  Buffers: shared hit=109
  ->  Sort  (cost=232.23..234.73 rows=1000 width=44) (actual time=2.180..2.184 rows=50.00 loops=1)
        Sort Key: created_at DESC
        Sort Method: top-N heapsort  Memory: 28kB
        Buffers: shared hit=109
        ->  Result  (cost=0.01..199.01 rows=1000 width=44) (actual time=0.026..1.896 rows=1000.00 loops=1)
              One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
              Buffers: shared hit=109
              ->  Seq Scan on negocios  (cost=0.01..199.01 rows=1000 width=44) (actual time=0.017..1.684 rows=1000.00 loops=1)
                    Filter: ((tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid) AND (estado = 'aprobado'::estado_negocio))
                    Rows Removed by Filter: 5000
                    Buffers: shared hit=109
Planning:
  Buffers: shared hit=49
Planning Time: 0.947 ms
Execution Time: 2.216 ms
```

### Ruta por índice (enable_seqscan = off)

```text
Limit  (cost=293.50..293.63 rows=50 width=44) (actual time=1.520..1.529 rows=50.00 loops=1)
  Buffers: shared hit=115
  ->  Sort  (cost=293.50..296.00 rows=1000 width=44) (actual time=1.518..1.522 rows=50.00 loops=1)
        Sort Key: created_at DESC
        Sort Method: top-N heapsort  Memory: 28kB
        Buffers: shared hit=115
        ->  Result  (cost=0.28..260.28 rows=1000 width=44) (actual time=0.035..1.334 rows=1000.00 loops=1)
              One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
              Buffers: shared hit=115
              ->  Index Scan using idx_negocios_tenant_id on negocios  (cost=0.28..260.28 rows=1000 width=44) (actual time=0.029..1.211 rows=1000.00 loops=1)
                    Index Cond: (tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
                    Filter: (estado = 'aprobado'::estado_negocio)
                    Rows Removed by Filter: 5000
                    Index Searches: 1
                    Buffers: shared hit=115
Planning Time: 0.161 ms
Execution Time: 1.556 ms
```
