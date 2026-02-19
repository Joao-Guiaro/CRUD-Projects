<?php
//host é o local da aolicação: localhost ou 127.0.0.1
//db name é o nome da minha base de dados (o banco de dados: crud_mvc)
$pdo = new PDO("mysql:host=localhost;dbname=crud_mvc", "root", "");
$pdo -> setAttribute(PDO:: ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);