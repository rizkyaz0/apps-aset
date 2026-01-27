<?php

namespace Core;

class Middleware
{
    public static function handle($roles)
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        if (is_array($roles)) {
            if (!in_array($_SESSION['user']['role'], $roles)) {
                http_response_code(403);
                echo "403 Forbidden";
                exit;
            }
        }
    }
}
