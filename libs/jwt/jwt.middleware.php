<?php

require_once __DIR__ . '/jwt.php';

class JWTMiddleware extends Middleware {
    public function run($request, $response) {
    $auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? null;
        
        if (!$auth_header && function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            $auth_header = $headers['Authorization'] ?? null;
        }
        
        if (!$auth_header) {
            return;
        }

        $auth_header = explode(' ', $auth_header); // ["Bearer", "un.token.firma"]
        if(count($auth_header) != 2) {
            return;
        }
        if($auth_header[0] != 'Bearer') {
            return;
        }
        
        $jwt = $auth_header[1];
        $request->user = validateJWT($jwt);
    }
}