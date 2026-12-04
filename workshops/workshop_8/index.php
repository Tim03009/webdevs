 <?php include __DIR__ . "/Includes/header.php"; ?>

<?php
$producten = [
    [
        "afbeelding" => "workshops/workshop%201/images/zip%201.png",
        "naam" => "Zip SP | Zwart | 50cc 4t",
        "prijs" => "€ 3.699,-",
        "detail" => "zip-zwart.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%202.png",
        "naam" => "Zip SP | Fully Forged Carbon | 180cc 2t",
        "prijs" => "€ 10.000,-",
        "detail" => "zip-carbon.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%203.png",
        "naam" => "Zip SP | Blauw | 80cc 4t",
        "prijs" => "€ 3.699,-",
        "detail" => "zip-blauw.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%204.png",
        "naam" => "Zip SP | Zwart met Roze | 50cc 4t",
        "prijs" => "€ 3.499,-",
        "detail" => "zip-zwart-roze.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%205.png",
        "naam" => "Zip SP | Wit met Zwart | 70cc 2t",
        "prijs" => "€ 3.999,-",
        "detail" => "zip-5.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%206.png",
        "naam" => "Zip SP | Zwart met Rood | 172cc stage 3",
        "prijs" => "€ 4.999,-",
        "detail" => "zip-6.php",
    ],
];
?>

    <main>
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
                        <option value="" disabled selected>Kies een scooter</option>
                        <?php foreach ($producten as $product) { ?>
                        <option value="<?php echo htmlspecialchars($product['naam'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($product['naam'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <button type="submit" class="submit-button">Bestelling versturen</button>
            </form>
        </section>

        <img class="hero" src="workshops/workshop%201/images/achtergrond.png" alt="Scootzz scooter webshop">
        <section class="scooters" aria-labelledby="scooters-title">
            <h2 id="scooters-title">Onze Zip scooters</h2>
            <!-- Parent: de flexbox die de scooterkaartjes naast elkaar zet. -->
            <div class="scooter-list">
                <?php foreach ($producten as $product) { ?>
                <article class="scooter-card">
                    <img src="<?php echo htmlspecialchars($product['afbeelding'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['naam'], ENT_QUOTES, 'UTF-8'); ?>">
                    <h3><?php echo htmlspecialchars($product['naam'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars($product['prijs'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <a class="detail-button" href="<?php echo htmlspecialchars($product['detail'], ENT_QUOTES, 'UTF-8'); ?>">Bekijk informatie</a>
                </article>
                <?php } ?>
            </div>
        </section>
    </main>
    <?php include __DIR__ . "/Includes/footer.php"; ?>