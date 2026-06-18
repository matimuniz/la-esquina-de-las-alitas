# La Esquina de las Alitas

Proyecto web completo para un restaurante especializado en alitas BBQ, desarrollado con PHP, MySQL, Bootstrap, JavaScript y APIs externas.

## Características
- Catálogo de productos con filtros y búsqueda.
- Carrito de compras dinámico.
- Sistema de usuarios y roles.
- Panel administrativo para gestionar productos, clientes y pedidos.
- Facturación y reportes básicos.
- Integración con APIs: TheMealDB y OpenWeather.

## Requisitos
- XAMPP con Apache y MySQL.
- PHP 8+
- Composer (opcional)

## Instalación
1. Clona este repositorio.
2. Coloca la carpeta dentro de `htdocs`.
3. Importa el archivo SQL desde [sql/bd_la_esquina_de_las_alitas.sql](sql/bd_la_esquina_de_las_alitas.sql).
4. Ajusta las credenciales en [config.php](config.php).
5. Inicia Apache y MySQL en XAMPP.
6. Abre `http://localhost/LaEsquinaDeLasAlitas`.
7. Para que la API del clima funcione con datos reales, crea una llave en OpenWeather y configura la variable de entorno `OPENWEATHER_API_KEY`.
8. Usa las credenciales demo:
   - Administrador: `admin@laesquinadelasalitas.com` / `admin123`
   - Cliente: `cliente@laesquinadelasalitas.com` / `cliente123`

## Estructura del proyecto
- `css/` para estilos.
- `js/` para interacciones.
- `php/` para procesos backend.
- `sql/` para la base de datos.
- `img/` para imágenes.

## GitHub
```bash
git init
git add .
git commit -m "Primer commit"
git branch -M main
git remote add origin URL_DEL_REPOSITORIO
git push -u origin main
```
