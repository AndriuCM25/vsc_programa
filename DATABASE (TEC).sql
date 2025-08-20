CREATE DATABASE IF NOT EXISTS TEC;
DROP DATABASE TEC;
USE TEC;


 CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    apellido VARCHAR(100),
    rol ENUM('admin', 'empleado') NOT NULL DEFAULT 'empleado',
    telefono VARCHAR(20) NULL,
	direccion VARCHAR(255) NULL,
	fecha_ingreso DATE NOT NULL DEFAULT CURRENT_TIMESTAMP,
    password VARCHAR(255) 
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150),
    email VARCHAR(100),
    telefono VARCHAR(50),
    deuda DECIMAL(10,2) DEFAULT 0.00
);

CREATE TABLE proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150),
    descripcion TEXT,
    porcentaje_avance INT DEFAULT 0,
    cliente_id INT,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

CREATE TABLE tareas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion TEXT,
    estado ENUM('pendiente', 'en_proceso', 'completada') DEFAULT 'pendiente',
    proyecto_id INT,
    encargado_id INT,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id),
    FOREIGN KEY (encargado_id) REFERENCES usuarios(id)
);











INSERT INTO clientes (nombre, email, telefono, deuda) VALUES
('TechNova Solutions S.A.C.', 'contacto@technova.com', '987654321', 1500.00),
('InnovaDigital S.R.L.', 'ventas@innovadigital.pe', '945321789', 0.00),
('RedNet Perú E.I.R.L.', 'soporte@rednet.pe', '989812345', 320.50),
('Grupo Alpha Tech S.A.C.', 'info@alphatech.com', '923456789', 780.00),
('SoftLink Global S.A.', 'admin@softlinkglobal.com', '956789321', 0.00),
('AndesCode E.I.R.L.', 'contacto@andcode.pe', '965432178', 234.20),
('Soluciones Sigma S.A.C.', 'gerencia@sigmasoluciones.pe', '974123456', 1420.90),
('BitWare Technologies S.R.L.', 'ventas@bitware.com', '951258369', 0.00),
('Global IT Services S.A.C.', 'servicio@globalit.com', '998877665', 970.75),
('Digital Andes Corp.', 'contacto@digitalandes.com', '933112233', 500.00);








ALTER TABLE usuarios ADD foto VARCHAR(255) DEFAULT NULL;
ALTER TABLE tareas ADD COLUMN fecha_inicio DATE NULL AFTER estado;
ALTER TABLE tareas ADD COLUMN fecha_fin DATE NULL AFTER fecha_inicio;


ALTER TABLE proyectos
ADD COLUMN fecha_inicio DATE NULL AFTER descripcion,
ADD COLUMN fecha_fin DATE NULL AFTER fecha_inicio;


ALTER TABLE usuarios
ADD COLUMN edad INT,
ADD COLUMN ciudad VARCHAR(100),
ADD COLUMN genero VARCHAR(20);






ALTER TABLE tareas
DROP FOREIGN KEY tareas_ibfk_2;

ALTER TABLE tareas
ADD CONSTRAINT tareas_ibfk_2
FOREIGN KEY (encargado_id) REFERENCES usuarios(id)
ON DELETE SET NULL;





