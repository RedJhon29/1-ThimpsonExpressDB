# Consulta 7 — pujas por subasta

Fecha: 2026-12-18. Rol: `rol_prueba_rls` (NOBYPASSRLS). Tenant: Ocotal. Dataset temporal: 20.000 pedidos, 20.000 paradas, 12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones, 10.000 turnos y 12.000 facturas.

```sql
SELECT id, uuid, monto_centavos, realizado_at FROM auction.pujas_subasta WHERE tenant_id = ? AND subasta_id = ? ORDER BY monto_centavos DESC LIMIT 50
```

Parámetros: ["a56a47b5-0b63-493c-98cd-00d43ae10b13",1]

Uso de índice: **SÍ**. Tiempo de ejecución: **0.042 ms**.

### Plan real

```text
Limit  (cost=0.29..18.93 rows=7 width=40) (actual time=0.021..0.027 rows=7.00 loops=1)
  Buffers: shared hit=9
  ->  Result  (cost=0.29..18.93 rows=7 width=40) (actual time=0.020..0.026 rows=7.00 loops=1)
        One-Time Filter: ((current_setting('app.tenant_id'::text, true))::uuid = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid)
        Buffers: shared hit=9
        ->  Index Scan using idx_listado_pujas_tenant_subasta_monto on pujas_subasta  (cost=0.29..18.93 rows=7 width=40) (actual time=0.013..0.018 rows=7.00 loops=1)
              Index Cond: ((tenant_id = 'a56a47b5-0b63-493c-98cd-00d43ae10b13'::uuid) AND (subasta_id = '1'::bigint))
              Index Searches: 1
              Buffers: shared hit=9
Planning:
  Buffers: shared hit=42
Planning Time: 0.762 ms
Execution Time: 0.042 ms
```
