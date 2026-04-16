<?php
session_start();
require 'config.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Vul alle velden in.';
    } else {
        // Bestaat gebruikersnaam al?
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = 'Gebruikersnaam bestaat al.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hash]);
            $success = 'Registratie gelukt. Je kunt nu inloggen.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Registreren</title>
</head>
<body>
    <h1>Registreren</h1>

    <?php foreach ($errors as $e): ?>
        <p style="color:red;"><?php echo htmlspecialchars($e); ?></p>
    <?php endforeach; ?>

    <?php if ($success): ?>
        <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Gebruikersnaam:
            <input type="text" name="username">
        </label><br>
        <label>Wachtwoord:
            <input type="password" name="password">
        </label><br>
        <button type="submit">Registreren</button>
    </form>

    <p><a href="login.php">Naar login</a></p>
</body>
</html>
