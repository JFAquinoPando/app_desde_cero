# Guia backend sugerida desde `ignorar/src`

Base tomada de estas pantallas del prototipo:

- `ignorar/src/app/App.tsx`
- `ignorar/src/app/components/screens/NewReportScreen.tsx`
- `ignorar/src/app/components/screens/MyReportsScreen.tsx`
- `ignorar/src/app/components/screens/DashboardScreen.tsx`
- `ignorar/src/app/components/screens/SuccessScreen.tsx`
- `ignorar/src/app/components/screens/SettingsScreen.tsx`

## Controladores API que si crearia

1. `AuthController`
Responsabilidad: login con Google/Apple, continuar como invitado y logout.

2. `ReportController`
Responsabilidad: crear denuncia, listar mis denuncias, listar denuncias cercanas, ver detalle y actualizar estado si luego agregas panel interno.

3. `ProfileController`
Responsabilidad: ver y actualizar perfil y preferencias del usuario.

4. `CategoryController`
Responsabilidad: listar categorias para el formulario de nueva denuncia.

## Controladores opcionales

1. `MunicipalityController`
Solo si vas a administrar municipalidades desde base de datos o detectar municipio por ubicacion.

2. `MunicipalAreaController`
Solo si vas a administrar las areas/dependencias que reciben denuncias.

## Modelos que usaria

### `User`

No crees este modelo desde cero. Ya existe `App\Models\User`; solo extiendelo.

| Columna | Tipo sugerido | Uso |
| --- | --- | --- |
| `id` | `id()` | ya existe |
| `name` | `string()` | ya existe |
| `email` | `string()->nullable()->unique()` | para social login y para permitir invitado |
| `password` | `string()->nullable()` | para no romper login social/invitado |
| `auth_provider` | `string()->default('email')` | `email`, `google`, `apple`, `guest` |
| `provider_id` | `string()->nullable()` | id externo del proveedor |
| `is_guest` | `boolean()->default(false)` | soporte para invitado |
| `avatar_url` | `string()->nullable()` | opcional |
| `language` | `string(10)->default('es')` | ajuste de idioma |
| `notifications_enabled` | `boolean()->default(true)` | toggle de notificaciones |
| `dark_mode_enabled` | `boolean()->default(false)` | toggle de modo oscuro |
| `last_login_at` | `timestamp()->nullable()` | auditoria basica |
| `created_at` | `timestamp` | ya existe |
| `updated_at` | `timestamp` | ya existe |

### `Category`

| Columna | Tipo sugerido | Uso |
| --- | --- | --- |
| `id` | `id()` | PK |
| `name` | `string()` | `Garbage`, `Pothole` |
| `slug` | `string()->unique()` | `garbage`, `pothole` |
| `icon` | `string()->nullable()` | nombre de icono |
| `color` | `string()->nullable()` | color del badge/pin |
| `is_active` | `boolean()->default(true)` | activar/desactivar |
| `sort_order` | `unsignedInteger()->default(0)` | orden en UI |
| `created_at` | `timestamp` | default |
| `updated_at` | `timestamp` | default |

### `Municipality`

| Columna | Tipo sugerido | Uso |
| --- | --- | --- |
| `id` | `id()` | PK |
| `name` | `string()` | por ejemplo `Asuncion` |
| `region_name` | `string()->nullable()` | por ejemplo `Central` |
| `country_code` | `char(2)->default('PY')` | pais |
| `boundary_geojson` | `longText()->nullable()` | opcional si detectaras municipio por coordenadas |
| `is_active` | `boolean()->default(true)` | activar/desactivar |
| `created_at` | `timestamp` | default |
| `updated_at` | `timestamp` | default |

### `MunicipalArea`

Representa dependencias como `denuncias`, `limpieza` u `obras`.

| Columna | Tipo sugerido | Uso |
| --- | --- | --- |
| `id` | `id()` | PK |
| `municipality_id` | `foreignId()->constrained()->cascadeOnDelete()` | municipio al que pertenece |
| `name` | `string()` | nombre visible |
| `slug` | `string()` | identificador corto |
| `email` | `string()` | correo destino |
| `is_active` | `boolean()->default(true)` | activar/desactivar |
| `created_at` | `timestamp` | default |
| `updated_at` | `timestamp` | default |

Sugerencia de indice unico: `unique(['municipality_id', 'slug'])`.

### `Report`

Este es el modelo principal del prototipo.

