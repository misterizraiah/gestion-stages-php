<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Identifiants incorrects';
    } else {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $conn = new mysqli('localhost', 'root', '', 'gestion_stages');
            $conn->set_charset('utf8mb4');

            $stmt = $conn->prepare('SELECT * FROM utilisateurs WHERE email = ? AND password = MD5(?)');
            $stmt->bind_param('ss', $email, $password);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $_SESSION['user'] = $user;
                $stmt->close();
                $conn->close();

                header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php'));
                exit;
            }

            $error = 'Identifiants incorrects';
            $stmt->close();
            $conn->close();
        } catch (mysqli_sql_exception $exception) {
            error_log('Login database error: ' . $exception->getMessage());
            $error = 'Le service de connexion est temporairement indisponible.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestion de Stages</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h1>📚 Gestion de Stages</h1>
            <p class="subtitle">Plateforme L1 SIO</p>
            
            <?php if (isset($error)): ?>
                <div class="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Email :</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe :</label>
                    <input type="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn">Connexion</button>
            </form>
            
            <div class="login-info">
                <p><strong>Comptes de test :</strong></p>
                <ul>
                    <li>Admin : admin@school.fr / admin123</li>
                    <li>Étudiant : alice@school.fr / pass123</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
