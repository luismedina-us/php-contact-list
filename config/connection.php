<?php

 $host = "localhost";
 $dbname = "client_directory";
 $user = "root";
 $pass = "";

 try{

    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);

    // Active error mode
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

 } catch(PDOException $e){
    // Connection error
    $error = $e->getMessage();
    echo "Erro: $error";
 }