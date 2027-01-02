<?php

    /*

    require "validations.php";

    $errors = [];
    $name = '';
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name  = trim($_POST['jmeno'] ?? '');
        $email = trim($_POST['email'] ?? '');

        $errors = validateForm($name, $email);

        if (empty($errors)) {
            // tady je vše v pořádku, můžeš data uložit apod.
        }
    }
    */
?>


<!DOCTYPE html>
<html lang="cs" class="no-scroll">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>★ Registrace ★</title>

    <link rel="stylesheet" href="style.css">
    <script defer src="forms.js"></script>
</head>
<body>
    <?php include "_header.php";?>
    

    <main id="regForm">

        <form id="form1" action="test.php" method="POST" >

                <div class="row">

                    <label for="name">Jméno: </label>
                    <input type="text" id="name" name="name" >
                </div>
                
                <div class="row">

                    <label for="email">Email: </label>
                    <input type="email" id="email" name="email" >
                </div>
                
                <div class="row">

                    <label for="password">Heslo: </label>
                    <input type="password" id="password" name="password" >
                </div>

                <div class="row">

                    <label for="password2">Heslo znovu: </label>
                    <input type="password" id="password2" name="password2" >
                </div>

                <div id='error1'></div>


            <input type="submit" id="submit" name="submit">
        </form>

    </main>

    
    <?php include "_footer.php";?>    


</body>
</html>