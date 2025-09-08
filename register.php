<?php
session_start();
require "database.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST"){

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    if ($name === "") $errors[] = "Ism kiriting";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email kiriting";
    if (strlen($password) < 6) $errors[] = "Parol kamida 6 ta belgidan iborat bo'lishi kerak";
    if ($password !== $confirm) $errors[] = "Parollar mos emas.";

    if (empty($errors)){

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);

        if ($stmt->fetch()){
            $errors = "Bu email allaqachon ro'yhatdan o'tgan";
        }else{
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (name, email,
            password_hash) VALUES (:name, :email, :password_hash)");
            $insert->execute(["name" => $name, "email" => $email, "password_hash" => $password_hash]);

            $_SESSION["user_id"] = $pdo->lastInsertId();
            $_SESSION["username"] = $name;

            header("Location: dashboard.php");
            exit;
        }
    }
}

?>

<!doctype html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <?php if (!empty($errors)): ?>
        <ul style="color:red;">
            <?php foreach($errors as $e): ?>
                <li><?=htmlspecialchars($e)?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-3 col-lg-4 col-md-5 col-sm-8">
            <h3 class="my-3 text-center">Registratsiya</h3>
            <form action="" method="POST" class="card shadow-lg p-4">
                <label for="ism">Ism:</label>
                <input type="text" placeholder="Ism" name="name" value="<?= htmlspecialchars($name ?? "")?>" id="ism" class="form-control mb-2 mt-1">
                <label for="email">Email:</label>
                <input type="email" placeholder="Email" name="email" value="<?= htmlspecialchars($email ?? "")?>" id="email" class="form-control mb-2 mt-1">
                <label for="pass">Parol:</label>
                <input type="password" placeholder="Parol" name="password" id="pass" class="form-control mb-2 mt-1">
                <label for="pass_hash">Parolni tekshirish:</label>
                <input type="password" placeholder="Parol" name="confirm" id="pass_hash" class="form-control mb-2 mt-1">
                <button type="submit" class="btn btn-primary mt-2">Registratsiya</button>

                <div class="d-flex align-items-center justify-content-center mt-2">
                    <div class="border-bottom border-secondary mt-1 w-100"></div>
                    <a href="login.php" class="d-inline-block p-2">Login</a>
                    <div class="border-bottom border-secondary mt-1 w-100"></div>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>