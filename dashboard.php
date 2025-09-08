<?php

session_start();

if (empty($_SESSION["user_id"])){
    header('Location: login.php');
    exit();
}

$user_name = $_SESSION["username"] ?? "Foydalanuvchi";
?>

<!doctype html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card p-3">
                <h3>Assalomu Alaykum! <?= $user_name?> aka.</h3>
                <h5>Bu sizning profilingiz.</h5>
                <hr>
                <p>Profildan <a href="logout.php">Chiqib ketish</a></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
