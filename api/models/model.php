<?php
require_once './config.php'; 

class Model {
    protected $db;

    public function __construct() {
        $this->createDatabaseIfNotExists();
        $this->db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->deploy();
    }

    private function createDatabaseIfNotExists() {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8", DB_USER, DB_PASS);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    }

    private function deploy() {
      
        $this->db->exec("CREATE TABLE IF NOT EXISTS usuarios (id INT(11) AUTO_INCREMENT PRIMARY KEY, email VARCHAR(50) NOT NULL, password VARCHAR(255) NOT NULL)");
        $this->db->exec("CREATE TABLE IF NOT EXISTS categoria (id_categoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100) NOT NULL, imagen_url VARCHAR(255) DEFAULT NULL)");
        $this->db->exec("CREATE TABLE IF NOT EXISTS equipo (id_equipo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_categoria INT UNSIGNED NULL, nombre VARCHAR(100) NOT NULL, estadio VARCHAR(100) NOT NULL, anio_fundacion INT NOT NULL, copas_libertadores INT NOT NULL, director_tecnico VARCHAR(100) NOT NULL, apodo_club VARCHAR(50) DEFAULT NULL, escudo_url VARCHAR(255) DEFAULT NULL, FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria) ON DELETE SET NULL)");

     
        $this->db->exec("CREATE TABLE IF NOT EXISTS comentarios (
            id_comentario INT AUTO_INCREMENT PRIMARY KEY,
            id_equipo INT UNSIGNED NOT NULL,
            usuario VARCHAR(100) NOT NULL,
            texto TEXT NOT NULL,
            fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (id_equipo) REFERENCES equipo(id_equipo) ON DELETE CASCADE
        )");

        $queryUser = $this->db->query("SELECT COUNT(*) FROM usuarios");
        if ($queryUser->fetchColumn() == 0) {
            $hashAdmin = password_hash('admin', PASSWORD_DEFAULT);
            $this->db->exec("INSERT INTO usuarios (email, password) VALUES ('webadmin', '$hashAdmin')");
        }

        $queryCat = $this->db->query("SELECT COUNT(*) FROM categoria");
        if ($queryCat->fetchColumn() == 0) {
            $this->db->exec("INSERT INTO categoria (nombre, imagen_url) VALUES ('Argentina', NULL), ('Brasil', NULL), ('Colombia', NULL), ('Ecuador', NULL), ('Uruguay', NULL)");
            $this->db->exec("INSERT INTO equipo (id_categoria, nombre, estadio, anio_fundacion, copas_libertadores, director_tecnico, apodo_club, escudo_url) VALUES
                (1, 'River Plate', 'Monumental', 1901, 4, 'Marcelo Gallardo', 'Millonario', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/43/Club_Atl%C3%A9tico_River_Plate_logo.svg/250px-Club_Atl%C3%A9tico_River_Plate_logo.svg.png'),
                (1, 'Boca Juniors', 'La Bombonera', 1905, 6, 'Diego Martínez', 'Xeneize', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/41/CABJ70.png/250px-CABJ70.png'),
                (2, 'Palmeiras', 'Allianz Parque', 1914, 3, 'Abel Ferreira', 'Verdão', 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/60/SE_Palmeiras_2025_crest.png/250px-SE_Palmeiras_2025_crest.png'),
                (2, 'Flamengo', 'Maracaná', 1895, 3, 'Tite', 'Mengão', 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/96/Clube_de_Regatas_do_Flamengo_logo.svg/250px-Clube_de_Regatas_do_Flamengo_logo.svg.png'),
                (5, 'Peñarol', 'Campeón del Siglo', 1891, 5, 'Diego Aguirre', 'Manya', 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/26/Escudo-club-atletico-penarol.png/120px-Escudo-club-atletico-penarol.png')");
        }
    }
}