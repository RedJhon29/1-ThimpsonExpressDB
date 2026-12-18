# Consulta 3 — productos por negocio

Fecha: 2026-12-18. Rol: `rol_prueba_rls` (NOBYPASSRLS). Tenant: Ocotal. Dataset temporal: 20.000 pedidos, 20.000 paradas, 12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones, 10.000 turnos y 12.000 facturas.

```sql
SELECT id, uuid, nombre, precio_centavos FROM catalog.productos WHERE tenant_id = ? AND negocio_id = ? AND estado = 'activo' ORDER BY nombre LIMIT 50
```

Parámetros: ["a56a47b5-0b63-493c-98cd-00d43ae10b13",1]

Uso de índice: **SÍ**. Tiempo de ejecución: **0.057 ms**.

### Plan real

```text
Limit  (cost=0.29..8.31 rows=1 width=46) (actual time=0.026..0.027 rows=1.00 loops=1)
  Buffers: shared hit=3
  ->  Result  (cost=0.29..8.31 rows=1 width=46) (actual time=0.026..0.026 rows=1.00 loops=1)
        One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
        Buffers: shared hit=3
        ->  Index Scan using idx_listado_productos_tenant_negocio_estado on productos  (cost=0.29..8.31 rows=1 width=46) (actual time=0.018..0.019 rows=1.00 loops=1)
              Index Cond: ((tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid) AND (negocio_id = '1'::bigint) AND (estado = 'activo'::text))
              Index Searches: 1
              Buffers: shared hit=3
Planning:
  Buffers: shared hit=52
Planning Time: 1.161 ms
Execution Time: 0.057 ms
```
