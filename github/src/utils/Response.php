<?php

class Response {
    public static function json($data, $status = 200) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }

    public static function success($message, $data = null, $status = 200) {
        self::json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    public static function error($message, $data = null, $status = 400) {
        self::json([
            'success' => false,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    public static function redirect($path) {
        header("Location: $path");
        exit;
    }
}
