
<?php

require_once "php/tietokantayhteys.php";

// Harjoituksen lisääminen
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nimi = trim($_POST["nimi"]);
    $paivamaara = $_POST["paivamaara"];
    $kesto = (int) $_POST["kesto"];
    $kommentti = trim($_POST["kommentti"]);

    if ($nimi !== "" && $paivamaara !== "" && $kesto > 0) {

        $sql = "insert into harjoitukset
                (nimi, paivamaara, kesto, kommentti)
                VALUES (?, ?, ?, ?)";

        $stmt = $yhteys->prepare($sql);
        $stmt->bind_param("ssis", $nimi, $paivamaara, $kesto, $kommentti);

        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

// Harjoitusten hakeminen tietokannasta
$sql = "select * from harjoitukset ORDER BY paivamaara DESC";
$tulos = $yhteys->query($sql);

?>

<!DOCTYPE html>
<html lang="fi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treenipäiväkirja</title>
</head>

<body>

    <h1>Treenipäiväkirja</h1>

    <h2>Lisää harjoitus</h2>

    <form method="POST" action="">

        <label>Harjoituksen nimi:</label><br>
        <input type="text" name="nimi" required maxlength="100">
        <br><br>

        <label>Päivämäärä:</label><br>
        <input type="date" name="paivamaara" required>
        <br><br>

        <label>Kesto (minuutteina):</label><br>
        <input type="number" name="kesto" min="1" required>
        <br><br>

        <label>Kommentti:</label><br>
        <textarea name="kommentti"></textarea>
        <br><br>

        <button type="submit">Lisää harjoitus</button>

    </form>

    <h2>Tallennetut harjoitukset</h2>

    <?php if ($tulos->num_rows > 0): ?>

        <?php while ($harjoitus = $tulos->fetch_assoc()): ?>

            <div>
                <h3><?php echo htmlspecialchars($harjoitus["nimi"]); ?></h3>

                <p>Päivämäärä:
                    <?php echo htmlspecialchars($harjoitus["paivamaara"]); ?>
                </p>

                <p>Kesto:
                    <?php echo htmlspecialchars($harjoitus["kesto"]); ?> minuuttia
                </p>

                <p>Kommentti:
                    <?php echo htmlspecialchars($harjoitus["kommentti"]); ?>
                </p>
            </div>

            <hr>

        <?php endwhile; ?>

    <?php else: ?>

        <p>Ei vielä tallennettuja harjoituksia.</p>

    <?php endif; ?>

</body>
</html>
