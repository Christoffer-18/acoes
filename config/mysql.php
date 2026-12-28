<?php 
    define('HOST','localhost');
    define('USER','root');
    define('PASS','');
    define('BASE','acoes');
    define('PORT','33067');

    $con = new mysqli(HOST, USER, PASS, BASE, PORT);

    if ($con->connect_error){
        die("Erro ao conectar no banco" . $con->connect_error);
    }
    $con->set_charset('utf8mb4');