INSERT INTO usuarios (nombre, apellido, email, rol, telefono, direccion, fecha_ingreso, password, edad, ciudad, genero) VALUES
('Juan', 'Pérez', 'juan.perez@tec.com', 'admin', '987654321', 'Av. Primavera 123', '2024-06-28', 'hashedpassword1', 32, 'Lima', 'masculino'),
('María', 'Gómez', 'maria.gomez@tec.com', 'empleado', '912345678', 'Calle Los Rosales 456', '2024-06-27', 'hashedpassword2', 28, 'Arequipa', 'femenino'),
('Pedro', 'López', 'pedro.lopez@tec.com', 'empleado', '923456789', 'Jr. Los Pinos 789', '2024-06-26', 'hashedpassword3', 35, 'Cusco', 'masculino'),
('Ana', 'Martínez', 'ana.martinez@tec.com', 'empleado', '934567890', 'Av. La Marina 321', '2024-06-25', 'hashedpassword4', 26, 'Trujillo', 'femenino'),
('Luis', 'Torres', 'luis.torres@tec.com', 'empleado', '945678901', 'Calle Lima 654', '2024-06-24', 'hashedpassword5', 30, 'Piura', 'masculino'),
('Lucía', 'Vargas', 'lucia.vargas@tec.com', 'empleado', '956789012', 'Pasaje Sol 987', '2024-06-23', 'hashedpassword6', 24, 'Chiclayo', 'femenino'),
('Carlos', 'Ramírez', 'carlos.ramirez@tec.com', 'empleado', '967890123', 'Av. Tacna 123', '2024-06-22', 'hashedpassword7', 29, 'Huancayo', 'masculino'),
('Diana', 'Flores', 'diana.flores@tec.com', 'empleado', '978901234', 'Calle Cuzco 456', '2024-06-21', 'hashedpassword8', 33, 'Iquitos', 'femenino'),
('Jorge', 'Silva', 'jorge.silva@tec.com', 'empleado', '989012345', 'Av. Puno 789', '2024-06-20', 'hashedpassword9', 27, 'Puno', 'masculino'),
('Camila', 'Mendoza', 'camila.mendoza@tec.com', 'empleado', '900123456', 'Jr. Surco 321', '2024-06-19', 'hashedpassword10', 25, 'Tacna', 'femenino'),
('Ricardo', 'Reyes', 'ricardo.reyes@tec.com', 'empleado', '911234567', 'Av. Sol 123', '2024-06-18', 'hashedpassword11', 31, 'Lima', 'masculino'),
('Valeria', 'Ortega', 'valeria.ortega@tec.com', 'empleado', '922345678', 'Calle Luna 456', '2024-06-17', 'hashedpassword12', 23, 'Arequipa', 'femenino'),
('Mateo', 'Suárez', 'mateo.suarez@tec.com', 'empleado', '933456789', 'Jr. Marte 789', '2024-06-16', 'hashedpassword13', 34, 'Cusco', 'masculino'),
('Andrea', 'Fernández', 'andrea.fernandez@tec.com', 'empleado', '944567890', 'Av. Venus 321', '2024-06-15', 'hashedpassword14', 29, 'Trujillo', 'femenino'),
('Gabriel', 'Rojas', 'gabriel.rojas@tec.com', 'empleado', '955678901', 'Calle Saturno 654', '2024-06-14', 'hashedpassword15', 32, 'Piura', 'masculino'),
('Mónica', 'Morales', 'monica.morales@tec.com', 'empleado', '966789012', 'Pasaje Neptuno 987', '2024-06-13', 'hashedpassword16', 28, 'Chiclayo', 'femenino'),
('Fernando', 'Castillo', 'fernando.castillo@tec.com', 'empleado', '977890123', 'Av. Plutón 123', '2024-06-12', 'hashedpassword17', 36, 'Huancayo', 'masculino'),
('Paola', 'Salazar', 'paola.salazar@tec.com', 'empleado', '988901234', 'Calle Tierra 456', '2024-06-11', 'hashedpassword18', 24, 'Iquitos', 'femenino'),
('Daniel', 'Mora', 'daniel.mora@tec.com', 'empleado', '999012345', 'Jr. Marte 789', '2024-06-10', 'hashedpassword19', 35, 'Puno', 'masculino'),
('Karina', 'Cruz', 'karina.cruz@tec.com', 'empleado', '900123456', 'Av. Luna 321', '2024-06-09', 'hashedpassword20', 26, 'Tacna', 'femenino'),
('Alonso', 'Ruiz', 'alonso.ruiz@tec.com', 'empleado', '911234567', 'Calle Sol 123', '2024-06-08', 'hashedpassword21', 31, 'Lima', 'masculino'),
('Vanessa', 'Paredes', 'vanessa.paredes@tec.com', 'empleado', '922345678', 'Av. Surco 456', '2024-06-07', 'hashedpassword22', 28, 'Arequipa', 'femenino'),
('Diego', 'Campos', 'diego.campos@tec.com', 'empleado', '933456789', 'Jr. Surco 789', '2024-06-06', 'hashedpassword23', 27, 'Cusco', 'masculino'),
('Natalia', 'Ríos', 'natalia.rios@tec.com', 'empleado', '944567890', 'Av. Olivos 321', '2024-06-05', 'hashedpassword24', 25, 'Trujillo', 'femenino'),
('Martín', 'Arias', 'martin.arias@tec.com', 'empleado', '955678901', 'Calle Robles 654', '2024-06-04', 'hashedpassword25', 29, 'Piura', 'masculino'),
('Claudia', 'Luna', 'claudia.luna@tec.com', 'empleado', '966789012', 'Pasaje Palmeras 987', '2024-06-03', 'hashedpassword26', 30, 'Chiclayo', 'femenino'),
('Álvaro', 'Navarro', 'alvaro.navarro@tec.com', 'empleado', '977890123', 'Av. Cedros 123', '2024-06-02', 'hashedpassword27', 32, 'Huancayo', 'masculino'),
('Flor', 'Campos', 'flor.campos@tec.com', 'empleado', '988901234', 'Calle Sauces 456', '2024-06-01', 'hashedpassword28', 27, 'Iquitos', 'femenino'),
('Oscar', 'Rivera', 'oscar.rivera@tec.com', 'empleado', '999012345', 'Jr. Laureles 789', '2024-05-31', 'hashedpassword29', 28, 'Puno', 'masculino');






