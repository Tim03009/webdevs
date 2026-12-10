<?php
$scooters = [
    "Zip SP | Zwart | 50cc 4t",
    "Zip SP | Fully Forged Carbon | 180cc 2t",
    "Zip SP | Blauw | 80cc 4t",
    "Zip SP | Zwart met Roze | 50cc 4t",
    "Zip SP | Wit met Zwart | 70cc 2t",
    "Zip SP | Zwart met Rood | 172 stage 3 2t",
];

$gekozenScooter = is_string($_GET["scooter"] ?? null) ? trim($_GET["scooter"]) : "";

include __DIR__ . "/Includes/header.php";
?>

<main class="order-page">
    <section class="form-section" aria-labelledby="form-title">
        <h2 id="form-title">Scooter bestellen</h2>
        <form class="formulier" action="bedankt.php" method="post">
            <div class="form-row">
                <label for="voornaam">Voornaam</label>
                <input type="text" id="voornaam" name="voornaam" placeholder="Uw voornaam" required>
            </div>

            <div class="form-row">
                <label for="achternaam">Achternaam</label>
                <input type="text" id="achternaam" name="achternaam" placeholder="Uw achternaam" required>
            </div>

            <div class="form-row">
                <label for="email">Uw Email</label>
                <input type="email" id="email" name="email" placeholder="voorbeeld@email.com" required>
            </div>

            <div class="form-row">
                <label for="scooter">Welke scooter?</label>
                <select id="scooter" name="scooter" required>
                    <option value="" disabled <?php echo $gekozenScooter === "" ? "selected" : ""; ?>>Kies een scooter</option>
                    <?php foreach ($scooters as $scooter) { ?>
                    <option value="<?php echo htmlspecialchars($scooter, ENT_QUOTES, "UTF-8"); ?>" <?php echo $gekozenScooter === $scooter ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars($scooter, ENT_QUOTES, "UTF-8"); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" class="submit-button">Bestelling versturen</button>
        </form>
    </section>
</main>

<?php include __DIR__ . "/Includes/footer.php"; ?>
