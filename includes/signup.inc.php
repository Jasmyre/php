<?php

declare(strict_types=1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";


    try {
        require_once "dbh.inc.php";
        require_once "signup_model.inc.php";
        require_once "signup_contr.inc.php";

        // ERROR HANDLERS
        $errors = [];

        if (is_input_empty($username, $password, $email)) {
            $errors["empty_input"] = "Input fields cannot be empty.";
        }
        if (is_email_invalid($email)) {
            $errors["invalid_email"] = "Invalid email format.";
        }
        if (is_username_taken($pdo, $username)) {
            $errors["username_taken"] = "Username is already taken.";
        }
        if (is_email_registered($pdo, $email)) {
            $errors["email_registered"] = "Email is already registered.";
        }

        require_once "config_session.inc.php";

        if ($errors) {
            $_SESSION["error_signup"] = $errors;

            $signupData = [
                "username"=> $username,
                "email"=> $email,
            ];
            
            $_SESSION["signup_data"] = $signupData;

            header("Location: ../signup.php");
            die();
        }

        create_user($pdo, $username, $email, $password);
        
        header("Location: ../signup.php?signup=success");

        $pdo = null;
        $stmt = null;

        die();
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: ../signup.php");
    die();
}