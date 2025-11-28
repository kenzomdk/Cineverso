<?php
session_start();
require_once 'config.php';

if (isset($_POST['register-btn'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT email FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $check_email = $stmt->get_result();

    if ($check_email->num_rows > 0) {
        $_SESSION['alerts'][] = [
            "type" => "error",
            "message" => "Email já registrado!"
        ];
        $_SESSION['active_form'] = "register";
    } else {
        $stmt = $conn->prepare("INSERT INTO usuarios (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        
        if ($stmt->execute()) {
            $_SESSION['alerts'][] = [
                "type" => "success",
                "message" => "Conta criada com sucesso!"
            ];
            $_SESSION['active_form'] = "login";
        } else {
            $_SESSION['alerts'][] = [
                "type" => "error",
                "message" => "Erro ao criar conta. Tente novamente."
            ];
            $_SESSION['active_form'] = "register";
        }
    }
    
    $stmt->close();
    header("Location: index.php");
    exit();
}

if (isset($_POST['login-btn'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->num_rows > 0 ? $result->fetch_assoc() : null;

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['name'] = $user['name'];
        $_SESSION['alerts'][] = [
            "type" => "success",
            "message" => "Login realizado!"
        ];
        
    } else {
        $_SESSION['alerts'][] = [
            "type" => "error",
            "message" => "Email ou senha incorreto!"
        ];
        $_SESSION['active_form'] = "login";
    }

    $stmt->close();
    header("Location: index.php");
    exit();
}
?>