<main>
    <section class="detail-page">
        <article class="detail-card">
            <img src="<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['alt']; ?>">
            <div class="detail-info">
                <h2><?php echo $product['naam']; ?></h2>
                <p class="detail-price"><?php echo $product['prijs']; ?></p>
                <p><strong>Model:</strong> <?php echo $product['model']; ?></p>
                <p><strong>Uitvoering:</strong> <?php echo $product['uitvoering']; ?></p>
                <div class="detail-actions">
                    <a class="order-button" href="bestellen.php?scooter=<?php echo rawurlencode($product['naam']); ?>">Bestel deze scooter</a>
                    <a class="back-button" href="index.php">Terug naar scooters</a>
                </div>
            </div>
        </article>
        <section class="extra-info" aria-labelledby="extra-info-title">
            <h2 id="extra-info-title">Extra informatie</h2>
            <p><?php echo $product['extra_info']; ?></p>
        </section>
    </section>
</main>