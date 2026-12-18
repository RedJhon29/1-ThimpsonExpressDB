# Bitácora de la etapa E01 — Base de datos PostgreSQL

## 2026-12-18 — cierre de P-01-B

- **Cambio:** se instaló PostGIS 3.7.0 en PostgreSQL 18.3 y se completaron las cuatro columnas
  `geography(Point,4326)` con sus índices GIST. Se agregaron dos migraciones aditivas:
  117 índices de llave foránea y 11 índices compuestos de listados. Se publicó
  `docs/01-datos/` con diccionario (generado desde `schema/model.yaml`), verificación,
  decisiones y diez planes `EXPLAIN ANALYZE`.
- **Evidencia:** `php artisan migrate:fresh --seed --force` → 22/22 `DONE`, `EXIT_CODE=0`.
  `TOTAL_TABLAS=114`, `INDICES=583`, `FK=214`, `FK_SIN_INDICE=0`, `POLITICAS=96`,
  `TABLAS_RLS=96`. Aislamiento RLS A/B con `CROSS_TENANT_INSERT=BLOQUEADO_OK`.
  Diez consultas EXPLAIN ANALYZE por debajo de 80 ms. `opencode v2.6.3`, configuración válida
  con 0 avisos.
- **Estado:** E01 completo según los criterios verificables de `P-01-B`. Queda documentada
  como deuda conocida la naturaleza destructiva de los `down()` de las 20 migraciones iniciales
  (19 destructivos y 1 vacío), el dataset de 1 M de órdenes y la prueba de concurrencia de pujas
  (ver `decisiones.md`). No se avanzó a E02 sin la autorización explícita del dueño del proyecto.

## 2026-12-18 — replanteo de la base ejecutable

- **Cambio:** `composer.json` fija PHP `>=8.5.12` con plataforma 8.5.12, agrega los scripts
  `lint`, `lint:fix` y `analyse`, sincroniza `composer.lock`, instala PHPStan 2.3 y crea
  `phpstan.neon.dist` nivel 8. `.env.example` y `phpunit.xml` dejan de apuntar a SQLite/MySQL y
  usan PostgreSQL sobre la base dedicada `thimpsonexpress_test`. Pint se aplicó con preset
  Laravel y `pint.json` sin regla `line_ending` no configurable.
- **Pruebas:** `tests/Feature/EsquemaBaseTest.php` y `tests/Feature/AislamientoRlsTest.php`.
  `php artisan test --testsuite=Feature` → 6/6 (20 aserciones), `EXIT_CODE=0`; `composer lint`
  y `composer analyse` en verde; `composer validate --no-check-publish` → válido.
- **Corpus:** ADR-030 alinea el stack con PostgreSQL 18.3 + PostGIS 3.7.0 ejecutado; se
  regeneraron 37 HTML, 72 prompts y 104 artefactos desde `tools/build_docs.py`, con
  `verify_links.py` → OK y 0 rutas `app/Domain/*`, `app/Http/*` o `app/Livewire/*` en prompts.
- **Estado:** base documental y ejecutable coherente. E02 sigue sin ejecutarse; se inicia en
  sesión nueva con `prompts/E02/P-02-B.md`.
