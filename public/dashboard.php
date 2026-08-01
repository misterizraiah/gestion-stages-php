<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'etudiant') {
    header('Location: login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'gestion_stages');
$id_user = $_SESSION['user']['id'];
$result = $conn->query("SELECT * FROM stages WHERE id_utilisateur = $id_user");
$stages = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestion de Stages</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>📚 Mes Stages</h1>
        <div>
            <span>Bienvenue, <?php echo $_SESSION['user']['prenom']; ?> <?php echo $_SESSION['user']['nom']; ?></span>
            <a href="logout.php" class="logout-btn">Déconnexion</a>
        </div>
    </nav>
    
    <div class="content">
        <?php if (count($stages) === 0): ?>
            <p>Aucun stage trouvé</p>
        <?php else: ?>
            <?php foreach ($stages as $stage): ?>
                <div class="card">
                    <h3><?php echo $stage['nom_entreprise']; ?></h3>
                    <p><strong>Intitulé :</strong> <?php echo $stage['intitule_stage']; ?></p>
                    <p><strong>Tuteur :</strong> <?php echo $stage['nom_tuteur']; ?></p>
                    <p><strong>Période :</strong> <?php echo $stage['date_debut']; ?> à <?php echo $stage['date_fin']; ?></p>
                    <p><strong>Statut :</strong> <span style="background: #e2e3e5; padding: 5px 10px; border-radius: 5px;"><?php echo $stage['statut']; ?></span></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>