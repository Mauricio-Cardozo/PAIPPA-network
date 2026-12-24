# Manual técnico · PAIPPA network

Cubre RNF-016: arquitectura, modelo de datos, instalación, configuración y despliegue.

> Versión 1.1 (01/12/2026). El despliegue de la sección 6 se probó en Railway, donde está la versión publicada, y antes en un hosting compartido (DonWeb).

## 1. Arquitectura

Aplicación web monolítica con el patrón MVC de Laravel. Las páginas se generan en el servidor con Blade; el mapa es la parte que pide datos en JSON.

| Capa | Tecnología |
|---|---|
| Backend | Laravel 13, PHP 8.3 o superior |
| Vistas | Blade, Tailwind CSS 3, Alpine.js, Vite |
| Datos | MySQL 8.4 con Eloquent; SQLite en memoria en las pruebas |
| Mapa | Leaflet y OpenStreetMap |
| Acceso | Laravel Breeze y middleware propios |
| Calidad | PHPUnit, Laravel Pint, GitHub Actions |

| Carpeta | Contenido |
|---|---|
| `routes/web.php`, `routes/auth.php` | Rutas web y de autenticación |
| `routes/console.php` | Tareas programadas |
| `app/Http/Controllers` | Controladores; los del panel, en `Admin/` |
| `app/Http/Requests` | Validación |
| `app/Http/Middleware` | Filtros propios |
| `app/Models` | Modelos, relaciones y scopes |
| `app/Enums` | Roles, unidades, tipo de feria, estado de oferta y origen de consulta |
| `app/Support` | `WhatsApp` (enlaces `wa.me`) y `ResumenVentas` (indicadores) |
| `resources/views`, `resources/js` | Vistas y JavaScript |
| `database/migrations`, `database/seeders` | Esquema y datos iniciales |
| `tests` | Pruebas |

### Recorrido de un pedido

Ejemplo, `GET /?categoria=2`: la ruta `catalogo` llama a `CatalogoController@index`; `CatalogoRequest` valida los filtros; `Oferta::publicadas()->filtrar()` arma la consulta; se cargan las relaciones con `with()`, se pagina de a 12, se registra la consulta del producto (HU15) y se devuelve la vista.

### Middleware

