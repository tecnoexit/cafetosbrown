# CafetosBrown – Plataforma de membresías y adopción de cafetos

MVP comercial desarrollado en **Laravel 12 + Blade + MySQL/MariaDB** para gestionar
adopciones (membresías mensuales), compras definitivas, venta inmediata, pagos con
confirmación manual y certificados digitales PDF.

## Accesos de prueba (datos de demostración)

| Rol | URL | Credenciales |
|---|---|---|
| Administrador | `/ingresar` → `/admin` | `tecnoexit@gmail.com` / `gibran` (cambiar en producción) |
| Usuario demo | `/ingresar` | `demo@example.com` / `demo12345` |

Servidor de desarrollo: `php artisan serve` (o Apache/XAMPP apuntando a `/public`).

## Instalación local (XAMPP / PHP 8.2+)

1. `composer install`
2. Crear base de datos MySQL `cafetos` (ver `.env`).
3. Generar clave y preparar base:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

4. Levantar: `php artisan serve`

> La contraseña del admin inicial se toma de `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`).
> **Nota:** si ya cacheaste configuración (`php artisan config:cache`), limpiá la caché
> (`php artisan config:clear`) antes de re-seedear para que el nuevo valor de `.env` surta efecto.

## Hosting compartido (DEPLOY REAL — Hostinger)

**Estructura en producción** (dominio principal: `cafetosbrown.com.ar`):

```
~/domains/cafetosbrown.com.ar/
├── app/            ← Laravel completo (app, bootstrap, config, database, lang,
│                     resources, routes, storage, vendor, artisan, .env)
└── public_html/    ← docroot: index.php, .htaccess, images/, storage/ (symlink),
                      robots.txt, favicon.ico y carpetas de otros proyectos
                      (ej. 15luana)
```

> El sitio también responde si se accede vía `tecnoexit.io` mientras ese dominio
> siga dado de alta en el panel (ambos comparten docroot).

- `public_html/index.php` apunta a `__DIR__.'/../app/vendor/autoload.php'` y
  `__DIR__.'/../app/bootstrap/app.php'` (rutas ajustadas al estar la app fuera del docroot).
- `public_html/storage` es un symlink → `../app/storage/app/public`.
- **`.env` en `app/.env`**, permisos 600, `APP_ENV=production`, `APP_DEBUG=false`.
- Permisos: `chmod -R 755 app/storage app/bootstrap/cache`.

**`.htaccess` de producción** (en `public_html`): fuerza HTTPS en ambos dominios,
rutea a `index.php` y marca respuestas PHP como no-cacheables (evita 404/500
"pegados" en la caché de LiteSpeed). Copia de referencia:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteCond %{HTTP_HOST} ^(www\.)?(tecnoexit\.io|cafetosbrown\.com\.ar)$ [NC]
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
<IfModule mod_headers.c>
    <FilesMatch "\.php$">
        Header set Cache-Control "no-store, no-cache, must-revalidate, max-age=0, private"
        Header set Pragma "no-cache"
    </FilesMatch>
