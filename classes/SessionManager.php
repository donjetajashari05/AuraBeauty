<?php
class SessionManager {
    public static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function setSession($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function getSession($key) {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : null;
    }

    public static function destroySession() {
        session_start();
        session_unset();
        session_destroy();
    }

    public static function setCookie($key, $value, $expiry = 86400) {
        setcookie($key, $value, time() + $expiry, "/");
    }

    public static function getCookie($key) {
        return isset($_COOKIE[$key]) ? $_COOKIE[$key] : null;
    }

    public static function deleteCookie($key) {
        setcookie($key, "", time() - 3600, "/");
    }


    public static function isAdmin() {
        return self::getSession('role') === 'admin';
    }

    // Kontrollon nëse përdoruesi është klient
    public static function isClient() {
        return self::getSession('role') === 'client';
    }


    
}
?>
