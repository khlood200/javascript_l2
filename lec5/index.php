<?php

session_start();
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users
            WHERE username = :username
            AND password = :password";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":username" => $username,
        ":password" => $password
    ]);

    $user = $stmt->fetch();

    if ($user) {
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["account_type"] = $user["account_type"];

        header("Location: lec5.php");
        exit;
    } else {
        $message = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eeeeee;
            margin: 0;
            padding-top: 100px;
        }

        .login-box {
            width: 350px;
            margin: auto;
            padding: 25px;
            background-color: white;
            border: 2px solid #333;
            text-align: center;
        }

        h2 {
            background-color: #4779c9;
            color: white;
            padding: 15px;
            margin-top: 0;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 8px 0;
            border: 2px solid #4779c9;
        }

        button {
            width: 96%;
            padding: 12px;
            margin-top: 12px;
            background-color: #00a651;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>تسجيل الدخول</h2>

    <form method="POST">
        <input
            type="text"
            name="username"
            placeholder="اسم المستخدم"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="كلمة المرور"
            required
        >

        <button type="submit">دخول</button>
    </form>

    <?php if ($message !== ""): ?>
        <div class="error">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>