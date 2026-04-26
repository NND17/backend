<?php

function validateJson($data) {
    if (!$data) {
        return "Invalid JSON";
    }
    return null;
}

function validateRequired($fields) {
    foreach ($fields as $field => $value) {
        if (!$value || $value === "") {
            return "$field is required";
        }
    }
    return null;
}

function validateEnum($value, $allowed, $fieldName) {
    if (!in_array($value, $allowed)) {
        return "Invalid $fieldName";
    }
    return null;
}