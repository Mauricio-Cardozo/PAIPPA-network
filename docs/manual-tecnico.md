# Manual técnico · PAIPPA network

Cubre RNF-016: arquitectura, modelo de datos, instalación, configuración y despliegue.

> **Borrador.** La instalación local sale del repositorio. **El despliegue todavía no se probó en un hosting**: hay que verificarlo y corregir este documento al hacerlo.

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
| `CabecerasSeguridad` | Todo el grupo `web` | Cabeceras de seguridad |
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
| `APP_TIMEZONE` | Define qué día es «hoy» | `America/Argentina/Cordoba` |
| `DB_*` | Conexión a la base | Datos del hosting |
| `SESSION_LIFETIME` | Minutos de inactividad | `120` |
| `SESSION_SECURE_COOKIE` | Envía la cookie solo por HTTPS | `true` |
| `MAIL_*` | Correo | SMTP del hosting |
| `LOG_LEVEL` | Detalle de los registros | `error` o `warning` |
| `PAIPPA_WHATSAPP_COMERCIALIZACION` | Contacto cuando el feriante no autoriza su número | Número real del área |

## 6. Despliegue en un hosting compartido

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

### Primer administrador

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

### Actualizar una versión

1. Hacer una copia de la base.
2. `php artisan down`.
3. Subir el código y `public/build`.
4. `composer install --no-dev --optimize-autoloader`.
5. `php artisan migrate --force && php artisan optimize`.
6. `php artisan up`.

## 7. Copias de seguridad (RNF-014)

Al menos una por semana, con la herramienta del hosting o con un cron que ejecute `mysqldump`. Las credenciales van en un archivo de opciones de MySQL fuera del proyecto y de la carpeta pública, no en el comando. Guardar una copia fuera del servidor y probar que se pueda restaurar.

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
