<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'gestion_stages');
$result = $conn->query('SELECT * FROM stages');
$stages = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestion de Stages</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>⚙️ Admin Panel</h1>
        <div>
            <span>Admin <?php echo $_SESSION['user']['nom']; ?></span>
            <a href="logout.php" class="logout-btn">Déconnexion</a>
        </div>
    </nav>
    
    <div class="content">
        <h2>Tous les Stages</h2>
        <table>
            <thead>
                <tr>
                    <th>Entreprise</th>
                    <th>Intitulé</th>
                    <th>Tuteur</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stages as $stage): ?>
                    <tr>
                        <td><?php echo $stage['nom_entreprise']; ?></td>
                        <td><?php echo $stage['intitule_stage']; ?></td>
                        <td><?php echo $stage['nom_tuteur']; ?></td>
                        <td><span style="background: #e2e3e5; padding: 5px 10px; border-radius: 5px;"><?php echo $stage['statut']; ?></span></td>
                        <td>
                            <form method="POST" action="update.php" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $stage['id']; ?>">
                                <button type="submit" name="action" value="valide" class="btn-success">Valider</button>
                                <button type="submit" name="action" value="rejete" class="btn-danger">Rejeter</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>