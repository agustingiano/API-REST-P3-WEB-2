<?php
require_once './api/models/model.php';

class EquiposModel extends Model {

    public function getAllEquipos($sort = null, $order = 'ASC', $limit = 10, $offset = 0) {
        $sql = "SELECT e.*, c.nombre AS categoria_nombre FROM equipo e LEFT JOIN categoria c ON e.id_categoria = c.id_categoria";

        if ($sort) {
            $sql .= " ORDER BY $sort $order";
        }

        $sql .= " LIMIT $limit OFFSET $offset";

        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function getEquipoById($id) {
        $query = $this->db->prepare('
            SELECT e.*, c.nombre AS categoria_nombre 
            FROM equipo e 
            LEFT JOIN categoria c ON e.id_categoria = c.id_categoria 
            WHERE e.id_equipo = ?
        ');
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function insertEquipo($id_categoria, $nombre, $estadio, $anio_fundacion, $copas, $dt, $apodo, $escudo_url) {
        $query = $this->db->prepare('
            INSERT INTO equipo (id_categoria, nombre, estadio, anio_fundacion, copas_libertadores, director_tecnico, apodo_club, escudo_url) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $query->execute([$id_categoria, $nombre, $estadio, $anio_fundacion, $copas, $dt, $apodo, $escudo_url]);
        return $this->db->lastInsertId();
    }

    public function updateEquipo($id, $id_categoria, $nombre, $estadio, $anio_fundacion, $copas, $dt, $apodo, $escudo_url) {
        $query = $this->db->prepare('
            UPDATE equipo 
            SET id_categoria = ?, nombre = ?, estadio = ?, anio_fundacion = ?, copas_libertadores = ?, director_tecnico = ?, apodo_club = ?, escudo_url = ? 
            WHERE id_equipo = ?
        ');
        $query->execute([$id_categoria, $nombre, $estadio, $anio_fundacion, $copas, $dt, $apodo, $escudo_url, $id]);
    }

    public function deleteEquipo($id) {
        $query = $this->db->prepare('DELETE FROM equipo WHERE id_equipo = ?');
        $query->execute([$id]);
    }
}