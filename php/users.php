<?php
session_start();
require_once 'database.php';

function register_user($name, $email, $password) {
    global $link;

    $name = mysqli_real_escape_string($link, $name);
    $email = mysqli_real_escape_string($link, $email);
    $password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";

    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "sss", $param_name, $param_email, $param_password);

        $param_name = $name;
        $param_email = $email;
        $param_password = $password;

        if(mysqli_stmt_execute($stmt)){
            return true;
        } else{
            return false;
        }

        mysqli_stmt_close($stmt);
    }
    return false;
}

function login_user($email, $password) {
    global $link;

    $email = mysqli_real_escape_string($link, $email);

    $sql = "SELECT id, name, email, password FROM users WHERE email = ?";

    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "s", $param_email);
        $param_email = $email;

        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_store_result($stmt);

            if(mysqli_stmt_num_rows($stmt) == 1){
                mysqli_stmt_bind_result($stmt, $id, $name, $email, $hashed_password);
                if(mysqli_stmt_fetch($stmt)){
                    if(password_verify($password, $hashed_password)){
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["name"] = $name;
                        $_SESSION["email"] = $email;
                        return true;
                    }
                }
            }
        }
        mysqli_stmt_close($stmt);
    }
    return false;
}

function is_logged_in() {
    return isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
}

function logout_user() {
    $_SESSION = array();
    session_destroy();
}
?>