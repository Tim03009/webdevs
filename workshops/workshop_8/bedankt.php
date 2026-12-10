<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

if (
    !is_string($_POST["voornaam"] ?? null) ||
    !is_string($_POST["achternaam"] ?? null) ||
    !is_string($_POST["email"] ?? null) ||
    !is_string($_POST["scooter"] ?? null)
) {
    http_response_code(400);
    exit("Vul alle velden in.");
}

$voornaam = trim($_POST["voornaam"]);
$achternaam = trim($_POST["achternaam"]);
$email = trim($_POST["email"]);
$scooter = trim($_POST["scooter"]);

if (
    $voornaam === "" ||
    $achternaam === "" ||
    $scooter === "" ||
    filter_var($email, FILTER_VALIDATE_EMAIL) === false
) {
    http_response_code(400);
    exit("Vul alle velden correct in.");
}

$naam = htmlspecialchars($voornaam . " " . $achternaam, ENT_QUOTES, "UTF-8");
$scooter = htmlspecialchars($scooter, ENT_QUOTES, "UTF-8");

include __DIR__ . "/Includes/header.php";
?>
<main class="bedankt-pagina" style="color: #fff;">
    <h2>Bedankt!</h2>
    <p>Bedankt, <strong><?php echo $naam; ?></strong>.</p>
    <p>We hebben je aanvraag ontvangen voor <?php echo $scooter; ?>.</p>
    <a class="back-button" href="index.php">Terug naar de website</a>
</main>
<?php include __DIR__ . "/Includes/footer.php"; ?>
