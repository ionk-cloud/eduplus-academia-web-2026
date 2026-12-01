# EduPlus Academia – Proyecto Final (PHP + MySQL en XAMPP)

Plataforma web de cursos en línea con dos roles (Estudiante y Administrador), lecciones con videos de YouTube, exámenes con barra de progreso y certificados.

## Tecnologías
- PHP 8 (procedural, mysqli)
- MySQL / MariaDB (phpMyAdmin)
- HTML5, CSS3, JavaScript
- Bootstrap 5 y Bootstrap Icons (por CDN, necesita internet)

## Instalación paso a paso
1. Instalar XAMPP y abrir el **XAMPP Control Panel**.
2. Encender **Apache** y **MySQL**.
3. Copiar la carpeta `academia` dentro de `C:\xampp\htdocs\` (debe quedar `C:\xampp\htdocs\academia`).
4. Abrir `http://localhost/phpmyadmin` → pestaña **Importar** → seleccionar `academia/database/academia_db.sql` → **Continuar**.
   (El script crea la base de datos `academia_db` con todas las tablas y datos de prueba.)
5. Abrir en el navegador: **http://localhost/academia**

> Si tu MySQL tiene contraseña o le pusiste otro nombre a la carpeta, cámbialo en `config/conexion.php` (`$clave_bd` y `BASE_URL`).

## Credenciales de prueba
| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@academia.com | admin123 |
| Estudiante | estudiante@academia.com | estudiante123 |
| Estudiante | maria@academia.com | estudiante123 |
| Estudiante | carlos@academia.com | estudiante123 |

En el login hay dos pestañas: **Estudiante** y **Administrador**. Cada cuenta solo entra por la pestaña de su rol.

## Datos precargados
- 4 cursos: HTML y CSS, Python, Excel Básico y Barbería Profesional.
- 10 lecciones con contenido teórico y videos reales de YouTube.
- 18 preguntas de examen.
- El estudiante de prueba ya aprobó HTML y CSS (tiene certificado) y va por la mitad de Python.

## Funcionalidades
**Interfaz**
- Barra superior con menú hamburguesa (sidebar lateral) y menú de perfil (ver perfil, certificados, cerrar sesión).
- Página principal con catálogo, búsqueda y filtro por categoría.
- Pie de página con información y redes sociales (Instagram).
- Diseño responsivo (móvil y escritorio).

**Estudiante**
- Registro e inicio de sesión.
- Inscribirse en uno o varios cursos.
- Ver lecciones (texto + video de YouTube) y marcarlas como completadas.
- Barra de progreso del curso (lecciones + examen).
- Examen pregunta por pregunta con barra de progreso y navegador de preguntas (estilo Cisco NetAcad). Nota mínima: 70%.
- Historial de cursos y certificados con vista previa y descarga en PDF (Imprimir → Guardar como PDF).

**Administrador**
- Panel con métricas (cursos, estudiantes, inscripciones, certificados, promedio y tasa de aprobación).
- Agregar cursos con lecciones, videos y examen (formulario dinámico).
- Eliminar cursos y cambiar entre publicado / borrador.
- Auditar curso: métricas, observaciones de contenido, progreso de cada estudiante, lecciones y examen.
- Listado de estudiantes y certificados emitidos.

## Estructura de carpetas
```
academia/
├── admin/            (panel, cursos, agregar, auditar, estudiantes)
├── assets/css/       (estilos.css)
├── assets/js/        (app.js: examen y formularios dinámicos)
├── config/           (conexion.php: BD y configuración)
├── database/         (academia_db.sql)
├── includes/         (header, footer, funciones)
├── index.php         (inicio y catálogo)
├── login.php / registro.php / logout.php
├── curso_detalle.php / inscribirse.php / curso.php
├── examen.php / historial.php / certificado.php
├── mis_cursos.php / perfil.php
└── LEEME.md
```

## Base de datos (tablas)
`usuarios`, `cursos`, `lecciones`, `preguntas`, `inscripciones`, `lecciones_vistas`, `intentos_examen`, `certificados`.

Las contraseñas se guardan encriptadas con `password_hash()` y al eliminar un curso se borran en cascada sus lecciones, preguntas, inscripciones y certificados.
