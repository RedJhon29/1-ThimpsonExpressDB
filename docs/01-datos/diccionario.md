# Diccionario de datos — E01

Fuente única: `0_TE_DOCS/schema/model.yaml` (versión 1.3.0, actualizado 2026-12-17). Este archivo se genera; no se edita a mano.

Esquemas: core, business, catalog, orders, fleet, auction, cms, chat, billing, notifications, dispatch, analytics, support, ops, qa. Enums nativos: 21. Tablas de dominio: 112.

## `core.inquilinos`

- Propósito: Inquilino raiz del ecosistema
- Tenant: no (catálogo global)
- Retención: permanente
- Notas: slug unico; estado; plan vigente

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `slug` | `citext` | no | sí |
| `nombre` | `text` | no | no |
| `estado` | `enum:estado_inquilino` | no | no |
| `plan_id` | `bigint` | sí | no |
| `zona_horaria` | `text` | no | no |
| `idioma_local` | `text` | no | no |
| `configuracion` | `jsonb` | no | no |

## `core.usuarios`

- Propósito: Identidad unica para clientes, riders, negocios y staff
- Tenant: sí
- Retención: 5 anos tras cierre de cuenta
- Notas: Tabla de identidad unica del ecosistema; BD creada desde cero (ADR-028)

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `correo` | `citext` | sí | sí |
| `telefono` | `text` | sí | no |
| `hash_contrasena` | `text` | sí | no |
| `estado` | `enum:estado_usuario` | no | no |
| `idioma_local` | `text` | no | no |
| `zona_horaria` | `text` | no | no |
| `correo_verificado_at` | `timestamptz` | sí | no |
| `telefono_verificado_at` | `timestamptz` | sí | no |
| `ultimo_acceso_at` | `timestamptz` | sí | no |

## `core.roles`

- Propósito: Roles RBAC por tenant
- Tenant: sí
- Retención: permanente
- Notas: Spatie Permission; scope por tenant

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `nombre` | `text` | no | no |
| `guard_name` | `text` | no | no |
| `nivel` | `smallint` | no | no |

## `core.permisos`

- Propósito: Permisos granulares
- Tenant: sí
- Retención: permanente
- Notas: Nombre {recurso}.{accion}: orders.view, billing.audit

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `nombre` | `text` | no | no |
| `guard_name` | `text` | no | no |

## `core.registros_auditoria`

- Propósito: Trazabilidad de acciones
- Tenant: sí
- Retención: 5 anos
- Notas: Particionada por mes; indice (tenant_id, created_at)

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `actor_id` | `uuid` | sí | no |
| `entidad_tipo` | `text` | no | no |
| `entidad_id` | `text` | no | no |
| `accion` | `text` | no | no |
| `json_antes` | `jsonb` | sí | no |
| `json_despues` | `jsonb` | sí | no |
| `id_solicitud` | `text` | no | no |
| `ip` | `inet` | sí | no |
| `created_at` | `timestamptz` | no | no |

## `core.eventos_salida`

- Propósito: Eventos pendientes de publicar
- Tenant: sí
- Retención: 30 dias tras publicacion
- Notas: Publicacion al menos una vez; consumidores idempotentes

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `agregado_tipo` | `text` | no | no |
| `agregado_id` | `text` | no | no |
| `tipo_evento` | `text` | no | no |
| `carga_util` | `jsonb` | no | no |
| `disponible_at` | `timestamptz` | no | no |
| `publicado_at` | `timestamptz` | sí | no |
| `intentos` | `smallint` | no | no |

## `core.claves_idempotencia`

- Propósito: Registro de claves idempotentes
- Tenant: sí
- Retención: 24 horas
- Notas: Unica por (tenant, clave)

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `clave` | `text` | no | no |
| `hash_solicitud` | `text` | no | no |
| `codigo_respuesta` | `smallint` | sí | no |
| `cuerpo_respuesta` | `jsonb` | sí | no |
| `expira_at` | `timestamptz` | no | no |

## `core.tokens_acceso_personal`

- Propósito: Tokens de apps y paneles
- Tenant: sí
- Retención: hasta revocacion + 90 dias
- Notas: Solo hash; nunca el token en claro

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `tokenable_type` | `text` | no | no |
| `tokenable_id` | `bigint` | no | no |
| `nombre` | `text` | no | no |
| `hash_token` | `text` | no | sí |
| `habilidades` | `text[]` | no | no |
| `usado_por_ultima_vez_at` | `timestamptz` | sí | no |
| `expira_at` | `timestamptz` | sí | no |

## `core.endpoints_webhook`

- Propósito: Suscriptores externos
- Tenant: sí
- Retención: permanente
- Notas: Secreto HMAC, estado, reintentos

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `url` | `text` | no | no |
| `hash_secreto` | `text` | no | no |
| `eventos` | `text[]` | no | no |
| `estado` | `enum:estado_documento` | no | no |
| `conteo_fallos` | `smallint` | no | no |

## `core.entregas_webhook`

- Propósito: Intentos de entrega de webhooks
- Tenant: sí
- Retención: 90 dias
- Notas: Respuesta truncada; latencia medida

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `endpoint_id` | `bigint` | no | no |
| `tipo_evento` | `text` | no | no |
| `carga_util` | `jsonb` | no | no |
| `intento` | `smallint` | no | no |
| `codigo_respuesta` | `smallint` | sí | no |
| `latencia_ms` | `integer` | sí | no |
| `cuerpo_respuesta` | `text` | sí | no |

## `core.trabajos_fallidos`

- Propósito: Trabajos de cola fallidos
- Tenant: no (catálogo global)
- Retención: 30 dias
- Notas: Revision diaria obligatoria; alerta a R08

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `conexion` | `text` | no | no |
| `cola` | `text` | no | no |
| `carga_util` | `jsonb` | no | no |
| `excepcion` | `text` | no | no |
| `fallido_at` | `timestamptz` | no | no |

## `core.intentos_inicio_sesion`

- Propósito: Intentos fallidos por identificador e IP
- Tenant: sí
- Retención: 30 dias
- Notas: Indice (identificador, created_at); purga automatica

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `identificador` | `citext` | no | no |
| `ip` | `inet` | no | no |
| `exitoso` | `boolean` | no | no |
| `agente_usuario` | `text` | sí | no |

## `core.codigos_otp`

- Propósito: Codigos de verificacion
- Tenant: sí
- Retención: 24 horas
- Notas: Solo hash del codigo; contador de intentos

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `identificador` | `citext` | no | no |
| `hash_codigo` | `text` | no | no |
| `proposito` | `text` | no | no |
| `intentos` | `smallint` | no | no |
| `expira_at` | `timestamptz` | no | no |
| `consumido_at` | `timestamptz` | sí | no |

