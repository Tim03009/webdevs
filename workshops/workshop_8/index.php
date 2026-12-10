<?php
// Haalt de bovenkant van de website erbij.
include __DIR__ . "/Includes/header.php";
?>

<?php
// Bewaart de gegevens van alle scooters, zodat ze hieronder getoond kunnen worden.
$producten = [
    [
        "afbeelding" => "workshops/workshop%201/images/zip%201.png",
        "naam" => "Zip SP | Zwart | 50cc 4t",
        "prijs" => "€ 3.999,-",
        "detail" => "zip-zwart.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%202.png",
        "naam" => "Zip SP | Fully Forged Carbon | 180cc 2t",
        "prijs" => "€ 9999,-",
        "detail" => "zip-carbon.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%203.png",
        "naam" => "Zip SP | Blauw | 80cc 4t",
        "prijs" => "€ 4.199,-",
        "detail" => "zip-blauw.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%204.png",
        "naam" => "Zip SP | Zwart met Roze | 50cc 4t",
        "prijs" => "€ 4.299,-",
        "detail" => "zip-zwart-roze.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%205.png",
        "naam" => "Zip SP | Wit met Zwart | 70cc 2t",
        "prijs" => "€ 4.999,-",
        "detail" => "zip-5.php",
    ],
    [
        "afbeelding" => "workshops/workshop%201/images/zip%206.png",
        "naam" => "Zip SP | Zwart met Rood | 172 stage 3 2t",
        "prijs" => "€ 3.999,-",
        "detail" => "zip-6.php",
    ],
];
?>

    <main>
        <!-- Toont een grote afbeelding boven de lijst met scooters. -->
        <img class="hero" src="workshops/workshop%201/images/achtergrond.png" alt="Scootzz scooter webshop">
        <!-- Dit deel laat alle scooters met hun foto, prijs en infoknop zien. -->
        <section class="scooters" aria-labelledby="scooters-title">
            <h2 id="scooters-title">Onze Zip scooters</h2>
            <div class="scooter-list">
                <!-- Herhaalt het kaartje voor elke scooter uit de lijst. -->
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
    <!-- Haalt de onderkant van de website erbij. -->
    <?php include __DIR__ . "/Includes/footer.php"; ?>