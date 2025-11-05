<?php
    try{
        $pdo = new PDO("mysql:host=localhost;dbname=clinica_vet;","root","");
    } catch(Exception $e){
        die ("Erro ao conectar ao banco!".$e -> getMessage());
    }