## `core.dispositivos`

- Propósito: Dispositivos y push tokens
- Tenant: sí
- Retención: 180 dias tras ultima actividad
- Notas: Unico por token_push; limpieza en error del proveedor

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | no | no |
| `plataforma` | `text` | no | no |
| `token_push` | `text` | no | sí |
| `version_app` | `text` | sí | no |
| `visto_por_ultima_vez_at` | `timestamptz` | no | no |

## `core.registros_acceso`

- Propósito: Registro de acceso sin datos personales
- Tenant: sí
- Retención: 90 dias
- Notas: Particionada por dia; IP seudonimizada a los 30 dias

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | sí | no |
| `accion` | `text` | no | no |
| `ip` | `inet` | sí | no |
| `agente_usuario` | `text` | sí | no |
| `resultado` | `text` | no | no |

## `core.identidades_bloqueadas`

- Propósito: Bloqueos temporales de identidad
- Tenant: sí
- Retención: hasta expiracion + 30 dias
- Notas: Motivo obligatorio; actor que bloqueo

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `identificador` | `citext` | no | no |
| `motivo` | `text` | no | no |
| `bloqueado_por` | `bigint` | sí | no |
| `expira_at` | `timestamptz` | no | no |

## `core.preferencias_usuario`

- Propósito: Preferencias de interfaz del staff
- Tenant: sí
- Retención: permanente
- Notas: Tema, columnas visibles, filtros guardados

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | no | no |
| `tema_visual` | `text` | no | no |
| `columnas` | `jsonb` | no | no |
| `filtros` | `jsonb` | no | no |

## `core.vistas_guardadas`

- Propósito: Vistas guardadas de listados
- Tenant: sí
- Retención: permanente
- Notas: Compartibles por rol

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | no | no |
| `recurso` | `text` | no | no |
| `nombre` | `text` | no | no |
| `filtros` | `jsonb` | no | no |
| `compartido` | `boolean` | no | no |

## `analytics.instantaneas_kpi`

- Propósito: Foto diaria de KPIs para dashboard rapido
- Tenant: sí
- Retención: 2 anos
- Notas: Refresco programado; evita agregacion en vivo

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `dia` | `date` | no | no |
| `metrica` | `text` | no | no |
| `valor` | `numeric(18` | no | no |
| `dimensiones` | `jsonb` | no | no |

## `support.tiquetes`

- Propósito: Incidencias y casos de soporte
- Tenant: sí
- Retención: 3 anos
- Notas: Prioridad, SLA y responsable

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | sí | no |
| `abierto_por` | `bigint` | sí | no |
| `asignado_a` | `bigint` | sí | no |
| `prioridad` | `smallint` | no | no |
| `estado` | `text` | no | no |
| `vence_sla_at` | `timestamptz` | sí | no |
| `descripcion` | `text` | no | no |

## `chat.sesiones_chat`

- Propósito: Sesion de conversacion por canal
- Tenant: sí
- Retención: 2 anos
- Notas: Canal web o whatsapp; estado y agente asignado

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `canal` | `text` | no | no |
| `usuario_id` | `bigint` | sí | no |
| `id_externo` | `text` | sí | no |
| `estado` | `text` | no | no |
| `asignado_a` | `bigint` | sí | no |
| `cerrado_at` | `timestamptz` | sí | no |

## `dispatch.eventos_despacho`

- Propósito: Historial inmutable de decisiones de despacho
- Tenant: sí
- Retención: 2 anos
- Notas: Actor, motivo y resultado; solo INSERT

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `actor_tipo` | `text` | no | no |
| `actor_id` | `bigint` | sí | no |
| `evento` | `text` | no | no |
| `motivo` | `text` | sí | no |
| `carga_util` | `jsonb` | no | no |

## `business.negocios`

- Propósito: Negocio afiliado
- Tenant: sí
- Retención: permanente
- Notas: Estado de aprobacion; unicidad de RUC; plan vigente

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `razon_social` | `text` | no | no |
| `nombre_comercial` | `text` | no | no |
| `ruc` | `text` | no | sí |
| `slug` | `citext` | no | sí |
| `estado` | `enum:estado_negocio` | no | no |
| `plan_id` | `bigint` | sí | no |
| `correo` | `citext` | sí | no |
| `telefono` | `text` | sí | no |
| `ruta_logo` | `text` | sí | no |
| `promedio_calificacion` | `numeric(3` | no | no |
| `aprobado_at` | `timestamptz` | sí | no |

## `business.miembros_negocio`

- Propósito: Usuarios del negocio y su rol
- Tenant: sí
- Retención: permanente
- Notas: Unico (negocio_id, usuario_id)

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `usuario_id` | `bigint` | no | no |
| `rol` | `text` | no | no |
| `invitado_at` | `timestamptz` | sí | no |
| `aceptado_at` | `timestamptz` | sí | no |

## `business.documentos_negocio`

- Propósito: Documentos de afiliacion
- Tenant: sí
- Retención: mientras dure la relacion + 5 anos
- Notas: Archivo cifrado; estado de verificacion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `clase` | `text` | no | no |
| `ruta_archivo` | `text` | no | no |
| `estado` | `enum:estado_documento` | no | no |
| `revisado_por` | `bigint` | sí | no |
| `expira_at` | `timestamptz` | sí | no |

## `business.horarios_negocio`

- Propósito: Horarios de atencion
- Tenant: sí
- Retención: permanente
- Notas: Exclusion de solapamiento por dia

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `dia_semana` | `smallint` | no | no |
| `abre_at` | `time` | no | no |
| `cierra_at` | `time` | no | no |

## `business.sucursales`

- Propósito: Sucursales del negocio
- Tenant: sí
- Retención: 5 anos
- Notas: Limite por plan aplicado en servicio

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `nombre` | `text` | no | no |
| `direccion_id` | `bigint` | sí | no |
| `es_principal` | `boolean` | no | no |
| `estado` | `enum:estado_negocio` | no | no |

## `catalog.categorias`

- Propósito: Arbol de categorias del catalogo
- Tenant: sí
- Retención: permanente
- Notas: padre_id self-FK; slug unico por tenant

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `padre_id` | `bigint` | sí | no |
| `nombre` | `text` | no | no |
| `slug` | `citext` | no | sí |
| `orden` | `smallint` | no | no |
| `estado` | `text` | no | no |

## `catalog.servicios`

