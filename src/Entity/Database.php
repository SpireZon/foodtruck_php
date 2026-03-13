<?php
namespace App\Entity;

use PDO;

class Database {
    public static function connecter() {
        return new PDO(
            "mysql:host=localhost;
            dbname=food_truck;
            charset=utf8", 
            'root', 
            '', 
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
            ]);
    }
}