| Middleware | Dónde se aplica | Función |
|---|---|---|
| TrustProxies (de Laravel, `trustProxies` en `bootstrap/app.php`) | Global | Lee las cabeceras `X-Forwarded-For`, `X-Forwarded-Port` y `X-Forwarded-Proto` del proxy de Railway para saber que la visita es HTTPS. No confía en `X-Forwarded-Host`: si lo hiciera, un visitante podría cambiar el dominio de los enlaces, incluido el de recuperación de contraseña (PR #65) |
| `CabecerasSeguridad` | Todo el grupo `web` | Cabeceras de seguridad, HSTS por HTTPS y sin `X-Powered-By` |
| `UsuarioNoBloqueado` | Todo el grupo `web` | Cierra la sesión de un usuario bloqueado |
| `VerificarRol` (`rol:admin`) | Panel | Devuelve 403 si el rol no corresponde |
| `SinCache` (`sin-cache`) | Rutas privadas | Evita ver páginas privadas con el botón Atrás |

## 2. Rutas y roles

| Zona | Rutas | Quién entra |
|---|---|---|
| Pública | `/`, `/feriantes/{feriante}`, `/mapa`, `/mapa/puntos` | Cualquiera |
| Con sesión | `/profile`, `/contacto/whatsapp/{oferta}`, `/dashboard` (redirige según el rol) | Usuarios autenticados |
| Panel | `/admin`: categorías, productos, ferias, puntos de retiro, feriantes, ofertas, usuarios y estadísticas | Administrador |

La lista completa se obtiene con `php artisan route:list --except-vendor`.

Roles (`App\Enums\Rol`): `admin`, `comprador` y `feriante`. El registro público crea siempre compradores y `rol` no es asignable en masa. El rol `feriante` existe en los datos, pero todavía no tiene pantallas propias.

## 3. Modelo de datos

| Tabla | Contenido | Relaciones principales |
|---|---|---|
| `users` | Cuentas, rol y bloqueo | `bloqueado_por` apunta a `users` |
| `ferias` | Ferias fijas e itinerantes | Tiene puntos de retiro y feriantes |
| `puntos_retiro` | Lugar, horario y coordenadas | Pertenece a una feria |
| `feriantes` | Productores, autorización de WhatsApp y validación | Una feria; cuenta opcional |
| `categorias`, `productos` | Qué se vende y en qué unidad | Un producto tiene una categoría |
| `ofertas` | Precio, cantidad, vigencia, promoción, entrega y cierre | Feriante, producto y punto de retiro |
| `historial_ofertas` | Altas y cambios de precio, cantidad o vigencia | Pertenece a una oferta |
| `precios_referencia` | Precio tope semanal por producto | Único por producto y semana |
| `medios_pago`, `feriante_medio_pago` | Formas de cobro | Muchos a muchos con feriantes |
| `clics_whatsapp` | Contactos, sin el mensaje | Usuario, feriante y oferta opcional |
| `consultas_producto` | Interés por producto | Único por producto, origen, visitante y día |
| `configuracion` | Parámetros como clave y valor | Sin relaciones |

`precios_referencia`, `medios_pago` y `configuracion` todavía no tienen pantallas. El parámetro `dias_vigencia_oferta` no se lee: la validación usa 7 días fijos (`Admin\OfertaRequest`).

### Criterios del esquema

- **Borrado lógico** en categorías, productos, ferias, puntos de retiro, feriantes y ofertas. Como es una actualización, las claves foráneas no lo frenan: las restricciones de baja se controlan en el código.
- **Claves foráneas:** `restrict` en los datos principales, `cascade` en los derivados y `nullOnDelete` en las referencias opcionales.
- **Nombres únicos** de categorías y ferias solo entre los registros activos, validados en la aplicación.
- **Importes y cantidades** en `decimal(10,2)`; coordenadas en `decimal(10,7)`.
- **El estado de una oferta se calcula** (`Oferta::estado`), no se guarda.
- **No se edita una migración ya compartida:** se crea otra.

## 4. Instalación local

Los pasos con Docker (Sail) y con Herd, los usuarios de prueba y los problemas frecuentes están en el [`README`](../README.md). La configuración del correo está en [`correo.md`](correo.md).

## 5. Variables de entorno

La referencia es `.env.example`. El archivo `.env` no se sube al repositorio.

| Variable | Uso | En producción |
|---|---|---|
| `APP_ENV`, `APP_DEBUG` | Entorno y depuración | `production` y `false` |
| `APP_KEY` | Cifrado | Se genera una vez con `php artisan key:generate` |
| `APP_URL` | Dirección del sitio; la usan los enlaces de los correos | La dirección con `https://` |
| `ASSET_URL` | Dirección de los archivos de `public/` (CSS, JS, imágenes) | La misma que `APP_URL` |
| `APP_TIMEZONE` | Define qué día es «hoy» | `America/Argentina/Cordoba` |
| `DB_*` | Conexión a la base | Datos del hosting |
| `SESSION_LIFETIME` | Minutos de inactividad | `120` |
| `SESSION_SECURE_COOKIE` | Envía la cookie solo por HTTPS | `true` |
| `MAIL_*` | Correo | En Railway, `MAIL_MAILER=log` (sección 6.3); en un hosting compartido, el SMTP del hosting |
| `LOG_CHANNEL`, `LOG_LEVEL` | Destino y detalle de los registros | `stderr` en Railway; `error` o `warning` |
| `PAIPPA_WHATSAPP_COMERCIALIZACION` | Contacto cuando el feriante no autoriza su número | Número real del área |

## 6. Despliegue en Railway (versión publicada)

La versión publicada está en <https://paippa-network-production.up.railway.app>. Railway es una plataforma en la nube que publica la aplicación directamente desde GitHub: compila el proyecto, lo pone en marcha y le da una dirección con HTTPS. Se eligió frente al hosting compartido porque no requiere subir archivos a mano, permite usar la consola de Laravel y la dirección no queda protegida con usuario y contraseña. La prueba gratuita dura 30 días o 5 dólares de consumo, lo que llegue primero; después hace falta el plan Hobby.

### 6.1 Servicios del proyecto

| Servicio | Qué es | Notas |
|---|---|---|
| PAIPPA-network | La aplicación Laravel | Se publica desde la rama `develop` del repositorio |
| MySQL | Base de datos MySQL 8 con un volumen | Sin acceso público: solo la alcanza la aplicación por la red privada (`mysql.railway.internal`) |

### 6.2 Cómo se publica

Railway detecta que es un proyecto Laravel y lo arma con su constructor (Railpack), sin configuración en el repositorio:

1. **Compilación:** instala PHP 8.3 y Node, ejecuta `composer install` y `npm run build`. No hace falta compilar en una PC ni subir `public/build`.
2. **Arranque:** en cada despliegue ejecuta `php artisan migrate --force`, crea el enlace de storage (`storage:link`) y cachea la configuración, las rutas y las vistas. Después inicia el servidor web (FrankenPHP) en el puerto 8080.
3. **Dirección pública:** se generó en Settings → Networking → Generate Domain. Railway atiende el HTTPS y le pasa las peticiones a Laravel por HTTP; por eso `bootstrap/app.php` confía en las cabeceras del proxy (`trustProxies`) y Laravel arma los enlaces con `https://` (PAI-98).

### 6.3 Variables

Se cargan en Variables → Raw Editor. Ninguna contraseña se escribe a mano:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_KEY=${{secret(32)}}
APP_URL=https://${{RAILWAY_PUBLIC_DOMAIN}}
ASSET_URL=https://${{RAILWAY_PUBLIC_DOMAIN}}
APP_TIMEZONE=America/Argentina/Cordoba
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync
LOG_CHANNEL=stderr
MAIL_MAILER=log
PAIPPA_WHATSAPP_COMERCIALIZACION=<número del área de Comercialización>
```

- `${{secret(32)}}` hace que Railway genere una clave al azar que nadie ve.
- `${{MySQL.…}}` son referencias a las variables del servicio MySQL: si cambia la contraseña de la base, la aplicación la toma sola.
- `${{RAILWAY_PUBLIC_DOMAIN}}` es la dirección pública del servicio.
- Con `MAIL_MAILER=log` los correos (recuperación de contraseña) quedan en los registros y no se envían. Para enviarlos se configura un SMTP (`MAIL_MAILER=smtp` y las variables `MAIL_*`).

Después de cambiar variables, Railway pide confirmar con Deploy.

### 6.4 Datos iniciales y primer administrador

La pestaña Console del servicio abre una terminal dentro del servidor. La versión publicada para la defensa usa los datos de demostración del seeder, con feriantes y ofertas ficticios:

```bash
php artisan db:seed --force
```

Se ejecuta una sola vez: los datos quedan en el volumen de MySQL y no se pierden al volver a publicar. Para una puesta en marcha real con el PAIPPA se cargan solo `CategoriaSeeder` y `SistemaSeeder` (sección 6.6) y las ferias se cargan desde el panel.

**Versión de demostración:** las ofertas de ejemplo vencen a los pocos días, como las reales, y el catálogo queda vacío. Con la variable `PAIPPA_MODO_DEMO=true` el sitio avisa que los datos son de ejemplo y el comando `demo:renovar-ofertas` renueva las vencidas. El comando corre todos los días con las tareas programadas; sin ellas, se ejecuta a mano desde la consola:

```bash
php artisan demo:renovar-ofertas
```

Solo toca las ofertas de los feriantes ficticios. Con datos reales la variable va en `false`.

El primer administrador se crea registrándose en el sitio y asignándole el rol desde la consola (el rol no se puede asignar desde un formulario):

```bash
php artisan tinker --execute='$u = App\Models\User::where("email", "<correo>")->firstOrFail(); $u->rol = App\Enums\Rol::Admin; $u->save();'
```

### 6.5 Actualizar una versión

1. Unir los cambios a `develop` con un pull request.
2. Railway publica solo el último commit de la rama. Si el aviso dice «Auto deploy unavailable», en Deployments abrir el menú ⋮ del último despliegue y elegir Redeploy.
3. Las migraciones nuevas se ejecutan solas al arrancar.
4. Revisar los registros en Deployments → View logs.

**Volumen para las fotos de las ofertas:** el sistema de archivos del contenedor se reinicia en cada despliegue. Para que las fotos que se suben a las ofertas no se pierdan, el servicio de la aplicación necesita un volumen:

1. En el proyecto de Railway, clic derecho sobre el fondo → Volume, y elegir el servicio PAIPPA-network.
2. En la ruta de montaje (mount path) poner `/app/storage/app/public/ofertas`. Railway guarda el proyecto en `/app`.
3. Confirmar con Deploy.

El volumen **no** se monta en `storage/app/public`: taparía `productos/`, donde están las fotos de ejemplo que vienen en el repositorio. Conviene montarlo antes de cargar fotos, porque las que ya estén en el contenedor no se copian al volumen. Con un volumen, cada despliegue corta el sitio por un momento. La copia de la base (sección 7) no incluye estas fotos: el volumen tiene sus propios backups.

**Limitaciones:** las fotos que se suben a los **productos** desde el panel se pierden al volver a publicar, porque Railway permite un solo volumen por servicio. Para conservar una, se agrega al repositorio en `storage/app/public/productos`. Tampoco hay un servicio de tareas programadas: el borrado de los clics de más de 12 meses (`model:prune`) se puede ejecutar desde la consola con `php artisan schedule:run` o agregando un servicio con Cron Schedule.

### 6.6 Alternativa: hosting compartido

Antes de Railway se publicó en un hosting compartido (DonWeb, plan Emprendedor), que no tenía SSH: los comandos de Artisan se ejecutaban con un script desde las tareas programadas. Se descartó porque la dirección temporal quedaba protegida con usuario y contraseña del hosting, y usar un dominio propio exigía pagar el plan por un año completo. Los pasos generales para un hosting compartido son:

**Requisitos:** PHP 8.3 o superior con las extensiones que pide Laravel y `pdo_mysql`, MySQL, HTTPS, tareas programadas (cron) y acceso por SSH o un equivalente.

1. En una PC, sobre la versión a publicar: `npm ci && npm run build`.
2. Subir el código. La carpeta `public/build` no está en Git: hay que copiarla.
3. Apuntar el dominio a la carpeta **`public/`**. El resto del proyecto, incluido `.env`, no debe quedar accesible por web.
4. `composer install --no-dev --optimize-autoloader`.
5. Crear el `.env` en el servidor según la sección 5 y ejecutar `php artisan key:generate`.
6. Dar permiso de escritura a `storage/` y `bootstrap/cache/`, y ejecutar `php artisan storage:link` para que se vean las imágenes de los productos (se guardan en `storage/app/public/productos`; en la base queda solo la ruta).
7. `php artisan migrate --force`.
8. Cargar los datos iniciales:

   ```bash
   php artisan db:seed --class=CategoriaSeeder --force
   php artisan db:seed --class=SistemaSeeder --force
   ```

   **No** ejecutar `db:seed` sin `--class`: `FeriaSeeder` carga feriantes y ofertas ficticios y usa una factory, que depende de paquetes de desarrollo. Las ferias reales se cargan desde el panel.
9. `php artisan optimize`.
10. Activar la redirección de HTTP a HTTPS desde el hosting.
11. Agregar el cron de Laravel, necesario para borrar los clics de más de 12 meses:

    ```bash
    * * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1
    ```

#### Primer administrador en el hosting compartido

El seeder crea usuarios de prueba solo en el entorno local. En producción, ejecutar `php artisan tinker` y reemplazar los valores entre `<>`:

```php
(new App\Models\User)->forceFill([
    'name' => '<nombre>',
    'email' => '<correo>',
    'password' => '<contraseña larga y única>',
    'rol' => App\Enums\Rol::Admin,
    'email_verified_at' => now(),
])->save();
```

La contraseña se guarda cifrada por el modelo. Tinker puede dejar lo escrito en su historial: conviene cambiar la contraseña desde el perfil después del primer ingreso.

#### Actualizar una versión en el hosting compartido

1. Hacer una copia de la base.
2. `php artisan down`.
3. Subir el código y `public/build`.
4. `composer install --no-dev --optimize-autoloader`.
5. `php artisan migrate --force && php artisan optimize`.
6. `php artisan up`.

## 7. Copias de seguridad (RNF-014)

En Railway, desde la pestaña Backups del servicio MySQL (según lo que permita el plan) o con `mysqldump` desde la consola. En un hosting compartido, al menos una por semana, con la herramienta del hosting o con un cron que ejecute `mysqldump`. Las credenciales van en un archivo de opciones de MySQL fuera del proyecto y de la carpeta pública, no en el comando. Guardar una copia fuera del servidor y probar que se pueda restaurar.

## 8. Calidad y mantenimiento

```bash
php artisan test
vendor/bin/pint --test
```

GitHub Actions ejecuta Pint, compila el frontend y corre las pruebas con PHP 8.3 y 8.5. Las pruebas usan SQLite en memoria.

- Seguridad: [`pruebas/seguridad.md`](pruebas/seguridad.md), con un checklist manual que se completa antes de cada entrega.
- Rendimiento: [`pruebas/rendimiento.md`](pruebas/rendimiento.md).
- Ramas: Git Flow, con pull requests a `develop`.
- Dependencias: `composer install` y `npm ci`; no usar `composer update` ni editar los archivos lock.