- Propósito: Catalogo de servicios que ofrece Servicio Express Thimpson (mandado, delivery, encomienda, viaje expreso, transporte, acarreo, mudanza)
- Tenant: no (catálogo global)
- Retención: permanente
- Notas: Catalogo global de la plataforma; precio base y por parada en centavos; activo controla disponibilidad

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `codigo` | `text` | no | sí |
| `nombre` | `text` | no | no |
| `tipo_servicio` | `enum:tipo_servicio` | no | no |
| `descripcion` | `text` | sí | no |
| `precio_base_centavos` | `bigint` | no | no |
| `precio_parada_centavos` | `bigint` | no | no |
| `moneda` | `char(3)` | no | no |
| `activo` | `boolean` | no | no |
| `orden` | `smallint` | no | no |

## `catalog.productos`

- Propósito: Producto del marketplace
- Tenant: sí
- Retención: 5 anos
- Notas: stock CHECK >= 0; vector_busqueda tsvector

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `categoria_id` | `bigint` | sí | no |
| `nombre` | `text` | no | no |
| `slug` | `citext` | no | no |
| `sku` | `text` | sí | no |
| `descripcion` | `text` | sí | no |
| `precio_centavos` | `bigint` | no | no |
| `moneda` | `char(3)` | no | no |
| `stock` | `integer` | no | no |
| `estado` | `text` | no | no |
| `imagenes` | `jsonb` | no | no |
| `vector_busqueda` | `tsvector` | sí | no |

## `catalog.variantes_producto`

- Propósito: Variantes y precios
- Tenant: sí
- Retención: 5 anos
- Notas: SKU unico por negocio

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `producto_id` | `bigint` | no | no |
| `sku` | `text` | no | no |
| `nombre` | `text` | no | no |
| `precio_centavos` | `bigint` | no | no |
| `atributos` | `jsonb` | no | no |

## `catalog.niveles_stock`

- Propósito: Stock por variante y sucursal
- Tenant: sí
- Retención: 5 anos
- Notas: CHECK >= 0; actualizacion transaccional con bloqueo

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `variante_id` | `bigint` | no | no |
| `sucursal_id` | `bigint` | no | no |
| `cantidad` | `integer` | no | no |
| `cantidad_minima` | `integer` | no | no |

## `catalog.movimientos_inventario`

- Propósito: Kardex de inventario inmutable
- Tenant: sí
- Retención: 5 anos
- Notas: Solo INSERT; tipo entrada/salida/ajuste

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `variante_id` | `bigint` | no | no |
| `tipo` | `text` | no | no |
| `cantidad` | `integer` | no | no |
| `motivo` | `text` | sí | no |
| `referencia` | `text` | sí | no |
| `creado_por` | `bigint` | sí | no |

## `catalog.promociones`

- Propósito: Promociones con vigencia y tope de uso
- Tenant: sí
- Retención: 3 anos
- Notas: Vigencia y tope de uso

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `codigo` | `text` | sí | no |
| `clase` | `text` | no | no |
| `valor_centavos` | `bigint` | sí | no |
| `porcentaje` | `smallint` | sí | no |
| `inicia_at` | `timestamptz` | no | no |
| `termina_at` | `timestamptz` | no | no |
| `canjes_maximos` | `integer` | sí | no |

## `catalog.canjes_promocion`

- Propósito: Usos de promocion
- Tenant: sí
- Retención: 3 anos
- Notas: Unico por (pedido_id, promocion_id)

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `promocion_id` | `bigint` | no | no |
| `pedido_id` | `bigint` | no | no |
| `descuento_centavos` | `bigint` | no | no |

## `analytics.ventas_diarias`

- Propósito: Agregado diario de ventas
- Tenant: sí
- Retención: 3 anos
- Notas: Vista materializada refrescada por scheduler

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `dia` | `date` | no | no |
| `negocio_id` | `bigint` | no | no |
| `conteo_pedidos` | `integer` | no | no |
| `bruto_centavos` | `bigint` | no | no |
| `comision_centavos` | `bigint` | no | no |

## `cms.paginas_cms`

- Propósito: Paginas y metadatos SEO
- Tenant: sí
- Retención: permanente
- Notas: Slug unico; estado; metadatos SEO

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `slug` | `citext` | no | sí |
| `titulo` | `text` | no | no |
| `meta_descripcion` | `text` | sí | no |
| `estado` | `enum:estado_contenido` | no | no |
| `publicado_at` | `timestamptz` | sí | no |

## `cms.bloques_cms`

