-- =====================================================
--  BASE DE DATOS: academia_db
--  Proyecto Final - Academia Virtual EduPlus
--  Importar desde phpMyAdmin (XAMPP) > Importar
-- =====================================================

DROP DATABASE IF EXISTS academia_db;
CREATE DATABASE academia_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE academia_db;

-- ---------- USUARIOS ----------
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol ENUM('admin','estudiante') NOT NULL DEFAULT 'estudiante',
  telefono VARCHAR(30) NULL,
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- CURSOS ----------
CREATE TABLE cursos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  descripcion TEXT NOT NULL,
  categoria VARCHAR(60) NOT NULL,
  nivel VARCHAR(30) DEFAULT 'Básico',
  duracion VARCHAR(40) DEFAULT '4 semanas',
  icono VARCHAR(40) DEFAULT 'bi-book',
  color VARCHAR(10) DEFAULT '#4f46e5',
  estado ENUM('publicado','borrador') DEFAULT 'publicado',
  fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- LECCIONES ----------
CREATE TABLE lecciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  curso_id INT NOT NULL,
  orden INT NOT NULL DEFAULT 1,
  titulo VARCHAR(150) NOT NULL,
  contenido TEXT NOT NULL,
  video_url VARCHAR(255) NULL,
  FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- PREGUNTAS DEL EXAMEN ----------
CREATE TABLE preguntas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  curso_id INT NOT NULL,
  pregunta VARCHAR(255) NOT NULL,
  opcion_a VARCHAR(200) NOT NULL,
  opcion_b VARCHAR(200) NOT NULL,
  opcion_c VARCHAR(200) NOT NULL,
  opcion_d VARCHAR(200) NOT NULL,
  correcta CHAR(1) NOT NULL,
  FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- INSCRIPCIONES ----------
