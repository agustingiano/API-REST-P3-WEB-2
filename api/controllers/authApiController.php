<?php
require_once './api/models/userModel.php';
require_once './libs/jwt/jwt.php';  

class AuthApiController {
    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    public function getToken($req, $res) {
        // TRUCO ANTI-XAMPP: Buscamos el header en todos los escondites posibles
        $auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? null;
        
        if (!$auth_header && function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            $auth_header = $headers['Authorization'] ?? null;
        }

        if (!$auth_header || strpos($auth_header, 'Basic ') !== 0) {
            return $res->json('Falta encabezado de autenticacion Basic', 401);
        }

        $auth_data = explode(' ', $auth_header)[1]; 
        $auth_data = base64_decode($auth_data); 
        $user_pass = explode(':', $auth_data);

        if (count($user_pass) != 2) {
            return $res->json('Formato de autenticacion invalido', 400);
        }

        $email = $user_pass[0];
        $password = $user_pass[1];
        
        // Validamos contra la base de datos
        $user = $this->model->getByEmail($email);

        if (!$user || !password_verify($password, $user->password)) {
            return $res->json('Credenciales invalidas', 401);
        }

        // si es valido se crea el TOKEN
        $payload = [
            'sub' => $user->id,          
            'email' => $user->email,     
            'role' => 'admin',           
            'iat' => time(),             
            'exp' => time() + 3600       
        ];

        $token = createJWT($payload);

        // Se lo devolvemos al cliente
        return $res->json(['token' => $token], 200);
    }
}