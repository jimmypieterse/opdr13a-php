<?php
session_start();
require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Vul alle velden in.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login OK → sessie zetten
            $_SESSION['logged_in'] = true;
            $_SESSION['username']  = $user['username'];
            $_SESSION['login_time'] = date('Y-m-d H:i:s');

            header('Location: index.php');
            exit;
        } else {
            // Login fout → sessie leegmaken
            $_SESSION['logged_in'] = false;
            unset($_SESSION['username'], $_SESSION['login_time']);
            $errors[] = 'Onjuiste gebruikersnaam of wachtwoord.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen</title>
</head>
<body>
    <h1>Inloggen</h1>

    <?php foreach ($errors as $e): ?>
        <p style="color:red;"><?php echo htmlspecialchars($e); ?></p>
    <?php endforeach; ?>

    <form method="post">
        <label>Gebruikersnaam:
            <input type="text" name="username">
        </label><br>
        <label>Wachtwoord:
            <input type="password" name="password">
        </label><br>
        <button type="submit">Inloggen</button>
    </form>

    <p><a href="register.php">Nog geen account? Registreer</a></p>
</body>
</html>
