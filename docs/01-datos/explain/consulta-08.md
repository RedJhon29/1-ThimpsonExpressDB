# Consulta 8 — ubicaciones por conductor

Fecha: 2026-12-18. Rol: `rol_prueba_rls` (NOBYPASSRLS). Tenant: Ocotal. Dataset temporal: 20.000 pedidos, 20.000 paradas, 12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones, 10.000 turnos y 12.000 facturas.

```sql
SELECT id, uuid, latitud, longitud, registrado_at FROM fleet.ubicaciones_conductor WHERE tenant_id = ? AND conductor_id = ? ORDER BY registrado_at DESC LIMIT 50
```

Parámetros: ["a56a47b5-0b63-493c-98cd-00d43ae10b13",1]

Uso de índice: **SÍ**. Tiempo de ejecución: **0.101 ms**.

### Plan real

```text
Limit  (cost=0.41..89.10 rows=50 width=48) (actual time=0.030..0.074 rows=50.00 loops=1)
  Buffers: shared hit=53
  ->  Result  (cost=0.41..177.79 rows=100 width=48) (actual time=0.029..0.071 rows=50.00 loops=1)
        One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
        Buffers: shared hit=53
        ->  Index Scan using idx_listado_ubicaciones_tenant_conductor_fecha on ubicaciones_conductor  (cost=0.41..177.79 rows=100 width=48) (actual time=0.022..0.058 rows=50.00 loops=1)
              Index Cond: ((tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid) AND (conductor_id = '1'::bigint))
              Index Searches: 1
              Buffers: shared hit=53
Planning:
  Buffers: shared hit=41
Planning Time: 0.855 ms
Execution Time: 0.101 ms
```
