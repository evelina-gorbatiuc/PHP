<?php
interface ValidatorInterface {
    public function validate(mixed $value, string $field): ?string;
}

class RequiredValidator implements ValidatorInterface {
    public function validate(mixed $value, string $field): ?string {
        return (is_null($value) || (is_string($value) && trim($value)==='')) 
            ? "Поле «{$field}» обязательно для заполнения." 
            : null;
    }
}

class MinLengthValidator implements ValidatorInterface {
    private int $min;
    public function __construct(int $min) { $this->min = $min; }
    public function validate(mixed $value, string $field): ?string {
        return (is_string($value) && mb_strlen(trim($value)) < $this->min)
            ? "Поле «{$field}» должно содержать минимум {$this->min} символов."
            : null;
    }
}

class MaxLengthValidator implements ValidatorInterface {
    private int $max;
    public function __construct(int $max) { $this->max = $max; }
    public function validate(mixed $value, string $field): ?string {
        return (is_string($value) && mb_strlen(trim($value)) > $this->max)
            ? "Поле «{$field}» не должно превышать {$this->max} символов."
            : null;
    }
}

class DateValidator implements ValidatorInterface {
    public function validate(mixed $value, string $field): ?string {
        if (!is_string($value) || trim($value)==='') return null;
        $date = \DateTime::createFromFormat('Y-m-d', $value);
        return (!$date || $date->format('Y-m-d')!==$value)
            ? "Поле «{$field}» должно содержать дату в формате ГГГГ-ММ-ДД."
            : null;
    }
}

class EnumValidator implements ValidatorInterface {
    private array $allowed;
    public function __construct(array $allowed) { $this->allowed = $allowed; }
    public function validate(mixed $value, string $field): ?string {
        return (is_string($value) && trim($value) !== '' && !in_array($value, $this->allowed, true))
            ? "Поле «{$field}» должно быть одним из: ".implode(', ', $this->allowed)."."
            : null;
    }
}

class RangeValidator implements ValidatorInterface {
    private int $min, $max;
    public function __construct(int $min,int $max){ $this->min=$min; $this->max=$max; }
    public function validate(mixed $value,string $field): ?string{
        $n = filter_var($value, FILTER_VALIDATE_INT);
        return ($n===false||$n<$this->min||$n>$this->max)
            ? "Поле «{$field}» должно быть числом от {$this->min} до {$this->max}."
            : null;
    }
}

class FormValidator {
    private array $rules = [];
    public function addRule(string $field, ValidatorInterface $v): self {
        $this->rules[$field][] = $v;
        return $this;
    }

    public function validate(array $data, array $labels=[]): array {
        $errors=[];
        foreach($this->rules as $f=>$validators){
            $val = $data[$f] ?? null;
            $label = $labels[$f] ?? $f;
            foreach($validators as $v) {
                if($err=$v->validate($val,$label)) { $errors[]=$err; break; }
            }
        }
        return $errors;
    }
}