# PAI-87 - Recuperación de contraseña

## Objetivo

Verificar el flujo completo de recuperación de contraseña de Laravel Breeze, comprobar el envío del correo mediante Mailpit y validar que los mensajes del proceso se presenten en español.

## Pruebas automáticas

Se ejecutó:

```bash
php artisan test --filter=PasswordResetTest
```

Resultado:

- 5 tests aprobados.
- 11 assertions.
- La pantalla de recuperación de contraseña carga correctamente.
- Se puede solicitar el enlace de recuperación.
- La pantalla para restablecer la contraseña carga correctamente.
- Se puede restablecer la contraseña utilizando un token válido.
- Se verificó que el asunto y la acción principal del correo se muestren en español.

## Cambios realizados

Se agregó una prueba automática en `tests/Feature/Auth/PasswordResetTest.php` para verificar que la notificación de recuperación de contraseña se genere correctamente en español.

Se comprobó específicamente:

- Asunto del correo: `Restablecé tu contraseña`.
- Botón principal: `Restablecer contraseña`.

También se verificó que los textos principales de la notificación estén disponibles en español mediante los archivos de idioma del proyecto.

## Prueba manual con Mailpit

Para la prueba manual se utilizó Mailpit como servidor de correo de desarrollo.

Mailpit fue ejecutado mediante Docker y Laravel se mantuvo funcionando en el entorno local de XAMPP.

La configuración local utilizada para el correo fue:

```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
```

La configuración se aplicó únicamente al archivo `.env` local y no se incorporaron credenciales ni datos sensibles al repositorio.

### Procedimiento realizado

Se realizó el siguiente flujo completo:

1. Se inició Docker Desktop.
2. Se levantó el servicio de Mailpit.
3. Se verificó el acceso a la interfaz de Mailpit.
4. Se inició Apache y MySQL mediante XAMPP.
5. Se inició la aplicación Laravel.
6. Se ingresó a la opción **¿Olvidaste tu contraseña?**.
7. Se utilizó un usuario de prueba existente en la base de datos.
8. Se solicitó el envío del enlace para restablecer la contraseña.
9. El correo de recuperación fue recibido correctamente en Mailpit.
10. Se abrió el correo recibido.
11. Se verificó que el asunto y el contenido estuvieran en español.
12. Se utilizó el botón **Restablecer contraseña**.
13. Se accedió correctamente al formulario para definir una nueva contraseña.
14. Se ingresó y confirmó una nueva contraseña.
15. El sistema mostró el mensaje de confirmación de restablecimiento.
16. Se inició sesión nuevamente utilizando la nueva contraseña.
17. El inicio de sesión se realizó correctamente.

### Verificación del correo

El correo recibido mediante Mailpit mostró correctamente:

- Remitente de PAIPPA Network.
- Asunto: `Restablecé tu contraseña`.
- Mensaje explicando que se solicitó el restablecimiento de contraseña.
- Botón **Restablecer contraseña**.
- Información sobre el vencimiento del enlace.
- Mensaje indicando que el correo puede ignorarse si el usuario no solicitó el cambio.

## Evidencias

### Bandeja de entrada de Mailpit

Se verificó que el correo de recuperación haya sido recibido correctamente por el usuario de prueba.

![Bandeja de entrada de Mailpit](docs/evidencias/capturas/PAI-87-mailpit-inbox.png)

### Correo de restablecimiento

Se verificó que el correo se muestre en español y que incluya correctamente el botón para continuar con el restablecimiento de contraseña.

![Correo de restablecimiento](docs/evidencias/capturas/PAI-87-correo-restablecimiento.png)

### Inicio de sesión con la nueva contraseña

Se verificó el mensaje de confirmación de que la contraseña fue restablecida y posteriormente se comprobó el inicio de sesión utilizando la nueva contraseña.

![Inicio de sesión con la nueva contraseña](docs/evidencias/capturas/PAI-87-login-nueva-contrasena.png)

## Resultado

El flujo completo de recuperación de contraseña funciona correctamente.

Se comprobó que:

- El usuario puede solicitar la recuperación de contraseña.
- El correo llega correctamente mediante Mailpit.
- El asunto y el contenido del correo se presentan en español.
- El enlace de recuperación funciona correctamente.
- El usuario puede definir una nueva contraseña.
- El sistema confirma el restablecimiento de la contraseña.
- El usuario puede iniciar sesión correctamente utilizando la nueva contraseña.