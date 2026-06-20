<?php
require_once './api/models/equiposModel.php';

class EquiposApiController {
    private $model;

    public function __construct() {
        $this->model = new EquiposModel();
    }

    // GET /api/equipos
    public function getAll($req, $res) {
        $sort = $req->query->sort ?? null;
        $order = strtoupper($req->query->order ?? 'ASC');

        // Matemática de la paginación
        $page = (int) ($req->query->page ?? 1);
        $limit = (int) ($req->query->limit ?? 10); 
        
        if ($page <= 0) $page = 1;
        if ($limit <= 0) $limit = 10;
        $offset = ($page - 1) * $limit;

        // Whitelist
        if ($sort) {
            $columnasPermitidas = [
                'id_equipo', 'id_categoria', 'nombre', 'estadio', 
                'anio_fundacion', 'copas_libertadores', 'director_tecnico', 'apodo_club'
            ];
            if (!in_array($sort, $columnasPermitidas)) {
                return $res->json("El campo de ordenamiento '$sort' no es valido", 400);
            }
            if ($order !== 'ASC' && $order !== 'DESC') {
                $order = 'ASC';
            }
        }

        $equipos = $this->model->getAllEquipos($sort, $order, $limit, $offset);
        return $res->json($equipos, 200);
    }

    // GET /api/equipos/:id
    public function get($req, $res) {
        $id = $req->params->id;
        $equipo = $this->model->getEquipoById($id);
        
        if (!$equipo) {
            return $res->json("El equipo con el id=$id no existe", 404);
        }
        
        return $res->json($equipo, 200);
    }

    // POST /api/equipos
    public function create($req, $res) {
        // se verifica token
        if (!$req->user) {
            return $res->json("No autorizado. Necesitas un token valido.", 401);
        }

        $nombre = $req->body->nombre ?? null;
        $estadio = $req->body->estadio ?? null;
        $anio = $req->body->anio_fundacion ?? null;
        $copas = $req->body->copas_libertadores ?? 0;
        $dt = $req->body->director_tecnico ?? null;
        $apodo = $req->body->apodo_club ?? null;
        $escudo = $req->body->escudo_url ?? null;
        $id_categoria = $req->body->id_categoria ?? null;

        if (empty($nombre) || empty($estadio) || empty($anio) || empty($dt) || empty($id_categoria)) {
            return $res->json('Falta completar datos obligatorios', 400);
        }

        $id = $this->model->insertEquipo($id_categoria, $nombre, $estadio, $anio, $copas, $dt, $apodo, $escudo);
        
        $equipoNuevo = $this->model->getEquipoById($id);
        return $res->json($equipoNuevo, 201);
    }

    // PUT /api/equipos/:id
    public function update($req, $res) {
        // se verifica token
        if (!$req->user) {
            return $res->json("No autorizado. Necesitas un token valido.", 401);
        }

        $id = $req->params->id;
        $equipo = $this->model->getEquipoById($id);
        
        if (!$equipo) {
            return $res->json("El equipo con el id=$id no existe", 404);
        }

        $nombre = $req->body->nombre ?? null;
        $estadio = $req->body->estadio ?? null;
        $anio = $req->body->anio_fundacion ?? null;
        $copas = $req->body->copas_libertadores ?? null;
        $dt = $req->body->director_tecnico ?? null;
        $apodo = $req->body->apodo_club ?? null;
        $escudo = $req->body->escudo_url ?? null;
        $id_categoria = $req->body->id_categoria ?? null;

        if (empty($nombre) || empty($estadio) || empty($anio) || empty($dt) || empty($id_categoria)) {
            return $res->json('Falta completar datos obligatorios', 400);
        }

        $this->model->updateEquipo($id, $id_categoria, $nombre, $estadio, $anio, $copas, $dt, $apodo, $escudo);
        
        $equipoActualizado = $this->model->getEquipoById($id);
        return $res->json($equipoActualizado, 200);
    }

    // DELETE /api/equipos/:id
    public function delete($req, $res) {
        // se verifica token
        if (!$req->user) {
            return $res->json("No autorizado. Necesitas un token valido.", 401);
        }

        $id = $req->params->id;
        $equipo = $this->model->getEquipoById($id);
        
        if (!$equipo) {
            return $res->json("El equipo con el id=$id no existe", 404);
        }

        $this->model->deleteEquipo($id);
        return $res->json("El equipo con el id=$id se elimino exitosamente", 200);
    }
}