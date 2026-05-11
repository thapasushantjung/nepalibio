<?php

namespace App\Core;

/**
 * Input validation helper.
 */
class Validator
{
    private array $errors = [];
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Validate data against rules.
     * Rules format: ['field' => 'required|email|min:3|max:255|unique:users,email|confirmed']
     */
    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $fieldRules = explode('|', $ruleString);
            $value = $data[$field] ?? null;
            $label = ucfirst(str_replace('_', ' ', $field));

            foreach ($fieldRules as $rule) {
                $params = [];
                if (str_contains($rule, ':')) {
                    [$rule, $paramStr] = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                }

                match ($rule) {
                    'required' => $this->validateRequired($field, $value, $label),
                    'email'    => $this->validateEmail($field, $value, $label),
                    'min'      => $this->validateMin($field, $value, (int)$params[0], $label),
                    'max'      => $this->validateMax($field, $value, (int)$params[0], $label),
                    'unique'   => $this->validateUnique($field, $value, $params[0], $params[1] ?? $field, $params[2] ?? null, $label),
                    'confirmed' => $this->validateConfirmed($field, $value, $data, $label),
                    'alpha_dash' => $this->validateAlphaDash($field, $value, $label),
                    'image'    => $this->validateImage($field, $label),
                    default    => null,
                };
            }
        }

        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    private function validateRequired(string $field, mixed $value, string $label): void
    {
        if ($value === null || $value === '' || (is_array($value) && empty($value))) {
            $this->errors[$field][] = "{$label} is required.";
        }
    }

    private function validateEmail(string $field, mixed $value, string $label): void
    {
        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = "{$label} must be a valid email address.";
        }
    }

    private function validateMin(string $field, mixed $value, int $min, string $label): void
    {
        if ($value && strlen($value) < $min) {
            $this->errors[$field][] = "{$label} must be at least {$min} characters.";
        }
    }

    private function validateMax(string $field, mixed $value, int $max, string $label): void
    {
        if ($value && strlen($value) > $max) {
            $this->errors[$field][] = "{$label} must not exceed {$max} characters.";
        }
    }

    private function validateUnique(string $field, mixed $value, string $table, string $column, ?string $exceptId, string $label): void
    {
        if (!$value) return;

        $sql = "SELECT COUNT(*) as cnt FROM {$table} WHERE {$column} = ?";
        $params = [$value];

        if ($exceptId) {
            $sql .= " AND id != ?";
            $params[] = $exceptId;
        }

        $result = $this->db->fetch($sql, $params);
        if ($result && $result['cnt'] > 0) {
            $this->errors[$field][] = "{$label} is already taken.";
        }
    }

    private function validateConfirmed(string $field, mixed $value, array $data, string $label): void
    {
        $confirmField = $field . '_confirmation';
        if ($value !== ($data[$confirmField] ?? null)) {
            $this->errors[$field][] = "{$label} confirmation does not match.";
        }
    }

    private function validateAlphaDash(string $field, mixed $value, string $label): void
    {
        if ($value && !preg_match('/^[a-zA-Z0-9_-]+$/', $value)) {
            $this->errors[$field][] = "{$label} may only contain letters, numbers, dashes, and underscores.";
        }
    }

    private function validateImage(string $field, string $label): void
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return;
        }

        $file = $_FILES[$field];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        if (!in_array($file['type'], $allowedTypes)) {
            $this->errors[$field][] = "{$label} must be an image (JPEG, PNG, WebP, or GIF).";
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            $this->errors[$field][] = "{$label} must not exceed 5MB.";
        }
    }
}
