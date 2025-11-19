<?php

class Validator {
    private static $errors = [];

    public static function email($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function username($username) {
        return preg_match('/^[a-zA-Z0-9_-]{3,20}$/', $username);
    }

    public static function password($password) {
        return strlen($password) >= 6;
    }

    public static function required($value) {
        return !empty(trim($value));
    }

    public static function minLength($value, $length) {
        return strlen($value) >= $length;
    }

    public static function maxLength($value, $length) {
        return strlen($value) <= $length;
    }

    public static function validate($data, $rules) {
        self::$errors = [];

        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? '';

            foreach ($rule as $validation => $params) {
                if ($validation === 'required' && !self::required($value)) {
                    self::$errors[$field] = "$field is required";
                } elseif ($validation === 'email' && $params && !self::email($value)) {
                    self::$errors[$field] = "Invalid email format";
                } elseif ($validation === 'username' && $params && !self::username($value)) {
                    self::$errors[$field] = "Username must be 3-20 characters, alphanumeric";
                } elseif ($validation === 'password' && $params && !self::password($value)) {
                    self::$errors[$field] = "Password must be at least 6 characters";
                }
            }
        }

        return empty(self::$errors);
    }

    public static function getErrors() {
        return self::$errors;
    }
}
