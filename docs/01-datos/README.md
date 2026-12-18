# E01 — Base de datos PostgreSQL: entrega

Repositorio `1-ThimpsonExpressDB`. Ejecución de `P-01-B`. Fecha: 2026-12-18.

## Resultado

El esquema completo quedó reproducibly desde cero con `php artisan migrate:fresh --seed --force`
(22 migraciones, `EXIT_CODE=0`). Base de datos `thimpsonexpress` en PostgreSQL 18.3 con
PostGIS 3.7.0 instalado.

| Objeto | Conteo real |
|---|---:|
| Tablas (incluye `public.migrations` y `public.spatial_ref_sys`) | 114 |
| Tablas de dominio (`schema/model.yaml`) | 112 |
| Esquemas de dominio | 15 |
| Enums nativos | 21 |
| Índices | 583 |
| Llaves foráneas | 214 |
| FKs sin índice | 0 |
| Tablas con RLS activo | 96 |
| Políticas RLS | 96 |
| Migraciones aplicadas | 22 |
| Semilla | 4 planes, 7 servicios, 1 inquilino (Ocotal) |

## Índice de esta carpeta

- `diccionario.md` — diccionario generado desde `0_TE_DOCS/schema/model.yaml` (fuente única).
- `verificacion.md` — evidencia de migrate, conteos, RLS A/B y PostGIS.
- `decisiones.md` — decisiones tomadas, tablas globales y deuda conocida.
- `bitacora-etapa.md` — fecha, cambio, evidencia y estado.
- `explain/consulta-01.md` … `explain/consulta-10.md` — planes `EXPLAIN (ANALYZE, BUFFERS)`
  de los diez listados operativos.

## Puntos de partida para E02

- Conexión y credenciales: variables de entorno del repositorio (`.env` local), nunca literal en código.
- Identidad: `core.usuarios` (ADR-028). No existe tabla `users` ni `usuario_heredado_id`.
- Tenant activo: `app.tenant_id` como UUID; el inquilino inicial es `ocotal`.
- Dinero: `bigint` con sufijo `_centavos`. Tiempo: `timestamptz` con sufijo `_at`.
- Lectura pública: `catalog.servicios` y `business.negocios` (ADR-029).
- Escritura: toda tabla con `tenant_id` tiene RLS `USING` y `WITH CHECK` sobre `app.tenant_id`.
