<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

if (
    !isset($_POST["voornaam"], $_POST["achternaam"], $_POST["email"], $_POST["scooter"]) ||
    !is_string($_POST["voornaam"]) ||
    !is_string($_POST["achternaam"]) ||
    !is_string($_POST["email"]) ||
    !is_string($_POST["scooter"])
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

include __DIR__ . "/Includes/header.php";
?>
<main class="form-section">
    <h2>Bedankt!</h2>
    <p>Bedankt, <strong><?php echo htmlspecialchars($voornaam, ENT_QUOTES, "UTF-8"); ?> <?php echo htmlspecialchars($achternaam, ENT_QUOTES, "UTF-8"); ?></strong>.</p>
    <p>We hebben je aanvraag ontvangen voor <?php echo htmlspecialchars($scooter, ENT_QUOTES, "UTF-8"); ?>.</p>
    <a class="back-button" href="index.php">Terug naar de website</a>
</main>
<?php include __DIR__ . "/Includes/footer.php"; ?>
