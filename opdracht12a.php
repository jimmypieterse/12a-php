<?php
// Databasegegevens
$host = "localhost";
$user = "root";
$pass = "";
$db   = "school";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    die("Database fout: " . $mysqli->connect_error);
}

// --- Cijfer toevoegen ---
if (isset($_POST['toevoegen'])) {
    $leerling = $_POST['leerling'];
    $cijfer   = $_POST['cijfer'];

    if (!empty($leerling) && !empty($cijfer)) {
        $stmt = $mysqli->prepare("INSERT INTO cijfers (leerlingen, cijfers) VALUES (?, ?)");
        $stmt->bind_param("sd", $leerling, $cijfer);
        $stmt->execute();
        $stmt->close();
    }
}

// --- Cijfer verwijderen ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $mysqli->query("DELETE FROM cijfers WHERE id = $id");
}

// --- Gegevens ophalen ---
$result = $mysqli->query("SELECT * FROM cijfers ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Cijfersysteem</title>
    <style>
        table { border-collapse: collapse; width: 400px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #eee; }
        form { margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>Cijfer toevoegen</h2>

<form method="post">
    Leerling: <input type="text" name="leerling" required>
    Cijfer: <input type="number" step="0.1" name="cijfer" required>
    <button type="submit" name="toevoegen">Toevoegen</button>
</form>

<h2>Overzicht cijfers</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Leerling</th>
        <th>Cijfer</th>
        <th>Actie</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['leerlingen']) ?></td>
            <td><?= $row['cijfers'] ?></td>
            <td>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Weet je zeker dat je dit cijfer wilt verwijderen?')">
                    Verwijderen
                </a>
            </td>
        </tr>
    <?php endwhile; ?>

</table>

</body>
</html>
