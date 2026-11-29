# PAI-87 - Recuperación de contraseña

## Objetivo

Verificar el flujo de recuperación de contraseña de Laravel Breeze y comprobar que los mensajes y el correo de recuperación se presenten en español.

## Pruebas automáticas

Se ejecutó:

```bash
php artisan test --filter=PasswordResetTest
```

Resultado:

- 5 tests aprobados.
- 11 assertions.
- Pantalla de recuperación disponible.
- Solicitud del enlace de recuperación correcta.
- Pantalla para restablecer la contraseña disponible.
- Restablecimiento de contraseña con token válido correcto.
- Asunto y acción principal del correo verificados en español.

## Cambios realizados

- Se agregó una prueba para verificar que el correo de recuperación se genere en español.
- Se verificó que el asunto sea: `Restablecé tu contraseña`.
- Se verificó que el botón del correo sea: `Restablecer contraseña`.

## Prueba manual con Mailpit

Pendiente de realizar:

1. Ingresar a la opción **¿Olvidaste tu contraseña?**.
2. Solicitar el enlace con un usuario de prueba.
3. Verificar que el correo llegue a Mailpit.
4. Abrir el enlace de recuperación.
5. Definir una nueva contraseña.
6. Iniciar sesión con la nueva contraseña.

## Evidencia

Una vez realizada la prueba manual, guardar la captura en:

`docs/evidencias/capturas/PAI-87-mailpit.png`

## Estado

Pruebas automáticas completadas correctamente.  
Prueba manual con Mailpit pendiente.