</IfModule>
```

**Dominios:** el sitio responde directamente en `cafetosbrown.com.ar` (con y sin
`www`) y en `tecnoexit.io` si ese dominio sigue dado de alta en el panel. Las URLs
se generan con el host de cada request, así que cada dominio navega "autónomo".
La sesión usa cookies por dominio (sesiones separadas, normal).

> **Cuidado:** si el panel deja de tener dado de alta `tecnoexit.io` pero su DNS
> sigue apuntando al hosting, los visitantes por ese dominio verán 403. En ese
> caso: re-agregarlo como dominio/alias en hPanel o dar de baja su DNS.

**Notas específicas de este hosting:**

- MySQL limita conexiones nuevas por segundo por cuenta (~20/s): `config/database.php`
  usa **`PDO::ATTR_PERSISTENT => true`** para reusar conexiones (obligatorio).
- No usar `php artisan route:cache` (provoca 404 intermitentes con LiteSpeed);
  `config:cache` y `view:cache` sí.
- Si tras un deploy alguna ruta da 404/500 "pegado": editar cualquier archivo de
  `public_html` (o esperar el TTL de LiteSpeed) para invalidar el estado del servidor.
- Backups previos a cambios: `tar -czf ~/backup_APP_$(date +%Y%m%d_%H%M).tar.gz app public_html`

1. Subir código (tar + scp) a `~/domains/tecnoexit.io/`, extraer a `app/`, copiar
   `public/` → `public_html/`, ajustar `index.php`.
2. `composer install --no-dev --optimize-autoloader`
3. `php artisan migrate --force --seed`
4. Symlink storage manual (ver arriba) y `config:cache && view:cache`.
5. Colas: `QUEUE_CONNECTION=sync` (no requiere worker).
6. Cambiar la contraseña del admin en el primer ingreso.

## Flujo comercial implementado

### A. Adopción (membresía mensual $3.000)

1. Registro/ingreso → catálogo → "Membresía Cafeto 60 días" → genera pedido.
2. Página de pago con CBU, alias, link/QR de Mercado Pago y **subida de comprobante**.
3. Admin confirma el pago → orden `paid`, membresía `active`, y se **asigna automáticamente
   una planta disponible** (con historial de estado).
4. Admin emite el **certificado PDF** (con QR de seguimiento) desde el pedido.
5. Renovación mensual: botón **Renovar membresía** en "Mi cuenta" → nueva orden → al confirmar
   el pago se extiende `next_due_at` un mes.

### B. Compra definitiva ($35.000 + envío $25.000 si corresponde)

1. Desde "Mi cuenta" sobre una membresía activa: **Comprar mi cafeto** → retiro o envío.
2. Pedido + solicitud de envío/retiro + pago pendiente → comprobante → admin confirma.
3. Planta pasa a `sold` (no vuelve al catálogo), membresía `ended_by_purchase`, certificado PDF.

### C. Venta inmediata (3 categorías placeholders editables)

Flujo de compra directa con entrega (retiro/envío), pago y confirmación admin.

## Panel administrativo

- **Dashboard:** métricas y últimos pagos pendientes.
- **Pagos:** listado, descarga de comprobante, confirmar/rechazar (nunca se marca pagado sin revisión).
- **Pedidos:** detalle, confirmar pago, gestionar envío/retiro (listo para retiro / enviado / entregado), emitir certificado PDF.
- **Plantas:** alta/edición individual, **importación CSV**, estado y URL de seguimiento.
- **Categorías / Productos:** precios, tipos (membresía o venta inmediata), stock.
- **Usuarios:** listado.
- **Configuración:** precios, datos bancarios, Mercado Pago, contacto, retiro y nota de precios (todo en DB, sin tocar código).

## Importación de plantas por CSV (Admin → Plantas)

- Separador: coma **o** punto y coma (autodetectado). Codificación: UTF-8 o ANSI.
- Cabeceras aceptadas (con o sin acentos): `code/código`, `name/nombre`, `variety/variedad`,
  `germination_date/germinación`, `description/descripción`, `tracking_url/url seguimiento`,
  `tracking_code`, `status/estado`.
- Columna obligatoria: `code`. Estados válidos: `available`, `assigned`, `sold`, `reserved`, `inactive`.
- Cada fila crea o actualiza la planta por `code` y genera su `qr_token` (QR → `/cafeto/{qr_token}`).

## Pendientes para producción

- Cargar **link fijo de Mercado Pago** y, si existen, los QR (transferencia/MP) en Admin → Configuración.
- Cargar la **URL de seguimiento** de cada planta cuando llegue el sistema externo
  (el QR del certificado apunta a esa URL; si no hay, a la ficha interna `/cafeto/{token}`).
- Cambiar la contraseña del admin.
- Confirmar alcance final de envío (configurable: `shipping_scope`).
- Fotografías reales por planta (`photo_url`) para el certificado.
