<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Tiny validation helper. Returns translated field errors keyed by field name.
 */
final class Validate
{
    /**
     * @param array<string, mixed> $data
     * @param array<string, string> $rules field => rule string
     * @return array<string, string>
     */
    public static function check(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $rule) {
            $parts = explode('|', $rule);
            $value = $data[$field] ?? '';
            $value = is_scalar($value) ? trim((string) $value) : '';
            $label = self::label($field);

            if (in_array('required', $parts, true) && $value === '') {
                $errors[$field] = "{$label} is required.";
                continue;
            }
            if ($value === '') {
                continue;
            }
            foreach ($parts as $part) {
                if ($part === 'required') {
                    continue;
                }
                if (str_starts_with($part, 'min:')) {
                    $min = (int) substr($part, 4);
                    if (mb_strlen($value) < $min) {
                        $errors[$field] = "{$label} must be at least {$min} characters.";
                    }
                } elseif (str_starts_with($part, 'max:')) {
                    $max = (int) substr($part, 4);
                    if (mb_strlen($value) > $max) {
                        $errors[$field] = "{$label} must be at most {$max} characters.";
                    }
                } elseif ($part === 'email') {
                    if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
                        $errors[$field] = "{$label} must be a valid email address.";
                    }
                } elseif ($part === 'numeric') {
                    if (!is_numeric($value)) {
                        $errors[$field] = "{$label} must be a number.";
                    }
                } elseif ($part === 'integer') {
                    if (filter_var($value, FILTER_VALIDATE_INT) === false) {
                        $errors[$field] = "{$label} must be a whole number.";
                    }
                } elseif ($part === 'date') {
                    $parsed = date_parse($value);
                    if ($parsed['error_count'] > 0 || !checkdate($parsed['month'] ?? 0, $parsed['day'] ?? 0, $parsed['year'] ?? 0)) {
                        $errors[$field] = "{$label} must be a valid date.";
                    }
                } elseif (str_starts_with($part, 'in:')) {
                    $allowed = explode(',', substr($part, 3));
                    if (!in_array($value, $allowed, true)) {
                        $errors[$field] = "{$label} is not a valid option.";
                    }
                }
            }
        }
        return $errors;
    }

    public static function label(string $field): string
    {
        return ucfirst(str_replace('_', ' ', $field));
    }

    public static function str(array $data, string $key): string
    {
        $value = $data[$key] ?? '';
        return is_scalar($value) ? trim((string) $value) : '';
    }

    public static function int(array $data, string $key, int $default = 0): int
    {
        $value = self::str($data, $key);
        return $value === '' ? $default : (int) $value;
    }

    public static function float(array $data, string $key): float
    {
        $value = self::str($data, $key);
        return $value === '' ? 0.0 : (float) $value;
    }
}