- Propósito: Contenido versionado por bloque
- Tenant: sí
- Retención: permanente
- Notas: Slug, tipo, carga_util JSON, estado

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pagina_id` | `bigint` | sí | no |
| `slug` | `citext` | no | no |
| `tipo` | `text` | no | no |
| `carga_util` | `jsonb` | no | no |
| `estado` | `enum:estado_contenido` | no | no |
| `version` | `integer` | no | no |

## `cms.versiones_bloque_cms`

- Propósito: Historial de versiones de bloque
- Tenant: sí
- Retención: 2 anos
- Notas: Restauracion por version

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `bloque_id` | `bigint` | no | no |
| `version` | `integer` | no | no |
| `carga_util` | `jsonb` | no | no |
| `creado_por` | `bigint` | sí | no |

## `cms.programaciones_cms`

- Propósito: Programacion de contenido por fechas
- Tenant: sí
- Retención: permanente
- Notas: EXCLUDE para evitar solapamientos por bloque

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `bloque_id` | `bigint` | no | no |
| `inicia_at` | `timestamptz` | no | no |
| `termina_at` | `timestamptz` | sí | no |
| `audiencia` | `text` | no | no |
| `estado` | `enum:estado_contenido` | no | no |

## `cms.plantillas_formulario`

- Propósito: Plantilla de formulario
- Tenant: sí
- Retención: permanente
- Notas: Slug y version de esquema

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `slug` | `citext` | no | sí |
| `nombre` | `text` | no | no |
| `version` | `integer` | no | no |
| `estado` | `enum:estado_contenido` | no | no |

## `cms.campos_formulario`

- Propósito: Campos y validaciones del formulario
- Tenant: sí
- Retención: permanente
- Notas: Orden, condicionales y obligatoriedad

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `plantilla_id` | `bigint` | no | no |
| `clave` | `text` | no | no |
| `tipo` | `text` | no | no |
| `etiqueta` | `text` | no | no |
| `obligatorio` | `boolean` | no | no |
| `posicion` | `smallint` | no | no |
| `reglas` | `jsonb` | no | no |

## `cms.envios_formulario`

- Propósito: Envios de formularios
- Tenant: sí
- Retención: 2 anos
- Notas: Estado, origen y asignacion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `plantilla_id` | `bigint` | no | no |
| `estado` | `text` | no | no |
| `origen` | `text` | sí | no |
| `hash_ip` | `text` | sí | no |
| `asignado_a` | `bigint` | sí | no |

## `cms.valores_envio_formulario`

- Propósito: Respuestas tipadas por campo
- Tenant: sí
- Retención: 2 anos
- Notas: Una fila por campo

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `envio_id` | `bigint` | no | no |
| `campo_id` | `bigint` | no | no |
| `valor` | `text` | sí | no |

## `core.consentimientos`

- Propósito: Consentimientos de politicas
- Tenant: sí
- Retención: mientras haya base legal + 5 anos
- Notas: Version de politica y fecha

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | no | no |
| `version_politica` | `text` | no | no |
| `aceptado_at` | `timestamptz` | no | no |
| `ip` | `inet` | sí | no |

## `orders.pedidos`

- Propósito: Solicitud de servicio o pedido
- Tenant: sí
- Retención: 5 anos
- Notas: Particionada por created_at; estado enum; totales en centavos

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `cliente_id` | `bigint` | no | no |
| `negocio_id` | `bigint` | sí | no |
| `tipo_servicio` | `enum:tipo_servicio` | no | no |
| `servicio_id` | `bigint` | sí | no |
| `estado` | `enum:estado_pedido` | no | no |
| `direccion_origen_id` | `bigint` | sí | no |
| `direccion_destino_id` | `bigint` | sí | no |
| `tipo_vehiculo` | `enum:tipo_vehiculo` | sí | no |
| `pasajeros` | `smallint` | sí | no |
| `notas` | `text` | sí | no |
| `precio_centavos` | `bigint` | no | no |
| `propina_centavos` | `bigint` | no | no |
| `moneda` | `char(3)` | no | no |
| `programado_at` | `timestamptz` | sí | no |
| `aceptado_at` | `timestamptz` | sí | no |
| `recogido_at` | `timestamptz` | sí | no |
| `entregado_at` | `timestamptz` | sí | no |
| `cancelado_at` | `timestamptz` | sí | no |
| `motivo_cancelacion` | `text` | sí | no |
| `calificacion` | `smallint` | sí | no |
| `created_at` | `timestamptz` | no | no |

## `orders.paradas_pedido`

- Propósito: Paradas origen/destino de la orden
- Tenant: sí
- Retención: 5 anos
- Notas: Orden secuencial unico por orden; geom geography(Point,4326)

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `secuencia` | `smallint` | no | no |
| `clase` | `text` | no | no |
| `direccion_id` | `bigint` | sí | no |
| `geom` | `geography(Point,4326)` | sí | no |
| `notas` | `text` | sí | no |
| `completado_at` | `timestamptz` | sí | no |

## `orders.direcciones`

- Propósito: Direcciones guardadas del cliente
- Tenant: sí
- Retención: mientras la cuenta exista
- Notas: Maximo configurable por usuario; geom para ruteo

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | no | no |
| `etiqueta` | `text` | sí | no |
| `linea1` | `text` | no | no |
| `referencia` | `text` | sí | no |
| `municipio_id` | `bigint` | sí | no |
| `latitud` | `numeric(9` | sí | no |
| `longitud` | `numeric(9` | sí | no |
| `geom` | `geography(Point,4326)` | sí | no |

## `orders.carritos`

- Propósito: Carrito de compra del marketplace
- Tenant: sí
- Retención: 7 dias tras ultima actividad
- Notas: Expira a los 7 dias

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | sí | no |
| `token_sesion` | `text` | sí | sí |
| `negocio_id` | `bigint` | no | no |
| `expira_at` | `timestamptz` | no | no |

## `orders.items_carrito`

- Propósito: Lineas del carrito
- Tenant: sí
- Retención: 7 dias
- Notas: Precio referencial; el precio se congela al confirmar

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `carrito_id` | `bigint` | no | no |
| `variante_id` | `bigint` | no | no |
| `cantidad` | `integer` | no | no |
| `precio_unitario_centavos` | `bigint` | no | no |

## `orders.items_pedido`

- Propósito: Lineas del pedido con precio congelado
- Tenant: sí
- Retención: 5 anos
- Notas: Guarda precio unitario y total del momento de compra

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `variante_id` | `bigint` | sí | no |
| `nombre` | `text` | no | no |
| `cantidad` | `integer` | no | no |
| `precio_unitario_centavos` | `bigint` | no | no |
| `total_centavos` | `bigint` | no | no |

## `orders.historial_estado_pedido`

- Propósito: Historial inmutable de transiciones de estado
- Tenant: sí
- Retención: 5 anos
- Notas: Solo INSERT; estado_anterior/estado_nuevo/actor

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `estado_anterior` | `text` | sí | no |
| `estado_nuevo` | `text` | no | no |
| `actor_id` | `bigint` | sí | no |
| `motivo` | `text` | sí | no |

## `orders.pagos`

- Propósito: Pagos y estados del pedido
- Tenant: sí
- Retención: 5 anos
- Notas: Idempotente por referencia externa

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `proveedor` | `text` | no | no |
| `referencia_externa` | `text` | no | sí |
| `estado` | `enum:estado_pago` | no | no |
| `monto_centavos` | `bigint` | no | no |
| `moneda` | `char(3)` | no | no |
| `capturado_at` | `timestamptz` | sí | no |

## `orders.pedidos_entrega`

- Propósito: Vinculo entre pedido de marketplace y orden logistica
- Tenant: sí
- Retención: 5 anos
- Notas: Unico por pedido

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `pedido_logistico_id` | `bigint` | no | no |
| `distancia_m` | `integer` | sí | no |
| `tarifa_centavos` | `bigint` | no | no |

## `orders.resenas`

- Propósito: Resenas verificadas
- Tenant: sí
- Retención: 5 anos
- Notas: Solo tras entrega; una por pedido

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `autor_id` | `bigint` | no | no |
| `sujeto_id` | `bigint` | sí | no |
| `calificacion` | `smallint` | no | no |
| `comentario` | `text` | sí | no |
| `estado` | `text` | no | no |

## `orders.asignaciones_pedido`

- Propósito: Asignaciones, ofertas y rechazos
- Tenant: sí
- Retención: 2 anos
- Notas: Oferta, aceptacion, rechazo y motivo

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `conductor_id` | `bigint` | no | no |
| `estado` | `enum:estado_oferta_despacho` | no | no |
| `ofrecido_at` | `timestamptz` | no | no |
| `respondido_at` | `timestamptz` | sí | no |
| `motivo_rechazo` | `text` | sí | no |

## `orders.pruebas_pedido`

- Propósito: Evidencia de entrega
- Tenant: sí
- Retención: 5 anos
- Notas: Tipo, archivo y hash de integridad

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `clase` | `text` | no | no |
| `ruta_archivo` | `text` | no | no |
| `hash_archivo` | `text` | no | no |
| `capturado_at` | `timestamptz` | no | no |

## `fleet.ubicaciones_conductor`

- Propósito: Ultima posicion y traza del rider
- Tenant: sí
- Retención: 90 dias
- Notas: Particionada por dia; indice GiST; solo se comparte con el cliente mientras la orden esta activa

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `conductor_id` | `bigint` | no | no |
| `pedido_id` | `bigint` | sí | no |
| `latitud` | `numeric(9` | no | no |
| `longitud` | `numeric(9` | no | no |
| `geom` | `geography(Point,4326)` | no | no |
| `precision_m` | `numeric(6` | sí | no |
| `velocidad_mps` | `numeric(6` | sí | no |
| `rumbo_deg` | `smallint` | sí | no |
| `bateria_pct` | `smallint` | sí | no |
| `registrado_at` | `timestamptz` | no | no |

## `fleet.turnos_conductor`

- Propósito: Turnos de trabajo del rider
- Tenant: sí
- Retención: 2 anos
- Notas: Inicio, fin, ubicacion y duracion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `conductor_id` | `bigint` | no | no |
| `estado` | `enum:estado_turno` | no | no |
| `iniciado_at` | `timestamptz` | no | no |
| `terminado_at` | `timestamptz` | sí | no |
| `geom_origen` | `geography(Point,4326)` | sí | no |

## `fleet.ganancias_conductor`

- Propósito: Ganancias por orden
- Tenant: sí
- Retención: 5 anos
- Notas: Monto en centavos; estado de liquidacion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `conductor_id` | `bigint` | no | no |
| `pedido_id` | `bigint` | no | no |
| `monto_centavos` | `bigint` | no | no |
| `propina_centavos` | `bigint` | no | no |
| `depreciacion_centavos` | `bigint` | no | no |
| `estado_liquidacion` | `text` | no | no |
| `liquidado_at` | `timestamptz` | sí | no |

## `fleet.liquidaciones_conductor`

- Propósito: Cierre de caja y liquidacion del conductor o socioconductor
- Tenant: sí
- Retención: 5 anos
- Notas: Umbral 3000 C$ (o equivalente USD); conciliacion esperado vs entregado; bloqueo de turnos si hay diferencia

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `conductor_id` | `bigint` | no | no |
| `monto_esperado_centavos` | `bigint` | no | no |
| `monto_entregado_centavos` | `bigint` | no | no |
| `diferencia_centavos` | `bigint` | no | no |
| `moneda` | `char(3)` | no | no |
| `tasa_cambio_usd_nio` | `numeric(12` | sí | no |
| `estado` | `enum:estado_liquidacion_caja` | no | no |
| `reportado_at` | `timestamptz` | sí | no |
| `verificado_por_id` | `bigint` | sí | no |
| `evidencia_ruta` | `text` | sí | no |
| `liquidado_at` | `timestamptz` | sí | no |

## `fleet.tasas_depreciacion_medio`

- Propósito: Tasa de depreciacion aplicada a medios de socioconductores
- Tenant: sí
- Retención: permanente
- Notas: Tipo de medio, tasa por km o por turno; revision trimestral (ADR-027)

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `tipo_medio` | `text` | no | no |
| `tasa_por_km_centavos` | `bigint` | no | no |
| `tasa_por_turno_centavos` | `bigint` | no | no |
| `vigente_desde_at` | `timestamptz` | no | no |
| `vigente_hasta_at` | `timestamptz` | sí | no |
| `aprobado_por_id` | `bigint` | sí | no |

## `fleet.penalizaciones_conductor`

- Propósito: Penalizaciones y apelaciones
- Tenant: sí
- Retención: 3 anos
- Notas: Motivo, monto y estado de apelacion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `conductor_id` | `bigint` | no | no |
| `pedido_id` | `bigint` | sí | no |
| `motivo` | `text` | no | no |
| `monto_centavos` | `bigint` | no | no |
| `apelado_at` | `timestamptz` | sí | no |
| `resolucion` | `text` | sí | no |

## `billing.comisiones`

- Propósito: Comision por pedido segun plan
- Tenant: sí
- Retención: 5 anos
- Notas: Porcentaje congelado al momento del pedido

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `negocio_id` | `bigint` | sí | no |
| `porcentaje` | `numeric(5` | no | no |
| `monto_centavos` | `bigint` | no | no |
| `liquidado_at` | `timestamptz` | sí | no |

## `billing.liquidaciones_negocio`

- Propósito: Liquidacion de comisiones del negocio afiliado
- Tenant: sí
- Retención: 5 anos
- Notas: Periodo de liquidacion; conciliacion esperado vs entregado

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `periodo_inicio_at` | `timestamptz` | no | no |
| `periodo_fin_at` | `timestamptz` | no | no |
| `monto_esperado_centavos` | `bigint` | no | no |
| `monto_entregado_centavos` | `bigint` | no | no |
| `diferencia_centavos` | `bigint` | no | no |
| `moneda` | `char(3)` | no | no |
| `tasa_cambio_usd_nio` | `numeric(12` | sí | no |
| `estado` | `enum:estado_liquidacion_caja` | no | no |
| `reportado_at` | `timestamptz` | sí | no |
| `verificado_por_id` | `bigint` | sí | no |
| `liquidado_at` | `timestamptz` | sí | no |

## `billing.tasas_cambio`

- Propósito: Tasa de cambio USD/NIO usada en liquidaciones
- Tenant: sí
- Retención: permanente
- Notas: Modo dinamico (consulta diaria a las 00:00) o fijo por superadmin; histórico

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `valor` | `numeric(12` | no | no |
| `fuente` | `text` | no | no |
| `modo` | `text` | no | no |
| `vigente_desde_at` | `timestamptz` | no | no |
| `fijado_por_id` | `bigint` | sí | no |

## `auction.subastas`

- Propósito: Subasta y su estado
- Tenant: sí
- Retención: 5 anos
- Notas: Indice (estado, termina_at); precio base en centavos

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `lote_id` | `bigint` | no | no |
| `estado` | `enum:estado_subasta` | no | no |
| `base_centavos` | `bigint` | no | no |
| `incremento_minimo_centavos` | `bigint` | no | no |
| `inicia_at` | `timestamptz` | no | no |
| `termina_at` | `timestamptz` | no | no |
| `moneda` | `char(3)` | no | no |

## `auction.lotes_subasta`

- Propósito: Articulo subastado y su evidencia
- Tenant: sí
- Retención: 5 anos
- Notas: Fotos, categoria y condicion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `vendedor_id` | `bigint` | no | no |
| `titulo` | `text` | no | no |
| `descripcion` | `text` | no | no |
| `categoria` | `text` | sí | no |
| `condicion` | `text` | sí | no |
| `fotos` | `jsonb` | no | no |

## `auction.pujas_subasta`

- Propósito: Pujas inmutables
- Tenant: sí
- Retención: 5 anos
- Notas: Solo INSERT; indice (subasta_id, monto_centavos DESC); CHECK monto > base

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `subasta_id` | `bigint` | no | no |
| `postor_id` | `bigint` | no | no |
| `monto_centavos` | `bigint` | no | no |
| `moneda` | `char(3)` | no | no |
| `estado` | `enum:estado_puja` | no | no |
| `realizado_at` | `timestamptz` | no | no |
| `retirado_at` | `timestamptz` | sí | no |
| `motivo_retiro` | `text` | sí | no |

## `auction.cierres_subasta`

- Propósito: Resultado del cierre
- Tenant: sí
- Retención: 5 anos
- Notas: Unico por subasta; idempotente

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `subasta_id` | `bigint` | no | sí |
| `ganador_id` | `bigint` | sí | no |
| `puja_ganadora_id` | `bigint` | sí | no |
| `cerrado_at` | `timestamptz` | no | no |

## `auction.republicaciones_subasta`

- Propósito: Republicaciones con descuento
- Tenant: sí
- Retención: 5 anos
- Notas: Maximo 2; guarda precio base original

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `subasta_id` | `bigint` | no | no |
| `base_original_centavos` | `bigint` | no | no |
| `nueva_base_centavos` | `bigint` | no | no |
| `intento` | `smallint` | no | no |

## `auction.acciones_moderacion`

- Propósito: Aprobaciones y rechazos de subastas
- Tenant: sí
- Retención: 5 anos
- Notas: Motivo obligatorio

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `subasta_id` | `bigint` | no | no |
| `moderador_id` | `bigint` | no | no |
| `accion` | `text` | no | no |
| `motivo` | `text` | no | no |

## `chat.mensajes_chat`

- Propósito: Mensajes y metadatos de la conversacion
- Tenant: sí
- Retención: 2 anos
- Notas: Rol, tokens y herramienta usada; sin PII en texto de log

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `sesion_id` | `bigint` | no | no |
| `rol` | `text` | no | no |
| `contenido` | `text` | no | no |
| `tokens_entrada` | `integer` | sí | no |
| `tokens_salida` | `integer` | sí | no |
| `herramienta_usada` | `text` | sí | no |

## `chat.intenciones_chat`

- Propósito: Intenciones detectadas por el modelo
- Tenant: sí
- Retención: 1 ano
- Notas: Confianza y resultado

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `sesion_id` | `bigint` | no | no |
| `intencion` | `text` | no | no |
| `confianza` | `numeric(4` | no | no |
| `resuelto` | `boolean` | no | no |

## `chat.transferencias_chat`

- Propósito: Escalamientos a humano
- Tenant: sí
- Retención: 2 anos
- Notas: Motivo, agente y tiempos

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `sesion_id` | `bigint` | no | no |
| `motivo` | `text` | no | no |
| `agente_id` | `bigint` | sí | no |
| `solicitado_at` | `timestamptz` | no | no |
| `tomado_at` | `timestamptz` | sí | no |

## `chat.metricas_conversacion`

- Propósito: Embudo de conversion del chatbot
- Tenant: sí
- Retención: 1 ano
- Notas: Inicio, servicio elegido y solicitud creada

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `sesion_id` | `bigint` | no | no |
| `etapa` | `text` | no | no |
| `servicio_seleccionado` | `text` | sí | no |
| `solicitud_creada` | `boolean` | no | no |

## `chat.eventos_webhook_wa`

- Propósito: Eventos crudos de Meta
- Tenant: sí
- Retención: 90 dias
- Notas: Unico por id de mensaje; reintentos idempotentes

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `wa_message_id` | `text` | no | sí |
| `tipo_evento` | `text` | no | no |
| `carga_util` | `jsonb` | no | no |
| `procesado_at` | `timestamptz` | sí | no |

## `chat.plantillas_wa`

- Propósito: Plantillas aprobadas por Meta
- Tenant: sí
- Retención: permanente
- Notas: Estado y version de plantilla

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `nombre` | `text` | no | no |
| `idioma` | `text` | no | no |
| `estado` | `text` | no | no |
| `version` | `integer` | no | no |

## `chat.consentimientos_wa`

- Propósito: Consentimiento y opt-out de WhatsApp
- Tenant: sí
- Retención: mientras exista base legal
- Notas: Fecha, origen y estado

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `wa_id` | `text` | no | no |
| `acepta_mensajes` | `boolean` | no | no |
| `origen` | `text` | sí | no |
| `registrado_at` | `timestamptz` | no | no |

## `chat.mensajes_salientes`

- Propósito: Cola de salida hacia Meta
- Tenant: sí
- Retención: 90 dias
- Notas: Estado, intentos y error

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `wa_id` | `text` | no | no |
| `nombre_plantilla` | `text` | sí | no |
| `carga_util` | `jsonb` | no | no |
| `estado` | `enum:estado_notificacion` | no | no |
| `intentos` | `smallint` | no | no |
| `error` | `text` | sí | no |

## `dispatch.reglas_despacho`

- Propósito: Pesos y umbrales del motor
- Tenant: sí
- Retención: 5 anos
- Notas: Versionado; cambios auditados

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `version` | `integer` | no | no |
| `pesos` | `jsonb` | no | no |
| `distancia_max_m` | `integer` | no | no |
| `max_pedidos_activos` | `smallint` | no | no |
| `activo` | `boolean` | no | no |

## `dispatch.candidatos_despacho`

- Propósito: Candidatos evaluados por el motor
- Tenant: sí
- Retención: 90 dias
- Notas: Distancia, carga y puntaje por orden

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `conductor_id` | `bigint` | no | no |
| `distancia_m` | `integer` | no | no |
| `pedidos_activos` | `smallint` | no | no |
| `puntaje` | `numeric(8` | no | no |
| `caracteristicas` | `jsonb` | no | no |

## `dispatch.ofertas_despacho`

- Propósito: Ofertas emitidas al rider
- Tenant: sí
- Retención: 1 ano
- Notas: Estado y expiracion; auditoria de asignacion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `pedido_id` | `bigint` | no | no |
| `conductor_id` | `bigint` | no | no |
| `estado` | `enum:estado_oferta_despacho` | no | no |
| `puntaje` | `numeric(8` | sí | no |
| `ofrecido_at` | `timestamptz` | no | no |
| `expira_at` | `timestamptz` | no | no |
| `respondido_at` | `timestamptz` | sí | no |

## `notifications.notificaciones`

- Propósito: Notificaciones generadas
- Tenant: sí
- Retención: 1 ano
- Notas: Estado, canal e intentos

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | no | no |
| `tipo` | `text` | no | no |
| `canal` | `text` | no | no |
| `estado` | `enum:estado_notificacion` | no | no |
| `carga_util` | `jsonb` | no | no |
| `leido_at` | `timestamptz` | sí | no |

## `notifications.preferencias_notificacion`

- Propósito: Preferencias por usuario y tipo
- Tenant: sí
- Retención: mientras la cuenta exista
- Notas: Unico (usuario_id, tipo, canal)

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | no | no |
| `tipo` | `text` | no | no |
| `canal` | `text` | no | no |
| `habilitado` | `boolean` | no | no |

## `notifications.tokens_push`

- Propósito: Tokens de dispositivo para push
- Tenant: sí
- Retención: 180 dias
- Notas: Plataforma y limpieza en error

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `usuario_id` | `bigint` | no | no |
| `token` | `text` | no | sí |
| `plataforma` | `text` | no | no |
| `invalidado_at` | `timestamptz` | sí | no |

## `notifications.entregas_notificacion`

- Propósito: Intentos de envio por proveedor
- Tenant: sí
- Retención: 90 dias
- Notas: Proveedor, codigo y latencia

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `notificacion_id` | `bigint` | no | no |
| `proveedor` | `text` | no | no |
| `codigo_respuesta` | `text` | sí | no |
| `latencia_ms` | `integer` | sí | no |

## `core.suscripciones_canal`

- Propósito: Suscripciones a canales de tiempo real
- Tenant: sí
- Retención: 30 dias
- Notas: Autorizacion de canal por usuario y conexion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `canal` | `text` | no | no |
| `usuario_id` | `bigint` | no | no |
| `socket_id` | `text` | sí | no |
| `revocado_at` | `timestamptz` | sí | no |

## `billing.planes`

- Propósito: Planes Free, Pro, Premium y Gold
- Tenant: no (catálogo global)
- Retención: permanente
- Notas: Catalogo global; precios en centavos

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `codigo` | `text` | no | sí |
| `nombre` | `text` | no | no |
| `precio_centavos` | `bigint` | no | no |
| `moneda` | `char(3)` | no | no |
| `intervalo` | `text` | no | no |
| `activo` | `boolean` | no | no |

## `billing.caracteristicas_plan`

- Propósito: Features y limites por plan
- Tenant: no (catálogo global)
- Retención: permanente
- Notas: Limite numerico o booleano

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `plan_id` | `bigint` | no | no |
| `caracteristica` | `text` | no | no |
| `valor_limite` | `bigint` | sí | no |
| `habilitado` | `boolean` | no | no |

## `billing.suscripciones`

- Propósito: Suscripcion del negocio
- Tenant: sí
- Retención: 5 anos
- Notas: Estado, ciclo y fechas; una activa por negocio

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `plan_id` | `bigint` | no | no |
| `estado` | `enum:estado_suscripcion` | no | no |
| `inicio_periodo_actual` | `timestamptz` | no | no |
| `fin_periodo_actual` | `timestamptz` | no | no |
| `cancelado_at` | `timestamptz` | sí | no |

## `billing.facturas`

- Propósito: Documento fiscal
- Tenant: sí
- Retención: 5 anos
- Notas: Serie + correlativo unico por tenant; totales en centavos

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `serie` | `text` | no | no |
| `numero` | `text` | no | no |
| `estado` | `enum:estado_factura` | no | no |
| `subtotal_centavos` | `bigint` | no | no |
| `impuesto_centavos` | `bigint` | no | no |
| `total_centavos` | `bigint` | no | no |
| `emitido_at` | `timestamptz` | sí | no |
| `vence_at` | `timestamptz` | sí | no |
| `pagado_at` | `timestamptz` | sí | no |

## `billing.lineas_factura`

- Propósito: Lineas de factura
- Tenant: sí
- Retención: 5 anos
- Notas: Cantidad, precio e impuesto

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `factura_id` | `bigint` | no | no |
| `descripcion` | `text` | no | no |
| `cantidad` | `integer` | no | no |
| `precio_unitario_centavos` | `bigint` | no | no |
| `impuesto_centavos` | `bigint` | no | no |

## `billing.pagos`

- Propósito: Cobros y estados
- Tenant: sí
- Retención: 5 anos
- Notas: Proveedor, referencia y estado

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `factura_id` | `bigint` | sí | no |
| `proveedor` | `text` | no | no |
| `referencia_externa` | `text` | no | sí |
| `estado` | `enum:estado_pago` | no | no |
| `monto_centavos` | `bigint` | no | no |
| `capturado_at` | `timestamptz` | sí | no |

## `billing.metodos_pago`

- Propósito: Metodos guardados del negocio
- Tenant: sí
- Retención: hasta revocacion
- Notas: Solo token del proveedor; nunca datos crudos de tarjeta

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `negocio_id` | `bigint` | no | no |
| `proveedor` | `text` | no | no |
| `token_proveedor` | `text` | no | no |
| `marca` | `text` | sí | no |
| `ultimos4` | `char(4)` | sí | no |
| `expira_at` | `date` | sí | no |

## `billing.tasas_impuesto`

- Propósito: Impuestos por tipo y jurisdiccion
- Tenant: sí
- Retención: permanente
- Notas: Vigencia por fecha

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `codigo` | `text` | no | no |
| `tasa` | `numeric(5` | no | no |
| `jurisdiccion` | `text` | no | no |
| `vigente_desde` | `date` | no | no |
| `vigente_hasta` | `date` | sí | no |

## `qa.ejecuciones_prueba`

- Propósito: Ejecuciones de prueba
- Tenant: no (catálogo global)
- Retención: 1 ano
- Notas: Commit, resultado y duracion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `commit_sha` | `text` | no | no |
| `suite` | `text` | no | no |
| `resultado` | `text` | no | no |
| `duracion_ms` | `integer` | sí | no |
| `iniciado_at` | `timestamptz` | no | no |

## `qa.instantaneas_cobertura`

- Propósito: Cobertura por modulo y liberacion
- Tenant: no (catálogo global)
- Retención: 2 anos
- Notas: Por liberacion; piso 85%

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `liberacion` | `text` | no | no |
| `modulo` | `text` | no | no |
| `porcentaje` | `numeric(5` | no | no |

## `qa.reportes_estres`

- Propósito: Resultados de pruebas de estres
- Tenant: no (catálogo global)
- Retención: 2 anos
- Notas: Umbral y medicion real, nunca estimada

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `escenario` | `text` | no | no |
| `usuarios_concurrentes` | `integer` | no | no |
| `duracion_s` | `integer` | no | no |
| `p95_ms` | `integer` | sí | no |
| `tasa_error` | `numeric(5` | sí | no |
| `umbral_alcanzado` | `boolean` | no | no |

## `qa.registro_defectos`

- Propósito: Defectos y regresiones
- Tenant: no (catálogo global)
- Retención: 5 anos
- Notas: ID, severidad y estado; enlaza la prueba de regresion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `codigo` | `text` | no | sí |
| `severidad` | `enum:severidad_incidente` | no | no |
| `estado` | `text` | no | no |
| `prueba_regresion` | `text` | sí | no |

## `ops.despliegues`

- Propósito: Historial de despliegues
- Tenant: no (catálogo global)
- Retención: 2 anos
- Notas: Commit, entorno, resultado y duracion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `commit_sha` | `text` | no | no |
| `entorno` | `text` | no | no |
| `resultado` | `text` | no | no |
| `duracion_s` | `integer` | sí | no |
| `desplegado_at` | `timestamptz` | no | no |

## `ops.respaldos`

- Propósito: Respaldos y su verificacion
- Tenant: no (catálogo global)
- Retención: 1 ano
- Notas: Tipo, fecha y verificacion de restauracion

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `clase` | `text` | no | no |
| `tamano_bytes` | `bigint` | sí | no |
| `verificado_at` | `timestamptz` | sí | no |
| `ubicacion` | `text` | no | no |

## `ops.incidentes`

- Propósito: Incidentes operativos
- Tenant: no (catálogo global)
- Retención: 5 anos
- Notas: Severidad, duracion y causa raiz

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `severidad` | `enum:severidad_incidente` | no | no |
| `titulo` | `text` | no | no |
| `detectado_at` | `timestamptz` | no | no |
| `resuelto_at` | `timestamptz` | sí | no |
| `causa_raiz` | `text` | sí | no |
| `runbook_id` | `bigint` | sí | no |

## `ops.runbooks`

- Propósito: Runbooks enlazados a alertas
- Tenant: no (catálogo global)
- Retención: permanente
- Notas: Toda alerta apunta a un runbook

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `codigo` | `text` | no | sí |
| `titulo` | `text` | no | no |
| `probado_at` | `timestamptz` | sí | no |

## `ops.metricas_piloto`

- Propósito: Metricas diarias del piloto
- Tenant: sí
- Retención: 2 anos
- Notas: Por dia y por zona de Ocotal

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `dia` | `date` | no | no |
| `zona` | `text` | no | no |
| `conteo_pedidos` | `integer` | no | no |
| `conductores_activos` | `smallint` | no | no |
| `promedio_entrega_min` | `numeric(6` | sí | no |

## `ops.sesiones_capacitacion`

- Propósito: Capacitaciones al equipo y riders
- Tenant: sí
- Retención: 3 anos
- Notas: Asistentes y material

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `tema` | `text` | no | no |
| `retenido_at` | `timestamptz` | no | no |
| `asistentes` | `integer` | no | no |
| `ruta_material` | `text` | sí | no |

## `ops.lista_verificacion_lanzamiento`

- Propósito: Checklist de lanzamiento
- Tenant: sí
- Retención: 5 anos
- Notas: Item, responsable y estado

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `elemento` | `text` | no | no |
| `propietario` | `text` | no | no |
| `estado` | `text` | no | no |
| `completado_at` | `timestamptz` | sí | no |

## `core.clasificaciones_datos`

- Propósito: Clasificacion por campo
- Tenant: no (catálogo global)
- Retención: permanente
- Notas: Nivel y justificacion por columna

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `tabla` | `text` | no | no |
| `columna` | `text` | no | no |
| `nivel` | `enum:clasificacion_dato` | no | no |
| `justificacion` | `text` | no | no |

## `core.registros_consentimiento`

- Propósito: Registro detallado de consentimientos
- Tenant: sí
- Retención: mientras exista base legal + 5 anos
- Notas: Version de politica y fecha

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `sujeto_id` | `bigint` | no | no |
| `proposito` | `text` | no | no |
| `version_politica` | `text` | no | no |
| `otorgado` | `boolean` | no | no |
| `registrado_at` | `timestamptz` | no | no |

## `core.solicitudes_titular_datos`

- Propósito: Solicitudes del titular de los datos
- Tenant: sí
- Retención: 5 anos
- Notas: Tipo, estado y SLA de respuesta

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `sujeto_id` | `bigint` | no | no |
| `tipo` | `enum:tipo_solicitud` | no | no |
| `estado` | `enum:estado_solicitud` | no | no |
| `solicitado_at` | `timestamptz` | no | no |
| `vence_at` | `timestamptz` | sí | no |
| `resolucion` | `text` | sí | no |

## `core.registro_incidentes`

- Propósito: Incidentes de seguridad
- Tenant: no (catálogo global)
- Retención: 5 anos
- Notas: Severidad, causa raiz y lecciones

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `severidad` | `enum:severidad_incidente` | no | no |
| `categoria` | `text` | no | no |
| `descripcion` | `text` | no | no |
| `causa_raiz` | `text` | sí | no |
| `lecciones` | `text` | sí | no |
| `detectado_at` | `timestamptz` | no | no |
| `resuelto_at` | `timestamptz` | sí | no |

## `core.politicas_retencion`

- Propósito: Retencion por tipo de dato
- Tenant: no (catálogo global)
- Retención: permanente
- Notas: Plazo y accion al vencer

| Columna | Tipo | Nulable | Única |
|---|---|---|---|
| `tipo_dato` | `text` | no | sí |
| `dias_retencion` | `integer` | no | no |
| `accion` | `text` | no | no |
| `justificacion` | `text` | no | no |
