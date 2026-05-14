<?php

namespace PiamStudio\Light\Core;

/**
 * A lightweight validation engine that checks input data against a set of
 * predefined rules and aggregates descriptive error messages for failed constraints.
 */
class Validator {

    /** @var array Stores validation error messages indexed by their respective field names. */
    private $errors = [];

    /**
     * Iterates through a provided ruleset to evaluate input data, populating
     * the internal error registry if any constraints are violated.
     * * @param array $data The associative array of input values to be validated.
     * @param array $rules An associative array defining validation constraints per field.
     * @return bool True if all data passes validation, false if errors were encountered.
     */
    public function validate(array $data, array $rules): bool {
        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;

            foreach ($fieldRules as $rule) {
                $this->applyRule($field, $value, $rule);
            }
        }
        return empty($this->errors);
    }

    /**
     * Executes individual logic for specific validation rules such as 'required',
     * 'min length', or 'numeric' types, and logs failures to the error collection.
     * * @param string $field The name of the input field being checked.
     * @param mixed $value The actual value provided for the field.
     * @param string $rule The specific rule string (e.g., 'required' or 'min:8').
     * @return void
     */
    private function applyRule($field, $value, $rule) {
        if ($rule === 'required' && (is_null($value) || $value === '')) {
            $this->errors[$field][] = "The $field field is required.";
        }
        if (str_starts_with($rule, 'min:')) {
            $min = (int) explode(':', $rule)[1];
            if (strlen($value) < $min) {
                $this->errors[$field][] = "The $field must be at least $min characters.";
            }
        }
        if ($rule === 'numeric' && !is_numeric($value)) {
            $this->errors[$field][] = "The $field must be a number.";
        }
    }

    /**
     * Retrieves the complete list of validation errors generated during
     * the last execution of the validate method.
     * * @return array An associative array of error messages grouped by field name.
     */
    public function getErrors(): array {
        return $this->errors;
    }
}