INSERT INTO tareas (descripcion, estado, proyecto_id, encargado_id, fecha_inicio, fecha_fin) VALUES
-- Fase de Análisis y Planificación
('Reunión inicial con el cliente para levantamiento de requisitos', 'pendiente', 1, 2, '2025-06-02', '2025-06-02'),
('Elaborar documento de especificación de requisitos (SRS)', 'pendiente', 1, 3, '2025-06-03', '2025-06-06'),
('Definir alcance y cronograma del proyecto', 'pendiente', 1, 3, '2025-06-07', '2025-06-08'),
('Crear wireframes de las principales pantallas', 'pendiente', 1, 4, '2025-06-09', '2025-06-12'),
('Validar prototipo con el cliente', 'pendiente', 1, 2, '2025-06-13', '2025-06-14'),

-- Fase de Diseño
('Diseñar la base de datos relacional en MySQL', 'pendiente', 1, 4, '2025-06-15', '2025-06-18'),
('Crear diagrama entidad-relación (DER)', 'pendiente', 1, 4, '2025-06-19', '2025-06-20'),
('Diseñar la interfaz de usuario (UI)', 'pendiente', 1, 5, '2025-06-21', '2025-06-25'),
('Definir roles y permisos de usuario', 'pendiente', 1, 5, '2025-06-26', '2025-06-27'),

-- Fase de Desarrollo
('Configurar entorno de desarrollo', 'pendiente', 1, 6, '2025-06-28', '2025-06-28'),
('Implementar módulo de autenticación de usuarios', 'pendiente', 1, 6, '2025-06-29', '2025-07-01'),
('Programar módulo de gestión de productos (CRUD)', 'pendiente', 1, 7, '2025-07-02', '2025-07-08'),
('Programar módulo de gestión de proveedores', 'pendiente', 1, 7, '2025-07-09', '2025-07-11'),
('Programar módulo de entradas y salidas de stock', 'pendiente', 1, 7, '2025-07-12', '2025-07-17'),
('Implementar alertas de stock mínimo', 'pendiente', 1, 7, '2025-07-18', '2025-07-19'),
('Generar reportes en PDF y Excel', 'pendiente', 1, 8, '2025-07-20', '2025-07-22'),
('Implementar panel de administración con estadísticas', 'pendiente', 1, 8, '2025-07-23', '2025-07-26'),
('Realizar pruebas unitarias de los módulos', 'pendiente', 1, 6, '2025-07-27', '2025-07-30'),

-- Fase de Pruebas
('Crear casos de prueba para cada módulo', 'pendiente', 1, 6, '2025-07-31', '2025-08-02'),
('Realizar pruebas funcionales y de seguridad', 'pendiente', 1, 6, '2025-08-03', '2025-08-06'),
('Corregir bugs y optimizar código', 'pendiente', 1, 7, '2025-08-07', '2025-08-10'),
('Validar desempeño con datos reales', 'pendiente', 1, 2, '2025-08-11', '2025-08-12'),

-- Fase de Implementación
('Desplegar aplicación en servidor de producción', 'pendiente', 1, 6, '2025-08-13', '2025-08-13'),
('Capacitar al personal de la tienda', 'pendiente', 1, 2, '2025-08-14', '2025-08-15'),
('Elaborar manual de usuario', 'pendiente', 1, 5, '2025-08-16', '2025-08-17'),
('Hacer entrega oficial del sistema', 'pendiente', 1, 2, '2025-08-18', '2025-08-18'),

