# Anexo C. Registro de Errores Corregidos

| N.º | Error encontrado | Cómo se detectó | Causa y solución |
| :---: | :--- | :--- | :--- |
| 1 | `Target class [rol] does not exist` | Al iniciar sesión y redirigir a `/adoptante/catalogo` | Faltaba crear `CheckRol` y registrar el alias `'rol'` en `bootstrap/app.php`. |
| 2 | `Unable to locate component [app-layout]` | Al cargar las vistas de `admin`, `adoptante` y `refugio` | El starter kit usa Livewire/Flux (`<x-layouts::app>`) en lugar de `<x-app-layout>`. |
| 3 | `POST method is not supported for route refugio/registrar` | Al intentar guardar una mascota desde el formulario | Faltaba crear el modelo/migración `Mascota` y la ruta `Route::post('/registrar')`. |