CREATE TABLE inscripciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  curso_id INT NOT NULL,
  fecha_inscripcion DATETIME DEFAULT CURRENT_TIMESTAMP,
  completado TINYINT(1) DEFAULT 0,
  nota_final DECIMAL(5,2) NULL,
  fecha_completado DATETIME NULL,
  UNIQUE KEY uk_insc (usuario_id, curso_id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- LECCIONES VISTAS (progreso) ----------
CREATE TABLE lecciones_vistas (
  usuario_id INT NOT NULL,
  leccion_id INT NOT NULL,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id, leccion_id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (leccion_id) REFERENCES lecciones(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- INTENTOS DE EXAMEN ----------
CREATE TABLE intentos_examen (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  curso_id INT NOT NULL,
  nota DECIMAL(5,2) NOT NULL,
  correctas INT NOT NULL,
  total INT NOT NULL,
  aprobado TINYINT(1) DEFAULT 0,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- CERTIFICADOS ----------
CREATE TABLE certificados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  curso_id INT NOT NULL,
  codigo VARCHAR(30) NOT NULL UNIQUE,
  nota DECIMAL(5,2) NOT NULL,
  fecha_emision DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_cert (usuario_id, curso_id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
--  DATOS DE PRUEBA
-- =====================================================

-- Contraseñas: admin123 / estudiante123 (encriptadas con password_hash)
INSERT INTO usuarios (id, nombre, email, password, rol, telefono) VALUES
(1, 'Administrador General', 'admin@academia.com', '$2y$10$mGgvTeAo6EfsufhK9iM7k.kzLS1IP4Sl2xmWmh2Ajuw430NATJAo.', 'admin', '809-555-0001'),
(2, 'Estudiante de Prueba', 'estudiante@academia.com', '$2y$10$4ZUknpAc.nQ1cLpItWtPduccj6M38RmXUm/rHJgJ89WK2ntKkH3ye', 'estudiante', '809-555-0002'),
(3, 'María Pérez', 'maria@academia.com', '$2y$10$4ZUknpAc.nQ1cLpItWtPduccj6M38RmXUm/rHJgJ89WK2ntKkH3ye', 'estudiante', '829-555-0003'),
(4, 'Carlos Rodríguez', 'carlos@academia.com', '$2y$10$4ZUknpAc.nQ1cLpItWtPduccj6M38RmXUm/rHJgJ89WK2ntKkH3ye', 'estudiante', '849-555-0004');

INSERT INTO cursos (id, titulo, descripcion, categoria, nivel, duracion, icono, color, estado) VALUES
(1, 'HTML y CSS desde Cero', 'Aprende a crear tus primeras páginas web. Conocerás la estructura de un documento HTML, las etiquetas más usadas y cómo darle estilo con CSS.', 'Tecnología', 'Básico', '4 semanas', 'bi-code-slash', '#4f46e5', 'publicado'),
(2, 'Python para Principiantes', 'Da tus primeros pasos en la programación con Python: variables, tipos de datos, condicionales, ciclos y funciones con ejemplos prácticos.', 'Tecnología', 'Básico', '6 semanas', 'bi-filetype-py', '#0ea5e9', 'publicado'),
(3, 'Excel Básico para el Trabajo', 'Domina la hoja de cálculo más usada en las empresas: celdas, fórmulas, autorrelleno y funciones esenciales como SUMA y PROMEDIO.', 'Ofimática', 'Básico', '3 semanas', 'bi-file-earmark-spreadsheet', '#16a34a', 'publicado'),
(4, 'Barbería Profesional: Fundamentos', 'Conoce las herramientas del barbero, la higiene del área de trabajo y la técnica del degradado (fade) paso a paso.', 'Belleza', 'Básico', '5 semanas', 'bi-scissors', '#b45309', 'publicado');

-- Lecciones (videos reales de YouTube)
INSERT INTO lecciones (curso_id, orden, titulo, contenido, video_url) VALUES
(1, 1, '¿Qué es HTML y cómo funciona una página web?', 'HTML (HyperText Markup Language) es el lenguaje que define la ESTRUCTURA de una página web. No es un lenguaje de programación, es un lenguaje de marcado formado por etiquetas.\n\nEstructura básica de un documento:\n<!DOCTYPE html>\n<html>\n  <head> (información de la página: título, estilos) </head>\n  <body> (todo lo que se ve) </body>\n</html>\n\nEl navegador (Chrome, Firefox, Edge) lee el archivo .html y lo muestra como una página visual.', 'https://www.youtube.com/watch?v=XqFR2lqBYPs'),
(1, 2, 'Etiquetas principales de HTML', 'Las etiquetas más utilizadas son:\n\n• <h1> a <h6>: títulos y subtítulos.\n• <p>: párrafos.\n• <a href="...">: enlaces.\n• <img src="..." alt="...">: imágenes.\n• <ul>, <ol>, <li>: listas.\n• <div> y <section>: contenedores.\n• <form>, <input>, <button>: formularios.\n\nUsar etiquetas semánticas (header, nav, main, footer) ayuda al SEO y a la accesibilidad.', 'https://www.youtube.com/watch?v=3nYLTiY5skU'),
(1, 3, 'Introducción a CSS', 'CSS (Cascading Style Sheets) se usa para dar ESTILO a la página: colores, tamaños, fuentes, márgenes y posiciones.\n\nSintaxis: selector { propiedad: valor; }\nEjemplo: h1 { color: blue; font-size: 32px; }\n\nFormas de agregar CSS: en línea (atributo style), interno (<style>) y externo (archivo .css enlazado con <link>). La forma recomendada es el archivo externo.\n\nModelo de caja: content, padding, border y margin.', 'https://www.youtube.com/watch?v=hrxjBqZWsb0'),

(2, 1, 'Instalación y primer programa', 'Python es un lenguaje de programación sencillo de leer y muy usado en ciencia de datos, web y automatización.\n\nPasos:\n1. Descargar Python desde python.org.\n2. Instalar un editor como Visual Studio Code.\n3. Crear un archivo hola.py con:\n   print("Hola mundo")\n4. Ejecutarlo con: python hola.py', 'https://www.youtube.com/watch?v=Kp4Mvapo5kc'),
(2, 2, 'Variables y tipos de datos', 'Una variable guarda un valor en memoria:\nnombre = "Ana"   (str)\nedad = 20        (int)\nprecio = 9.99    (float)\nactivo = True    (bool)\n\nPython detecta el tipo automáticamente. Con type(variable) puedes ver el tipo. Con input() pides datos al usuario y con int() conviertes texto a número.', 'https://www.youtube.com/watch?v=DLikpfc64cA'),
(2, 3, 'Condicionales, ciclos y funciones', 'Condicional:\nif edad >= 18:\n    print("Mayor de edad")\nelse:\n    print("Menor de edad")\n\nCiclo for:\nfor i in range(5):\n    print(i)\n\nFunción:\ndef saludar(nombre):\n    return "Hola " + nombre\n\nLa indentación (sangría) es obligatoria en Python.', 'https://www.youtube.com/watch?v=nKPbfIU442g'),

(3, 1, 'Interfaz, celdas y fórmulas', 'Excel organiza la información en filas (números) y columnas (letras). La intersección es una CELDA, por ejemplo B3.\n\nToda fórmula empieza con el signo =\nEjemplos:\n=A1+B1\n=A2*3\n\nEl autorrelleno (arrastrar el cuadrito de la esquina de la celda) copia la fórmula ajustando las referencias automáticamente.', 'https://www.youtube.com/watch?v=47nJsZ97sz0'),
(3, 2, 'Funciones básicas: SUMA, PROMEDIO, MAX y MIN', 'Las funciones son fórmulas ya preparadas:\n\n=SUMA(A1:A10)  suma un rango.\n=PROMEDIO(B2:B20)  calcula la media.\n=MAX(C1:C50) y =MIN(C1:C50)  mayor y menor valor.\n=CONTAR(A1:A100)  cuenta celdas con números.\n\nLas referencias absolutas ($A$1) no cambian al copiar la fórmula.', NULL),

(4, 1, 'Herramientas e higiene del barbero', 'Herramientas principales:\n• Máquina de corte (clipper) con sus guías o peines (#0, #0.5, #1, #2, #3...).\n• Trimmer o patillera para delinear.\n• Tijeras y peine.\n• Navaja para perfilado.\n• Capa, cepillo de cuello y atomizador.\n\nHigiene: desinfectar las herramientas después de cada cliente, usar navajas desechables y mantener limpia la estación de trabajo.', 'https://www.youtube.com/watch?v=6fV-t4yv-I0'),
(4, 2, 'Técnica del degradado (fade)', 'El degradado es una transición suave del cabello más corto (abajo) al más largo (arriba), sin líneas visibles.\n\nPasos generales:\n1. Definir la línea guía (bajo, medio o alto).\n2. Trabajar con la palanca de la máquina abierta y cerrada.\n3. Subir con guías cada vez más largas.\n4. Usar movimiento de "C" o de muñeca hacia afuera para difuminar.\n5. Borrar líneas y perfilar con trimmer.', 'https://www.youtube.com/watch?v=6fV-t4yv-I0');

-- Preguntas de examen
INSERT INTO preguntas (curso_id, pregunta, opcion_a, opcion_b, opcion_c, opcion_d, correcta) VALUES
(1, '¿Qué significa HTML?', 'HyperText Markup Language', 'High Text Machine Language', 'Home Tool Markup Language', 'Hyperlink Text Mode Language', 'A'),
(1, '¿Qué etiqueta se usa para crear un enlace?', '<link>', '<a>', '<href>', '<url>', 'B'),
(1, '¿Dónde va el contenido visible de una página?', '<head>', '<title>', '<body>', '<meta>', 'C'),
(1, '¿Para qué sirve CSS?', 'Para guardar datos', 'Para programar el servidor', 'Para dar estilo a la página', 'Para crear bases de datos', 'C'),
(1, '¿Cuál es la forma recomendada de agregar CSS?', 'Estilos en línea', 'Archivo CSS externo', 'Dentro de cada etiqueta <p>', 'No se puede agregar CSS', 'B'),

(2, '¿Qué función muestra un mensaje en pantalla en Python?', 'echo()', 'console.log()', 'print()', 'write()', 'C'),
(2, '¿Qué tipo de dato es 3.14?', 'int', 'float', 'str', 'bool', 'B'),
(2, '¿Qué palabra se usa para definir una función?', 'function', 'def', 'func', 'define', 'B'),
(2, '¿Qué es obligatorio en Python para los bloques de código?', 'Llaves {}', 'Punto y coma', 'La indentación', 'La palabra end', 'C'),
(2, '¿Qué hace range(5) en un for?', 'Repite del 1 al 5', 'Repite del 0 al 4', 'Repite 50 veces', 'Da error', 'B'),

(3, '¿Con qué signo empieza toda fórmula en Excel?', '+', '#', '=', '@', 'C'),
(3, '¿Cómo se llama la intersección de una fila y una columna?', 'Rango', 'Celda', 'Hoja', 'Libro', 'B'),
(3, '¿Qué función calcula la media de un rango?', 'SUMA', 'MEDIA', 'PROMEDIO', 'CONTAR', 'C'),
(3, '¿Qué indica $A$1 en una fórmula?', 'Una referencia absoluta', 'Un valor en dólares', 'Un error', 'Una celda vacía', 'A'),

(4, '¿Qué es un degradado (fade)?', 'Un tinte de cabello', 'Una transición suave de corto a largo', 'Un tipo de barba', 'Un champú especial', 'B'),
(4, '¿Qué herramienta se usa para delinear?', 'Secador', 'Trimmer o patillera', 'Plancha', 'Rulos', 'B'),
(4, '¿Qué se debe hacer con las herramientas después de cada cliente?', 'Guardarlas sin limpiar', 'Desinfectarlas', 'Mojarlas con agua', 'Nada', 'B'),
(4, '¿Qué guía deja el cabello más corto?', '#3', '#2', '#1', '#0', 'D');

-- Inscripciones de prueba
INSERT INTO inscripciones (usuario_id, curso_id, completado, nota_final, fecha_completado) VALUES
(2, 1, 1, 100.00, NOW()),
(2, 2, 0, NULL, NULL),
(3, 1, 0, NULL, NULL),
(3, 4, 1, 75.00, NOW()),
(4, 3, 0, NULL, NULL);

-- El estudiante 2 vio todas las lecciones de HTML y la 1 de Python
INSERT INTO lecciones_vistas (usuario_id, leccion_id) VALUES (2,1),(2,2),(2,3),(2,4),(3,1),(3,9),(3,10),(4,7);

INSERT INTO intentos_examen (usuario_id, curso_id, nota, correctas, total, aprobado) VALUES
(2, 1, 100.00, 5, 5, 1),
(3, 4, 75.00, 3, 4, 1);

INSERT INTO certificados (usuario_id, curso_id, codigo, nota) VALUES
(2, 1, 'CERT-2026-A1B2C3', 100.00),
(3, 4, 'CERT-2026-D4E5F6', 75.00);
