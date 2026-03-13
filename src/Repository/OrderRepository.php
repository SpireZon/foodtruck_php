<?php
namespace App\Repository;

use App\Entity\Order;

class OrderRepository {

    public function __construct() {
    }

    public function save(Order $order): bool {
        error_log("Commande pour : " . $order->getClientName());
        
        return true; 
    }
}