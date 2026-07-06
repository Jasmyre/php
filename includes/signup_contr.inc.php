<?php

declare(strict_types=1);

/**
 * Check if any of the input fields are empty.
 * @param string $username
 * @param string $password
 * @param string $email
 * @return bool
 */
function is_input_empty(string $username, string $password, string $email) {
    return empty($username) || empty($password) || empty($email);
}

/**
 * Check if the email format is valid.
 * @param string $email
 * @return bool
 */
function is_email_invalid(string $email) {
    return !filter_var($email, FILTER_VALIDATE_EMAIL);
}

function is_username_taken(object $pdo, string $username) {
    if (get_username($pdo, $username)) {
        return true;
    } else {
        return false;
    }
}

function is_email_registered(object $pdo, string $email) {
    if (get_email($pdo, $email)) {
        return true;
    } else {
        return false;
    }
}

function create_user(object $pdo, string $username, string $email, string $password) {
    set_user($pdo, $username, $email, $password);
}