<?php
session_start();

// Check of da gebruikers zijn ingelodg
if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Beveiligde pagina</title>
</head>
<body>
    <h1>Welkom op de beveiligde pagina</h1>
    <p>Ingelogd als: <?php echo htmlspecialchars($_SESSION['username']); ?></p>
    <p>Login-tijd: <?php echo htmlspecialchars($_SESSION['login_time']); ?></p>

    <p><a href="logout.php">Uitloggen</a></p>
</body>
</html>
