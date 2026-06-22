# API REST - Copa Libertadores

## Descripción

Esta API REST fue desarrollada para la materia Web 2 (TUDAI 2026).

La API permite consultar y gestionar equipos de fútbol almacenados en la base de datos `libertadores_db`. Utiliza PHP, MySQL y devuelve respuestas en formato JSON.

---

## Base URL

```txt
http://localhost:8080/TPE-Web2/router.php?resource=
```

---

# Endpoints

## Obtener todos los equipos

Obtiene la colección completa de equipos.

### Request

```http
GET /equipos
```

### Ejemplo

```txt
http://localhost:8080/TPE-Web2/router.php?resource=equipos
```

### Respuesta

```json
[
  {
    "id_equipo": 4,
    "nombre": "Boca Juniors",
    "pais": "Argentina"
  }
]
```

### Código de respuesta

```txt
200 OK
```

---

## Obtener un equipo por ID

Obtiene un equipo específico a partir de su identificador.

### Request

```http
GET /equipos/{id}
```

### Ejemplo

```txt
http://localhost:8080/TPE-Web2/router.php?resource=equipos/4
```

### Respuesta

```json
{
  "id_equipo": 4,
  "nombre": "Boca Juniors",
  "pais": "Argentina",
  "estadio": "La Bombonera",
  "anio_fundacion": 1905,
  "copas_libertadores": 6,
  "director_tecnico": "Miguel Ángel Russo",
  "apodo_club": "Xeneize"
}
```

### Código de respuesta

```txt
200 OK
```

---

## Filtrar equipos por país

Permite obtener únicamente los equipos pertenecientes a un país determinado.

### Request

```http
GET /equipos?pais=Argentina
```

### Ejemplo

```txt
http://localhost:8080/TPE-Web2/router.php?resource=equipos&pais=Argentina
```

### Respuesta

```json
[
  {
    "id_equipo": 4,
    "nombre": "Boca Juniors"
  },
  {
    "id_equipo": 5,
    "nombre": "River Plate"
  }
]
```

### Código de respuesta

```txt
200 OK
```

---

## Crear un nuevo equipo

Permite agregar un nuevo equipo a la base de datos.

### Request

```http
POST /equipos
```

### URL

```txt
http://localhost:8080/TPE-Web2/router.php?resource=equipos
```

### Body (JSON)

```json
{
  "nombre": "Peñarol",
  "pais": "Uruguay",
  "estadio": "Campeón del Siglo",
  "anio_fundacion": 1891,
  "copas_libertadores": 5,
  "director_tecnico": "Diego Aguirre",
  "apodo_club": "Carbonero"
}
```

### Respuesta

```json
{
  "id_equipo": 8,
  "nombre": "Peñarol",
  "pais": "Uruguay",
  "estadio": "Campeón del Siglo",
  "anio_fundacion": 1891,
  "copas_libertadores": 5,
  "director_tecnico": "Diego Aguirre",
  "apodo_club": "Carbonero"
}
```

### Código de respuesta

```txt
201 Created
```

---

# Manejo de errores

## ID inválido

### Respuesta

```json
{
  "error": "El ID debe ser numerico"
}
```

### Código

```txt
400 Bad Request
```

---

## Equipo inexistente

### Respuesta

```json
{
  "error": "Equipo no encontrado"
}
```

### Código

```txt
404 Not Found
```

---

## JSON inválido o incompleto

### Respuesta

```json
{
  "error": "Faltan datos obligatorios"
}
```

### Código

```txt
400 Bad Request
```

---

# Tecnologías utilizadas

* PHP 8
* MySQL / MariaDB
* Apache
* JSON
* Thunder Client / Postman

---

# Integrantes

* Agustín Giano
* Victoria Dobler
