# Consulta 5 — servicios activos

Fecha: 2026-12-18. Rol: `rol_prueba_rls` (NOBYPASSRLS). Tenant: Ocotal. Dataset temporal: 20.000 pedidos, 20.000 paradas, 12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones, 10.000 turnos y 12.000 facturas.

```sql
SELECT id, uuid, nombre FROM catalog.servicios WHERE activo = true ORDER BY orden LIMIT 50
```

Parámetros: []

Uso de índice: **SÍ**. Tiempo de ejecución: **0.045 ms**.

### Plan real

```text
Limit  (cost=0.14..5.59 rows=50 width=38) (actual time=0.014..0.027 rows=50.00 loops=1)
  Buffers: shared hit=2
  ->  Index Scan using idx_listado_servicios_activo_orden on servicios  (cost=0.14..22.71 rows=207 width=38) (actual time=0.013..0.023 rows=50.00 loops=1)
        Index Cond: (activo = true)
        Index Searches: 1
        Buffers: shared hit=2
Planning:
  Buffers: shared hit=39
Planning Time: 0.723 ms
Execution Time: 0.045 ms
```
