<?php
// Connexion PDO
$host = 'localhost';
$dbname = 'duologioutai';
$user = 'root';
$pass = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Fonctions d'enrichissement
function exposant($texte) {
    return preg_replace('/(\d{1,2})ème/', '$1<sup>ème</sup>', $texte);
}

function italiqueSuccessManager($texte) {
    return str_ireplace('Success Manager', '<i>Success Manager</i>', $texte);
}

function surlignerMotsCles($texte) {
    $mots = ['association', 'cousine', 'marié', 'coach', 'Asperger'];
    foreach ($mots as $mot) {
        $texte = preg_replace("/(" . preg_quote($mot, '/') . ")/i", '<span style="color:darkblue;font-weight:bold;">$1</span>', $texte);
    }
    return $texte;
}

function enrichirInfos($texte) {
    $texte = italiqueSuccessManager($texte);
    $texte = surlignerMotsCles($texte);
    return nl2br(htmlspecialchars($texte));
}

function lienReseau($url, $icone) {
    if (empty($url)) return '';
    return '<a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener noreferrer"><i class="fab fa-' . $icone . '"></i></a>';
}

function colorerInfos($duologistique) {
    $id = $duologistique['id'];
    $couleurs = [
        1 => [ 'Profession' => 'orange', 'Résidence' => 'orange', 'Situation matrimoniale' => 'orange', 'date de naissance' => 'red', 'Facebook' => 'orange', 'LinkedIn' => 'orange', 'Instagram' => 'red', 'tik-tok' => 'red', 'Youtube' => 'readdir', 'Infos complémentaires' => 'green' ],
        2 => [ 'Profession' => 'red', 'Résidence' => 'orange', 'Situation matrimoniale' => 'orange', 'date de naissance' => 'orange', 'Facebook' => 'orange', 'LinkedIn' => 'orange', 'Instagram' => 'orange', 'tik-tok' => 'red', 'Youtube' => 'red', 'Infos complémentaires' => 'green' ],
        ];
    return $couleurs[$id] ?? [];
}

$sql = "SELECT * FROM duologistique ORDER BY id DESC";
$stmt = $db->query($sql);
$duologistique = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste du duo logistique</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.tablesorter/2.31.3/js/jquery.tablesorter.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f7f7f7; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; }
        img { max-width: 100px; max-height: 100px; }
        i.fab { font-size: 1.2em; margin-right: 5px; }
        i.fa-facebook { color: #1877f2; }
        i.fa-linkedin { color: #0a66c2; }
        i.fa-instagram { color: #e1306c; }
        i.fa-youtube { color: #ff0000; }
        @media screen and (max-width: 768px) {
            table, thead, tbody, th, td, tr { display: block; }
            th, td { width: 100%; }
        }
    </style>
</head>
<body>
    <h1>Liste des membres du duo logistique enregistrés</h1>
    <?php if (count($duologistique) === 0): ?>
        <p>Aucun duologistique trouvé.</p>
    <?php else: ?>
        <table class="tablesorter">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Cliché</th>
                    <th>Code</th>
                    <th>Profession</th>
                    <th>Résidence</th>
                    <th>Date de naissance</th>
                    <th>Situation matrimoniale</th>
                    <th>Réseaux</th>
                    <th>Infos complémentaires</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($duologistique as $duologistique): ?>
                    <?php $couleurs = colorerInfos($duologistique); ?>
                    <tr>
                        <td><?= htmlspecialchars($duologistique['id']) ?></td>
                        <td><?= htmlspecialchars($duologistique['Nom']) ?></td>
                        <td><?= htmlspecialchars($duologistique['Prénom']) ?></td>
                        <td>
                            <?php if (!empty($duologistique['cliché'])): ?>
                                <img src="data:image/jpeg;base64,<?= base64_encode($duologistique['cliché']) ?>" alt="Photo">
                            <?php else: ?>
                                Aucune image
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($duologistique['code']) ?></td>
                        <td style="background-color:<?= $couleurs['Profession'] ?? 'inherit' ?>"><?= htmlspecialchars($duologistique['profession']) ?></td>
                        <td style="background-color:<?= $couleurs['Résidence'] ?? 'inherit' ?>"><?= exposant(htmlspecialchars($duologistique['Résidence'])) ?></td>
                        <td style="background-color:<?= $couleurs['date de naissance'] ?? 'inherit' ?>"><?= htmlspecialchars($duologistique['date de naissance']) ?></td>
                        <td style="background-color:<?= $couleurs['Situation matrimoniale'] ?? 'inherit' ?>"><?= htmlspecialchars($duologistique['Situation matrimoniale']) ?></td>
                        <td>
                            <span style="background-color:<?= $couleurs['Facebook'] ?? 'inherit' ?>;padding:1px;">
                                <?= lienReseau($duologistique['Facebook'], 'facebook') ?>
                            </span>
                            <span style="background-color:<?= $couleurs['LinkedIn'] ?? 'inherit' ?>;padding:1px;">
                                <?= lienReseau($duologistique['LinkedIn'], 'linkedin') ?>
                            </span>
                            <span style="background-color:<?= $couleurs['Instagram'] ?? 'inherit' ?>;padding:1px;">
                                <?= lienReseau($duologistique['Instagram'], 'instagram') ?>
                            </span>
                            <span style="background-color:<?= $couleurs['Youtube'] ?? 'inherit' ?>;padding:1px;">
                                <?= lienReseau($duologistique['Youtube'], 'youtube') ?>
                            </span>
                        </td>
                        <td style="background-color:<?= $couleurs['Infos complémentaires'] ?? 'inherit' ?>"><?= enrichirInfos($duologistique['Infos complémentaires']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <script>
        $(document).ready(function() {
            $("table").tablesorter();
        });
    </script>
	<p><a href="logout.php">Se déconnecter</a></p>
</body>
</html>
