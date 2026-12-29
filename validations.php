<?php

function validateForm($name, $email) {
    $errors = [];

    if ($name === '') {
        $errors['name'] = 'Jméno je povinné';
    } 
    elseif(mb_strlen($name) < 3 ) {
        $errors['name'] = 'Jméno musí mít 3 znaky mnimálně';
    }


    if ($email === '') {
        $errors['email'] = 'Jméno je povinné';
    } 
    elseif(mb_strlen($email) < 3 ){
        $errors['name'] = 'Jméno musí mít 3 znaky mnimálně';
    }

    return $errors;


}

?>