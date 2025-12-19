<?php
class Security {
    
    public static function sanitize($data) {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = self::sanitize($value);
            }
        } else {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        }
        return $data;
    }
    
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    public static function validatePhone($phone) {
        return preg_match('/^[\+]?[0-9\s\-\(\)]{10,}$/', $phone);
    }
    
    public static function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    public static function validateCSRFToken($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            return false;
        }
        return true;
    }
    
    public static function rateLimit($key, $limit = 5, $timeout = 3600) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $cache_key = "ratelimit_{$key}_{$ip}";
        
        if (!isset($_SESSION[$cache_key])) {
            $_SESSION[$cache_key] = [
                'count' => 1,
                'time' => time()
            ];
            return true;
        }
        
        $data = $_SESSION[$cache_key];
        
        if (time() - $data['time'] > $timeout) {
            $_SESSION[$cache_key] = [
                'count' => 1,
                'time' => time()
            ];
            return true;
        }
        
        if ($data['count'] >= $limit) {
            return false;
        }
        
        $_SESSION[$cache_key]['count']++;
        return true;
    }
}
?>