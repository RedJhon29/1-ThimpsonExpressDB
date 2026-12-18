# Decisiones y deuda conocida de E01

## Esqueleto Laravel en el repo de base de datos

El repo `1-ThimpsonExpressDB` no tenía esqueleto Laravel. Se creó con
`composer create-project laravel/laravel "^13.0"` por instrucción explícita del prompt `P-01-B`,
que exige evidencia con `php artisan migrate:fresh --seed`. Se preservaron `.git` y `.env`.

## Migraciones aditivas de índices

Las 20 migraciones iniciales generaban índice simple sobre `tenant_id`, pero no cubrían
DB-02 (toda FK indexada) ni DB-03 (listados con índice compuesto). En lugar de editar migraciones
ya aplicadas, se agregaron:

- `2026_12_17_000020_agregar_indices_llaves_foraneas.php` — 117 índices `idx_fk_*`.
- `2026_12_17_000021_agregar_indices_listados.php` — 11 índices `idx_listado_*`.

Resultado: `FK_SIN_INDICE=0`, `INDICES=583`.

## Tablas sin `tenant_id`

Doce tablas no tienen `tenant_id` porque son globales por diseño; no violan el criterio
"cero tablas sin tenant_id cuando corresponda":

- Catálogo global: `catalog.servicios`, `billing.planes`, `billing.caracteristicas_plan`.
- Raíz multi-tenant: `core.inquilinos`.
- Clasificación y retención: `core.clasificaciones_datos`, `core.politicas_retencion`.
- Operación de plataforma: `core.registro_incidentes`, `core.trabajos_fallidos`,
  `ops.despliegues`, `ops.incidentes`, `ops.respaldos`, `ops.runbooks`.

Lectura pública de `catalog.servicios` y `business.negocios` según ADR-029.

## Factories

El alcance autorizaba `database/factories/`, pero este repositorio no contiene modelos de dominio
(`app/Models` no está autorizado por el prompt). Crear factories sin modelos equivaldría a inventar
una capa que vive en E02 (API). Se dejó el seeder determinista `DatabaseSeeder.php` como único
productor de datos base de E01 y se registra la duda: ¿las factories de dominio se crean en este
repo junto con los modelos o en `2-ThimpsonExpressAPI`? Aplicado el supuesto conservador: en E02.

## Suite Feature sobre PostgreSQL de prueba

Se creó la base dedicada `thimpsonexpress_test` y `phpunit.xml` apunta a ella con `DB_CONNECTION=pgsql`.
`tests/Feature/EsquemaBaseTest.php` verifica tablas, extensiones, columnas `geography`, índices GIST,
RLS y semilla. `tests/Feature/AislamientoRlsTest.php` repite el A/B con `rol_prueba_rls`
(NOBYPASSRLS), crea un tenant temporal dentro de la transacción y confirma que el insert cruzado
falla con violación de política. El rollback de `RefreshDatabase` limpia los datos; el rol se crea
solo si falta y sus grants viven dentro de la transacción.

## Deuda conocida (no bloquea E01)

- Las 20 migraciones iniciales sí declaran `down()`, pero 19 revierten con `DROP`/`ALTER`
  destructivos y `000018_agregar_llaves_foraneas` tiene un `down()` vacío. No se editaron porque
  el prompt prohíbe alterar migraciones ya aplicadas. `migrate:fresh --seed --force` es la única
  reconstrucción confiable; las dos migraciones nuevas sí revierten solo lo que crean.
- Las 20 migraciones iniciales usan `DROP TABLE IF EXISTS ... CASCADE`, útiles para reconstruir
  desde cero pero no expand/contract. No se tocaron por la misma prohibición.
- El dataset de 1 M de órdenes (T-01.13) no se cargó: se usó un dataset temporal de 20.000
  pedidos y 50.000 ubicaciones para los EXPLAIN. El SLO de 80 ms se verificó en ese volumen.
- Concurrencia de 200 pujas (AC-01.04) pertenece a la prueba de carga y no fue ejecutada en E01;
  el bloqueo de fila se implementará en E02 con la transacción de pujas.
