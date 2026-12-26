# Gestión de Docentes (PHP + MySQL)

## Instalación con XAMPP
1. Copiar esta carpeta a `C:\xampp\htdocs\docentes`.
2. Iniciar Apache y MySQL.
3. Importar `sql/bddocente.sql` en phpMyAdmin.
4. Abrir `http://localhost/docentes/index.html`.

Usuario de prueba: `` / `` (cambiar antes de usar en un entorno real).

## Cambios realizados
- `consulta.php`: el año de ingreso usa la columna `anio_ingreso`.
- Formularios y PHP: el campo `txtaño` pasa a `txtanio` (sin ñ).
- Se agregó `sql/bddocente.sql`.

## Limitación conocida
Las páginas internas no verifican sesión: se puede entrar sin iniciar sesión escribiendo la dirección.

La carpeta `original/` conserva la versión anterior a estas correcciones.
