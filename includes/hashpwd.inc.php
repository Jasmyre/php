<?php

$sensitive_data = "Jasmyre";
$salt = bin2hex(random_bytes(16)); // Generate random salt
$pepper = "MySecretPepper"; // Define a secret pepper (should be kept secure)

$data_to_hash = $salt . $sensitive_data . $pepper; // Combine salt, sensitive data, and pepper
$hash = hash("sha256", $data_to_hash); // Hash the combined data using SHA-256ww

