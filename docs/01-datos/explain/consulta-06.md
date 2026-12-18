# Consulta 6 — subastas activas

Fecha: 2026-12-18. Rol: `rol_prueba_rls` (NOBYPASSRLS). Tenant: Ocotal. Dataset temporal: 20.000 pedidos, 20.000 paradas, 12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones, 10.000 turnos y 12.000 facturas.

```sql
SELECT id, uuid, base_centavos, termina_at FROM auction.subastas WHERE tenant_id = ? AND estado = 'activo' ORDER BY termina_at LIMIT 50
```

Parámetros: ["a56a47b5-0b63-493c-98cd-00d43ae10b13"]

Uso de índice: **SÍ**. Tiempo de ejecución: **0.052 ms**.

### Plan real

```text
Limit  (cost=0.28..2.83 rows=50 width=40) (actual time=0.023..0.036 rows=50.00 loops=1)
  Buffers: shared hit=3
  ->  Result  (cost=0.28..204.28 rows=4000 width=40) (actual time=0.022..0.033 rows=50.00 loops=1)
        One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
        Buffers: shared hit=3
        ->  Index Scan using auction_subastas_termina_at_index on subastas  (cost=0.28..204.28 rows=4000 width=40) (actual time=0.015..0.023 rows=50.00 loops=1)
              Filter: ((tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid) AND (estado = 'activo'::estado_subasta))
              Index Searches: 1
              Buffers: shared hit=3
Planning:
  Buffers: shared hit=42
Planning Time: 0.874 ms
Execution Time: 0.052 ms
```
