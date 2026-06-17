<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper {
    private static $secret_key = "my_super_secret_key_which_is_extremely_long_and_secure_123456";
    private static $algorithm = "HS256";

    public static function generateToken($username, $role) {
        $issuedAt = time();
        $expire = $issuedAt + 3600; // 1 hour expiration
        $payload = [
            'iss' => 'webbanhang',
            'aud' => 'webbanhang',
            'iat' => $issuedAt,
            'exp' => $expire,
            'username' => $username,
            'role' => $role
        ];
        return JWT::encode($payload, self::$secret_key, self::$algorithm);
    }

    public static function validateToken($token) {
        try {
            $decoded = JWT::decode($token, new Key(self::$secret_key, self::$algorithm));
            return (array)$decoded;
        } catch (Exception $e) {
            return null; // Invalid or expired
        }
    }

    public static function getBearerToken() {
        $headers = self::getAuthorizationHeader();
        if (!empty($headers)) {
            if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
                return $matches[1];
            }
        }
        return null;
    }

    private static function getAuthorizationHeader() {
        $headers = null;
        if (isset($_SERVER['Authorization'])) {
            $headers = trim($_SERVER["Authorization"]);
        } else if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
        } else if (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
            if (isset($requestHeaders['Authorization'])) {
                $headers = trim($requestHeaders['Authorization']);
            }
        }
        return $headers;
    }

    public static function requireAuth() {
        $token = self::getBearerToken();
        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized: Missing token']);
            exit;
        }
        $payload = self::validateToken($token);
        if (!$payload) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized: Invalid or expired token']);
            exit;
        }
        return $payload;
    }

    public static function requireAdmin() {
        $payload = self::requireAuth();
        if ($payload['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden: Admin access required']);
            exit;
        }
        return $payload;
    }
}
?>
