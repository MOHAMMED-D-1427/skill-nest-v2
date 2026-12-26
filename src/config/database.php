<?php

try {
 $pdo = new PDO('mysql:host=db;dbname=skillnest;charset=utf8mb4', 
 'root', 'root');
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
 echo 'Erreur de connexion : ' . $e->getMessage();
}

