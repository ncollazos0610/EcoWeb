-- Create on 20250903
-- Fill Database: dbtiendaeco

USE dbtiendaeco;

INSERT INTO roles (id_rol, nombre_rol) VALUES
(1, 'Admin'),
(2, 'Cliente');

INSERT INTO generos (id_genero, nombre_genero) VALUES
(1, 'Masculino'),
(2, 'Femenino'),
(3, 'Otro'); 

INSERT INTO usuarios VALUES
('100', 'Daniel Felipe Sanchez', 'flopez@unicomfacauca.edu.co', '2106', 'Calle Falsa 123', '321-765', 1, 1),
('101', 'Farid Valencia Vega', 'fvalencia@unicomfacauca.edu.co', '3234', 'Avenida Siempre Viva 742', '323-482', 2, 1),
('102', 'Dahiany Idrobo', 'didrobo@unicomfacauca.edu.co', '1060', 'Boulevard Central 456', '305-407', 1, 2),
('103', 'Daniela Rozo', 'drozo@unicomfacauca.edu.co', '5714', 'Calle del Sol 789', '320-489', 2, 2);
-- Note: Passwords are in plain text for simplicity; in a real application, use hashed passwords.

INSERT INTO marcas (id_marca, nombre_marca) VALUES
(1, 'Cepillo'),
(2, 'Hilo dental'),
(3, 'Jabon'),
(4, 'Pomitos');

INSERT INTO productos VALUES
('1', 'Cepillo', 'Cepillo elaborado con mango de bambú y cerdas suaves biodegradables', 5000, 60, 1),
('2', 'Hilo Dental', 'Hilo Dental biodegradable con cera natural, libre de plásticos y presentado en envase reutilizable', 10000, 7, 2),
('3', 'Jabon', 'Jabón artesanal elaborado con ingredientes orgánicos y aceites esenciales', 15000, 4, 3),
('4', 'Pomitos', 'Discos reutilizables elaborados con algodón orgánico', 20000, 8, 4);

    INSERT INTO imagenes VALUES
    ('cepillo.jpg', 1),
    ('hilodental.jpg', 2),
    ('jabon.jpg', 3),
    ('pomitos.jpg', 4);