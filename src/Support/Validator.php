<?php
declare(strict_types=1);

namespace App\Support;

final class Validator
{
    private array $errors = [];

    public function required(array $data, array $fields): self
    {
        foreach ($fields as $field => $label) {
            if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                $this->errors[$field] = $label . ' là bắt buộc.';
            }
        }
        return $this;
    }

    public function email(string $value, string $field = 'email'): self
    {
        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->errors[$field] = 'Email không hợp lệ.';
        }
        return $this;
    }

    public function numericRange(string $value, float $min, float $max, string $field, string $label): self
    {
        if (!is_numeric($value) || (float) $value < $min || (float) $value > $max) {
            $this->errors[$field] = $label . ' không hợp lệ.';
        }
        return $this;
    }

    public function oneOf(string $value, array $allowed, string $field, string $label): self
    {
        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] = $label . ' không hợp lệ.';
        }
        return $this;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }
}