-- Fase de Mantenimiento
('Monitorear funcionamiento del sistema', 'pendiente', 1, 6, '2025-08-19', '2025-10-03'),
('Atender solicitudes de soporte', 'pendiente', 1, 6, '2025-08-19', '2025-10-03'),
('Aplicar actualizaciones y mejoras', 'pendiente', 1, 7, '2025-09-01', '2025-10-03');


INSERT INTO tareas (descripcion, estado, proyecto_id, encargado_id, fecha_inicio, fecha_fin) VALUES
('Reunión inicial con el cliente', 'pendiente', 1, 2, '2025-06-02', '2025-06-02'),
('Levantamiento de requisitos', 'pendiente', 1, 2, '2025-06-03', '2025-06-04'),
('Diseño base de datos', 'pendiente', 1, 3, '2025-06-05', '2025-06-07'),
('Desarrollo módulo productos', 'pendiente', 1, 4, '2025-06-08', '2025-06-12'),
('Desarrollo módulo proveedores', 'pendiente', 1, 4, '2025-06-13', '2025-06-16'),
('Alertas de stock mínimo', 'pendiente', 1, 5, '2025-06-17', '2025-06-18'),
('Reportes PDF/Excel', 'pendiente', 1, 5, '2025-06-19', '2025-06-21'),
('Pruebas unitarias', 'pendiente', 1, 6, '2025-06-22', '2025-06-24'),
('Despliegue en servidor', 'pendiente', 1, 6, '2025-06-25', '2025-06-25'),
('Capacitación y entrega final', 'pendiente', 1, 2, '2025-06-26', '2025-06-27'),
('Mantenimiento y soporte', 'pendiente', 1, 6, '2025-06-28', '2025-07-05');


INSERT INTO tareas (descripcion, estado, proyecto_id, encargado_id, fecha_inicio, fecha_fin) VALUES
('Reunión inicial con stakeholders', 'pendiente', 2, 1, '2025-07-02', '2025-07-03'),
('Diseño del flujo de soporte y base de conocimiento', 'pendiente', 2, 2, '2025-07-04', '2025-07-08'),
('Maquetación del portal web (HTML, CSS, Bootstrap)', 'pendiente', 2, 3, '2025-07-09', '2025-07-15'),
('Implementación del sistema de registro de tickets', 'pendiente', 2, 4, '2025-07-16', '2025-07-25'),
('Desarrollo del módulo de seguimiento de tickets', 'pendiente', 2, 5, '2025-07-26', '2025-08-05'),
('Integración del chat en tiempo real', 'pendiente', 2, 6, '2025-08-06', '2025-08-20'),
('Creación de la base de conocimiento y FAQ dinámicas', 'pendiente', 2, 7, '2025-08-21', '2025-08-31'),
('Pruebas de carga y usabilidad', 'pendiente', 2, 8, '2025-09-01', '2025-09-10'),
('Capacitación a agentes de soporte', 'pendiente', 2, 9, '2025-09-11', '2025-09-15'),
('Ajustes finales y puesta en producción', 'pendiente', 2, 10, '2025-09-16', '2025-10-02');


INSERT INTO tareas (descripcion, estado, proyecto_id, encargado_id, fecha_inicio, fecha_fin) VALUES
('Análisis de requerimientos y definición de funcionalidades', 'pendiente', 3, 1, '2025-07-07', '2025-07-09'),
('Diseño de prototipo web y app móvil', 'pendiente', 3, 2, '2025-07-10', '2025-07-14'),
('Configuración de base de datos y relaciones', 'pendiente', 3, 3, '2025-07-15', '2025-07-18'),
('Desarrollo de módulo de registro y login de usuarios', 'pendiente', 3, 4, '2025-07-19', '2025-07-26'),
('Programación del sistema de reservas de clases', 'pendiente', 3, 5, '2025-07-27', '2025-08-02'),
('Integración de pagos en línea (API de pagos)', 'pendiente', 3, 6, '2025-08-03', '2025-08-10'),
('Implementación de notificaciones por correo y push', 'pendiente', 3, 7, '2025-08-11', '2025-08-15');