| Columna | Tipo sugerido | Uso |
| --- | --- | --- |
| `id` | `id()` | PK |
| `user_id` | `foreignId()->nullable()->constrained()->nullOnDelete()` | autor del reporte |
| `municipality_id` | `foreignId()->nullable()->constrained()->nullOnDelete()` | municipio detectado |
| `category_id` | `foreignId()->constrained()->restrictOnDelete()` | categoria elegida |
| `ticket` | `string()->unique()` | folio visible al usuario |
| `status` | `string()->default('pending')` | `pending`, `sent_to_municipality`, `resolved` |
| `address` | `string()` | direccion escrita por el usuario |
| `latitude` | `decimal(10, 7)->nullable()` | ubicacion para mapa |
| `longitude` | `decimal(10, 7)->nullable()` | ubicacion para mapa |
| `description` | `text()->nullable()` | detalle opcional |
| `photo_path` | `string()` | ruta o URL de la foto |
| `routed_at` | `timestamp()->nullable()` | cuando se envio a la municipalidad |
| `resolved_at` | `timestamp()->nullable()` | cuando se resolvio |
| `created_at` | `timestamp` | sirve como fecha del reporte |
| `updated_at` | `timestamp` | default |

### `ReportRoute`

Sirve para guardar a que correos o areas fue enviada cada denuncia. Esto sale directamente del flujo de `SuccessScreen`.

| Columna | Tipo sugerido | Uso |
| --- | --- | --- |
| `id` | `id()` | PK |
| `report_id` | `foreignId()->constrained()->cascadeOnDelete()` | reporte relacionado |
| `municipal_area_id` | `foreignId()->nullable()->constrained()->nullOnDelete()` | area que recibio |
| `recipient_email` | `string()` | correo final usado en el envio |
| `delivery_status` | `string()->default('pending')` | `pending`, `sent`, `failed` |
| `sent_at` | `timestamp()->nullable()` | fecha de envio |
| `error_message` | `text()->nullable()` | detalle si fallo |
| `created_at` | `timestamp` | default |
| `updated_at` | `timestamp` | default |

## Tabla pivote recomendada

### `category_municipal_area`

No necesita modelo al inicio, salvo que luego quieras logica propia.

| Columna | Tipo sugerido | Uso |
| --- | --- | --- |
| `category_id` | `foreignId()->constrained()->cascadeOnDelete()` | categoria |
| `municipal_area_id` | `foreignId()->constrained()->cascadeOnDelete()` | area destino |

Sugerencia de indice unico: `unique(['category_id', 'municipal_area_id'])`.

## Migraciones que crearia

1. `xxxx_xx_xx_xxxxxx_alter_users_table_for_auth_and_preferences`
Columnas: `auth_provider`, `provider_id`, `is_guest`, `avatar_url`, `language`, `notifications_enabled`, `dark_mode_enabled`, `last_login_at`.
Tambien ajustaria `email` a nullable y `password` a nullable si vas a soportar Google, Apple o invitado.

2. `xxxx_xx_xx_xxxxxx_create_categories_table`
Columnas: `id`, `name`, `slug`, `icon`, `color`, `is_active`, `sort_order`, timestamps.

3. `xxxx_xx_xx_xxxxxx_create_municipalities_table`
Columnas: `id`, `name`, `region_name`, `country_code`, `boundary_geojson`, `is_active`, timestamps.

4. `xxxx_xx_xx_xxxxxx_create_municipal_areas_table`
Columnas: `id`, `municipality_id`, `name`, `slug`, `email`, `is_active`, timestamps.

5. `xxxx_xx_xx_xxxxxx_create_category_municipal_area_table`
Columnas: `category_id`, `municipal_area_id`.

6. `xxxx_xx_xx_xxxxxx_create_reports_table`
Columnas: `id`, `user_id`, `municipality_id`, `category_id`, `ticket`, `status`, `address`, `latitude`, `longitude`, `description`, `photo_path`, `routed_at`, `resolved_at`, timestamps.

7. `xxxx_xx_xx_xxxxxx_create_report_routes_table`
Columnas: `id`, `report_id`, `municipal_area_id`, `recipient_email`, `delivery_status`, `sent_at`, `error_message`, timestamps.

## Minimo real para empezar ya

Si quieres arrancar sin sobrearmar el backend, lo minimo util es esto:

1. Extender `users` con auth social/invitado y preferencias.
2. Crear `categories`.
3. Crear `reports`.
4. Crear `municipalities`.
5. Crear `municipal_areas`.
6. Crear `report_routes`.

## Nota practica

Como el formulario actual solo permite una foto, por ahora dejaria `photo_path` dentro de `reports` y no crearia una tabla `report_media` todavia.
