<?php
declare(strict_types=1);

namespace App\Core;

final class Validator
{
    public static function validate(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $ruleLine) {
            $value = trim((string) ($data[$field] ?? ''));
            foreach (explode('|', $ruleLine) as $rule) {
                if ($rule === 'required' && $value === '') $errors[$field][] = 'Required';
                if ($rule === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) $errors[$field][] = 'Invalid email';
                if (str_starts_with($rule, 'min:') && strlen($value) < (int) substr($rule, 4)) $errors[$field][] = 'Too short';
            }
        }
        return $errors;
    }

    public static function clean(string $value): string
    {
        return trim(strip_tags($value));
    }
}
