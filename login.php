<?php
session_start();
require "database.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"]?? "";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "To'g'ri email kiriting.";
    if (strlen($password) < 6) $errors[] = "Parol kamida 6ta belgidan iborat bo'lishi kerak";

    if (empty($errors)){
        $stmt = $pdo->prepare("SELECT id, name, password_hash FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password_hash"])){
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["name"];

            header("location: dashboard.php");
            exit();
        }else{
            $errors[] = "Email yoki parol noto'g'ri";
        };

    };
};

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
        <ul class="alert alert-danger">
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
            <h3 class="my-3 text-center">Login</h3>
            <form action="" method="POST" class="card shadow-lg p-4">
                <label for="email">Email:</label>
                <input type="email" placeholder="Email" name="email" value="<?= htmlspecialchars($email ?? "")?>" id="email" class="form-control mb-2 mt-1">
                <label for="pass">Parol:</label>
                <input type="password" placeholder="Parol" name="password" id="pass" class="form-control mb-2 mt-1">
                <button type="submit" class="btn btn-primary mt-2">Kirish</button>

                <div class="d-flex align-items-center justify-content-center mt-2">
                    <div class="border-bottom border-secondary mt-1 w-100"></div>
                    <a href="register.php" class="d-inline-block p-2">Register</a>
                    <div class="border-bottom border-secondary mt-1 w-100"></div>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
