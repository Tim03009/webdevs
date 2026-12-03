<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>scootzz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <h1>scootzz</h1>
        <div>
            <a href="#">Home</a>
            <a href="#scooters-title">Scooters</a>
            <a href="#">Onderdelen & Accessoires</a>
            <a href="#">Helmen</a>
            <a href="#">Contact</a>
            <a href="#">Over ons</a>

        </div>
    </nav>
    <main>
        <section class="form-section" aria-labelledby="form-title">
            <h2 id="form-title">Scooter bestellen</h2>
            <form class="formulier">
                <div class="form-row">
                    <label for="naam">Naam</label>
                    <input type="text" id="naam" name="naam" placeholder="Uw naam" required>
                </div>

                <div class="form-row">
                    <label for="email">Uw Email</label>
                    <input type="email" id="email" name="email" placeholder="voorbeeld@email.com" required>
                </div>

                <div class="form-row">
                    <label for="scooter">Welke scooter?</label>
                    <input type="text" id="scooter" name="scooter" placeholder="Vul zelf een scooter in" required>
                </div>

                <button type="submit" class="submit-button">Bestelling versturen</button>
            </form>
        </section>

        <img class="hero" src="workshops/workshop%201/images/achtergrond.png" alt="Scootzz scooter webshop">
        <section class="scooters" aria-labelledby="scooters-title">
            <h2 id="scooters-title">Onze Zip scooters</h2>
            <!-- Parent: de flexbox die de scooterkaartjes naast elkaar zet. -->
            <div class="scooter-list">
                <!-- Elk kaartje is een child met een foto, naam en prijs. -->
                <article class="scooter-card">
                    <img src="workshops/workshop%201/images/zip%201.png" alt="Zip scooter 1">
                    <h3>Zip SP | Zwart | 50cc 4t</h3>
                    <p>€ 3.699,-</p>
                    <a class="detail-button" href="zip-zwart.html">Bekijk informatie</a>
                </article>
                <article class="scooter-card">
                    <img src="workshops/workshop%201/images/zip%202.png" alt="Zip scooter 2">
                    <h3>Zip SP | Fully Forged Carbon | 180cc 2t </h3>
                    <p>€ 10.000,-</p>
                    <a class="detail-button" href="zip-carbon.html">Bekijk informatie</a>
                </article>
                <article class="scooter-card">
                    <img src="workshops/workshop%201/images/zip%203.png" alt="Zip scooter 3">
                    <h3>Zip SP | Blauw | 80cc 4t</h3>
                    <p>€ 3.699,-</p>
                    <a class="detail-button" href="zip-blauw.html">Bekijk informatie</a>
                </article>
                <article class="scooter-card">
                    <img src="workshops/workshop%201/images/zip%204.png" alt="Zip scooter 4">
                    <h3>Zip SP | Zwart met Roze | 50cc 4t</h3>
                    <p>€ 3.499,-</p>
                    <a class="detail-button" href="zip-zwart-roze.html">Bekijk informatie</a>
                </article>
                <article class="scooter-card">
                    <img src="workshops/workshop%201/images/zip%205.png" alt="Zip scooter 5">
                    <h3>Zip SP | Wit met Zwart | 70cc 2t</h3>
                    <p>€ 3.999,-</p>
                    <a class="detail-button" href="zip-5.html">Bekijk informatie</a>
                </article>
                <article class="scooter-card">
                    <img src="workshops/workshop%201/images/zip%206.png" alt="Zip scooter 6">
                    <h3>Zip SP | Zwart met Rood | 172cc stage 3</h3>
                    <p>€ 4.999,-</p>
                    <a class="detail-button" href="zip-6.html">Bekijk informatie</a>
                </article>
            </div>
        </section>
    </main>
</body>
</html>