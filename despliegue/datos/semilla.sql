CREATE DATABASE IF NOT EXISTS semilla;

USE semilla;



CREATE TABLE categorias (
	id INT AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(100) not null UNIQUE
);

CREATE TABLE reclamos(
	id INT AUTO_INCREMENT PRIMARY KEY,
	titulo VARCHAR(200) NOT NULL,
	categoria_id INT NOT NULL,
	estado ENUM('abierto', 'en_proceso', 'cerrado') NOT NULL,
	creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);
INSERT INTO categorias (nombre) VALUES
('alumbrado'),
('aseo'),
('vialidad');
INSERT INTO reclamos (titulo, categoria_id, estado) VALUES
('Luminaria apagada en calle Prat', 1, 'abierto'),
('Poste con cables sueltos', 1, 'en_proceso'),
('Basura acumulada en la plaza', 2, 'abierto'),
('Bache en avenida principal', 3, 'cerrado'),
('Semaforo sin funcionar', 3, 'en_proceso');
