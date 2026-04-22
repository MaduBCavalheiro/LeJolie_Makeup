<?php
    class Session {
        private static $timeout = 600;

        public static function start() {
            if (self::isStarted()) {
                session_start();
            }
        }

        public static function isStarted() {
            return session_status() == PHP_SESSION_ACTIVE;
        }

        public static function set($key, $value) {
            $_SESSION[$key] = $value;
        }

        public static function get($key) {
            return $_SESSION[$key] ?? NULL;
        }

        public static function checkTimeout() {
            if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > self::$timeout)) {
                session_destroy();
                header("Location: /login"); // Ver isso aqui depois, zoado só desconectar o cara
            }
            $_SESSION['last_activity'] = time();
        }
    }
?>