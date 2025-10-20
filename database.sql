-- CREAR BASE DE DATOS
CREATE DATABASE IF NOT EXISTS app_db;
USE app_db;

-- TABLA DE USUARIOS (Para Login)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    activo BOOLEAN DEFAULT TRUE,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- INSERTAR USUARIO INICIAL (Email: admin@app.com, Contraseña: 123456)
INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES
('Admin General', 'admin@gmail.com', '123456', 'admin');
('user', 'admin@gmail.com', '123456', 'usuario');