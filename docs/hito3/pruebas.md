# Anexo B. Casos de Prueba

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
| :---: | :--- | :--- | :--- | :---: |
| 1 | Inicio de sesión Admin | Ingresar `admin@petadopt.test` y clave `12345678` | Redirige a `/admin/solicitudes` / Redirige correctamente | Aprobado |
| 2 | Inicio de sesión Adoptante | Ingresar `adoptante@petadopt.test` y clave `12345678` | Redirige a `/adoptante/catalogo` / Redirige correctamente | Aprobado |
| 3 | Inicio de sesión Refugio | Ingresar `refugio@petadopt.test` y clave `12345678` | Redirige a `/refugio/mascotas` / Redirige correctamente | Aprobado |
| 4 | Bloqueo de ruta por rol | Entrar como Adoptante e intentar abrir `/admin/solicitudes` | Muestra error 403 sin permisos / Bloquea el acceso | Aprobado |
| 5 | Registrar mascota válida | Llenar nombre, especie, raza, edad y enviar en Refugio | Guarda en BD y muestra en tabla / Guardado exitoso | Aprobado |
| 6 | Registrar mascota vacía | Dejar el campo nombre vacío y presionar Registrar | Muestra error de validación / Validación correcta | Aprobado |
| 7 | Enviar solicitud adopción | Seleccionar mascota, llenar motivo y enviar en Adoptante | Guarda solicitud en tabla `solicituds` / Guardado exitoso | Aprobado |
| 8 | Programar visita Admin | Seleccionar fecha, hora, tipo y lugar en Admin | Guarda registro en tabla `visitas` / Guardado exitoso | Aprobado |
