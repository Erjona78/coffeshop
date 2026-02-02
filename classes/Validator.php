<?php
class Validator
{
    private array $errors = [];

    public function validate(array $rules, array $data): bool
    {
        $this->errors = [];
        foreach ($rules as $field => $ruleString) {
            $ruleList = explode('|', $ruleString);
            $value = trim($data[$field] ?? '');
            foreach ($ruleList as $rule) {
                $param = null;
                if (strpos($rule, ':') !== false) {
                    [$rule, $param] = explode(':', $rule, 2);
                }
                if ($rule === 'required' && empty($value)) {
                    $this->errors[$field] = "Fusha $field eshte e detyrueshme.";
                    break;
                }
                if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field] = "Email jo valid.";
                    break;
                }
                if ($rule === 'min' && strlen($value) < (int)$param) {
                    $this->errors[$field] = "Minimum $param karaktere.";
                    break;
                }
                if ($rule === 'confirmed' && ($data[$field . '_confirmation'] ?? '') !== $value) {
                    $this->errors[$field] = "Fjalekalimet nuk perputhen.";
                    break;
                }
            }
        }
        return empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
