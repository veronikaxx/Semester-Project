<!DOCTYPE html>
<html lang="cs" class="no-scroll">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>★ Přihlášení ★</title>

    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>

</head>
<body id="loginBody">
    <?php include "_header.php";?>  



    <div class="uvitani">
        <h1>Přihlášení</h1>
        <p>Po přihlášení si budete moct vybrat svou vlastní rybičku z Fish Shopu ke které můžete přidat hezký vzkaz pro budoucí návštěvníky stránky. Pokud účet ještě nemáte můžete se registrovat pomocí tlačítka nahoře.</p>
    </div>

    <section id="login">
            

        <form id="form2" action="https://zwa.toad.cz/~dusekj15/vypisform.php" method="get">

                <div class="row">

                    <label for="name">Jméno: </label>
                    <input type="text" id="name" name="name">
                </div>

                <div class="row">

                    <label for="password">Heslo: </label>
                    <input type="password" id="password" name="password">
    
                </div>

                <div id="error2"></div>


                <input type="submit" id="submit" name="submit">

        </form>
    </section>


    <?php include "_footer.php";?>  


</body>
</html>