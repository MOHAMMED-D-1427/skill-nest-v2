<?php

try {
 $pdo = new PDO('mysql:host=db;dbname=skillnest;charset=utf8mb4', 
 'root', 'root');
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//  echo 'Connexion réussie ! Version de MySQL : '; 
    
} catch (PDOException $e) {
 echo 'Erreur de connexion : ' . $e->getMessage();
}

