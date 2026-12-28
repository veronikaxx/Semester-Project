<?php
/*
    Zpracování formuláře

    - formulář odesíláme metodou POST na stejnou stránku
    - PHP odeslaná data najde v superglobálním poli $_POST pod hodnotou atributu name
    - hodnoty od uživatele při výpisu vždy escapujeme pomocí htmlspecialchars (ochrana před XSS)
*/

$isSubmitted = $_SERVER["REQUEST_METHOD"] === "POST";

if ($isSubmitted) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $interests = $_POST["interests"] ?? [];         // nezaškrtnutý checkbox se neodešle, pole proto nemusí existovat
    $isSubscribed = isset($_POST["subscribe"]);
}
?>

<!DOCTYPE html>
<html lang="cs">
    <head>
        <meta charset="UTF-8" />
        <title>8. cvičení - zpracování formuláře</title>
    </head>
    <body>
        <?php if ($_SERVER["REQUEST_METHOD"] === "GET") { ?>
            <p>Formulář nebyl odeslán. Stránka se pouze zobrazila.</p>
        <?php } else if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <p>Formulář byl odeslán.</p>
        <?php } ?>

        <?php if ($isSubmitted) { ?>
            <h2><?php echo "Ahoj " . htmlspecialchars($name) ?>!</h2>
            <p>Odeslal jsi formulář.</p>
            <a href="">Zpět na formulář</a>
        <?php } ?>

        <h1>Kontaktní formulář</h1>

        <form method="post" action="" <?= $isSubmitted ? "hidden" : "" ?>>
            <p>
                <label for="name">Jméno:</label>
                <input type="text" id="name" name="name" />
            </p>

            <p>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" />
            </p>

            <p>
                Zájmy:
                <label><input type="checkbox" name="interests[]" value="cars" />Automobily</label>
                <label><input type="checkbox" name="interests[]" value="cycling" />Cyklistika</label>
            </p>

            <p>
                <label><input type="checkbox" name="subscribe" />Chci odebírat novinky</label>
            </p>

            <button type="submit">Odeslat</button>
        </form>

        <?php if ($isSubmitted) { ?>
            <p>Zadal jsi email: <?= htmlspecialchars($email) ?></p>

            <p>Počet vybraných zájmů: <?= count($interests) ?></p>
            <ul>
                <?php foreach ($interests as $interest) { ?>
                    <li><?= htmlspecialchars($interest) ?></li>
                <?php } ?>
            </ul>

            <?php if ($isSubscribed) { ?>
                <p>Novinky budeme posílat na <?= htmlspecialchars($email) ?>.</p>
            <?php } else { ?>
                <p>Novinky odebírat nebudete.</p>
            <?php } ?>
        <?php } ?>
    </body>
</html>
