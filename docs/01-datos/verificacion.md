# Verificación de E01 — evidencia real

Fecha: 2026-12-18. Motor: PostgreSQL 18.3, base `thimpsonexpress`. Repo: `1-ThimpsonExpressDB`.

## 1. Configuración de OpenCode previa a la ejecución

```text
opencode v2.6.3
Configuración válida. Avisos: 0.
```

## 2. Migración y semilla

Comando: `php artisan migrate:fresh --seed --force` (exit code `0`).

```text
2026_12_17_000019_aplicar_rls ..................................... 429.69ms DONE
2026_12_17_000020_agregar_indices_llaves_foraneas ................. 188.88ms DONE
2026_12_17_000021_agregar_indices_listados .......................... 20.42ms DONE

   INFO  Seeding database.
```

Migraciones: 22 (de 000000 a 000021). Tiempo total muy por debajo del límite de 3 minutos.

## 3. Conteo de objetos

```text
TOTAL_TABLAS=114
analytics=2  auction=6  billing=11  business=5  catalog=8  chat=9
cms=8        core=25    dispatch=4  fleet=6     notifications=4
ops=7        orders=12  public=2    qa=4        support=1

INDICES=583
FK=214
FK_SIN_INDICE=0
INDICES_FK=117
INDICES_LISTADO=11
POLITICAS=96
TABLAS_RLS=96
```

Semilla después de `migrate:fresh`: `PLANES=4 SERVICIOS=7 INQUILINOS=1`.

## 4. PostGIS

Antes de la instalación, `CREATE EXTENSION postgis` devolvía `SQLSTATE[0A000] ... la extensión
«postgis» no está disponible`. Se instaló el bundle oficial OSGeo `postgis-bundle-pg18-3.7.0x64.zip`
para PostgreSQL 18 y se verificó:

```text
POSTGIS=OK version=3.7.0
POSTGIS="3.7.0 3.7.0" [EXTENSION] PGSQL="180" GEOS="3.15.1-CAPI-1.21.2" PROJ="9.8.1 ..."
orders.paradas_pedido.geom=geography
orders.direcciones.geom=geography
fleet.ubicaciones_conductor.geom=geography
fleet.turnos_conductor.geom_origen=geography
EXT citext 1.8 | pg_trgm 1.6 | pgcrypto 1.4 | plpgsql 1.0 | postgis 3.7.0 | uuid-ossp 1.1
```

## 5. Aislamiento RLS entre dos tenants

Rol `rol_prueba_rls` (NOLOGIN, NOSUPERUSER, NOBYPASSRLS), tabla `core.roles`.
Tenant A = Sucursal Ocotal; Tenant B = `tenant-b-prueba` (creado solo para la prueba).

```text
Insertado en tenant A: core.roles id=1
Visible como tenant A: 1
Visible como tenant B (debe ser 0): 0
Insertado en tenant B: core.roles id=2
Visible como tenant A el dato de B (debe ser 0): 0
Visible como tenant B su propio dato (debe ser 1): 1
CROSS_TENANT_INSERT=BLOQUEADO_OK: SQLSTATE[42501]: el nuevo registro viola la política
  de seguridad de registros para la tabla «roles»
ROLLBACK=OK (datos de prueba no persistidos)
Tenant B eliminado
```

La prueba A/B quedó automatizada en `tests/Feature/AislamientoRlsTest.php` sobre la base dedicada
`thimpsonexpress_test`: usa `rol_prueba_rls` sin `BYPASSRLS`, crea un tenant temporal dentro de la
transacción y exige que el insert cruzado lanzó una violación de política. Comando y resultado:

```text
php artisan test --testsuite=Feature
Tests: 6 passed (20 assertions) | EXIT_CODE=0
```

## 6. Diez consultas de listado principales

Dataset temporal cargado para que `ANALYZE` viera filas reales: 20.000 pedidos, 20.000 paradas,
12.000 productos, 6.000 negocios, 4.000 subastas, 30.000 pujas, 50.000 ubicaciones,
10.000 turnos y 12.000 facturas. Ejecución con `rol_prueba_rls` y `app.tenant_id` de Ocotal.

| # | Listado | Índice en plan real | Tiempo |
|---:|---|---|---:|
| 01 | pedidos activos | no (secuencial; ruta indexada verificada) | 6.661 ms |
| 02 | paradas por pedido | sí | 0.034 ms |
| 03 | productos por negocio | sí | 0.057 ms |
| 04 | negocios aprobados | no (secuencial; ruta indexada verificada) | 2.216 ms |
| 05 | servicios activos | sí | 0.045 ms |
| 06 | subastas activas | sí | 0.052 ms |
| 07 | pujas por subasta | sí | 0.042 ms |
| 08 | ubicaciones por conductor | sí | 0.101 ms |
| 09 | turnos activos | no (secuencial; ruta indexada verificada) | 6.365 ms |
| 10 | facturas pendientes | no (secuencial; ruta indexada verificada) | 3.797 ms |

Las diez están por debajo del SLO de 80 ms. En los cuatro casos con plan secuencial, el dataset
de prueba era pequeño y el filtro poco selectivo; se capturó la ruta alternativa con
`enable_seqscan = off` para demostrar que el índice compuesto existe y es utilizable.
Detalle completo en `explain/consulta-01.md` … `explain/consulta-10.md`.

Después de la prueba se ejecutó `migrate:fresh --seed --force` nuevamente: todas las tablas
de población quedaron en `0` y solo la semilla base (4/7/1) permanece.
