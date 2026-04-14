# DailyFocus

**Aplicación web para seguimiento de hábitos diarios**

Proyecto de DAW desarrollado con **Angular (frontend)** y **PHP + MySQL (backend)**.  
Permite a los usuarios registrar sus hábitos, marcar el cumplimiento diario, consultar historial y estadísticas.

---

## 📂 Estructura del proyecto

```bash
dailyfocus/
├── frontend/ ← Proyecto Angular
├── backend/ ← Código PHP
├── database/
│ └── dailyfocus.sql ← Script SQL para crear base de datos con tablas y datos de pruebas
├── README.md ← Este archivo
└── .gitignore
```

---

## 💻 Requisitos previos

- XAMPP (Apache + MySQL)
- Node.js y Angular CLI
- VS Code o similar
- Navegador web

---

## 🛠 Instalación y configuración

### 1️ Base de datos

1. Inicia **XAMPP**, asegurándote de que **Apache** y **MySQL** estén activos.
2. Accede a **phpMyAdmin** : [http://localhost/phpmyadmin]
3. Crea una nueva base de datos llamada `dailyfocus`.
4. Importa el archivo `database/dailyfocus.sql` para crear todas las tablas:

   - `usuario`
   - `categoria`
   - `habito`
   - `registros_diarios`

> Esto asegura que la estructura de la base de datos esté lista, además el script contiene datos de pruebas y usuarios creados.

   Usuarios:
   Admin - mail: admin@dailyfocus.com - password: 1234 (Tiene habitos y registros)
   Prueba - mail: prueba@dailyfocus.com - password: 1234  (Vacío)

### 2 Backend (PHP)

1. Coloca la carpeta `backend/` dentro de `C:\xampp\htdocs\backend\`.
2. Configura la conexión a la base de datos en `backend/config/database.php`:

> La conexión ya debería estar configurada, igualmente se incluye aqui.

```bash
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dailyfocus";
```

Prueba la conexión con http://localhost/dailyfocus-backend/test.php.
Debes ver: Conexión correcta a la base de datos!

### 3️ Frontend (Angular)
Abre la carpeta frontend/ en VS Code.

Instala dependencias:

```bash
npm install
```
Ejecuta la aplicación:

```bash
ng serve
```

Abre el navegador en http://localhost:4200

## Flujo de la aplicación
Login / Registro: autenticación de usuarios.

Mis hábitos (pantalla principal): muestra hábitos asignados, permite crear nuevos hábitos, añadir sugerencias, editar o eliminar hábitos.

Hoy: permite modificar los hábitos del día, marcando como cumplidos o dejando como pendiente.

Historial: muestra los registros pasados de los habitos junto con su estado.

Progreso: estadísticas de hábitos.

Todas las interacciones front → back usan HTTP requests a la API PHP, que a su vez comunica con MySQL y devuelve JSON.

🔧 Notas importantes
Angular está escrito en TypeScript, que se compila a JavaScript al ejecutarse en el navegador.

La base de datos no se incluye físicamente en el repositorio, solo el script SQL.

Todas las rutas de API son relativas a http://localhost/backend/.


## Resultado esperado
Al ejecutar Angular (ng serve) y tener XAMPP corriendo:

Se muestra la pantalla de login.

Tras iniciar sesión, aparece la pantalla principal con hábitos.

Se pueden registrar el cumplimiento diario de los hábitos.

Se puede consultar historial y ver progreso.

