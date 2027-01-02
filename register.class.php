<?php

class RegisterUser{
    private $name;
    private $raw_password;
    private $encrypted_password;
    private $error;
    private $success;
    private $storage = "users.json";
    private $stored_users;
    private $new_users;

    public function __construct($name, $password){

        $this->name = trim($this->name);
        $this->name = filter_var($name, FILTER_SANATIZE_STRING);

        $this->raw_password = filter_var(trim($password), FILTER_SANATIZE_STRING);
        $this->encrypted_password = password_hash($password, PASSWORD_DEFAULT);

        $this->stored_users = json_decode(file_get_contents($this->storage), );

    }


    private function checkFieldValues(){}


    private function usernameExists(){}


    private function insertUser(){}

}