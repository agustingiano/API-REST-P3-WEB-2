# API REST - Copa Libertadores P3

API RESTful desarrollada que permite gestionar los equipos sudamericanos que participan en la Copa Libertadores.

 **Agustín Giano**A
 **Victoria**B


* **Usuario:** `webadmin`
* **Contraseña:** `admin`


## ENDPOINTS

#### Obtener Token de Autenticación:

* **GET /api/token** Genera un token JWT valido por 1 hora para usar en rutas que requieren autorizacion.

**GET /api/equipos**

Descripcion: Devuelve la lista de equipos. Soporta paginacion, ordenamiento y filtrado por categoria.

QueryParams:

page (int): Numero de pagina (Default: 1).
limit (int): Cantidad de resultados por pagina (Default: 10).

sort (string): Campo por el cual ordenar (ej: copas_libertadores).
order (string): Dirección del orden, ASC o DESC.

categoria (int): ID de la categoría (país) para filtrar.

Ej de uso: GET /api/equipos?categoria=1&sort=copas_libertadores&order=DESC&page=1&limit=5
Respuesta Exitosa (200 OK):


Obtener un Equipo por ID
**GET /api/equipos/:id**

Descripcion: Devuelve un unico equipo segun el ID especificado en la URL.
Ejemplo: GET /api/equipos/1

**Endopints Protegidos**
Todos los siguientes endpoints requieren autorizacion enviadas en el header de la peticion http

* crear un equipo
Endpoint: POST /api/equipos

Descripcion: Crea un nuevo equipo en el sistema.

* Modificar un Equipo
Endpoint: PUT /api/equipos/:id

Descripcion: Reemplaza completamente la informacion de un equipo existente.

Ejemplo: PUT /api/equipos/2
(todos los campos son obligatorios)
Respuesta exitosa: 200 OK (Devuelve el equipo modificado).

* Eliminar un Equipo
Endpoint: DELETE /api/equipos/:id

Descripcion: Elimina un equipo por id de la base de datos de forma permanente.

Ejemplo: DELETE /api/equipos/5

Respuesta Exitosa: 200 OK