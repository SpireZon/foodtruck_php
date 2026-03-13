<?php
use App\Controller\FoodTruckController;

require_once __DIR__ . '/../vendor/autoload.php';

$monCamion = new FoodTruckController();
$action = $_GET['action'] ?? 'menu';

if ($action === 'commander' && !empty($_POST['selection'])) {
    $monCamion->encaisser($_POST['selection']);
} 
elseif ($action === 'ajouter_plat') {
    $monCamion->formulaireAjout();
} 
elseif ($action === 'sauvegarder_plat' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $monCamion->enregistrerPlat($_POST);
} 
elseif ($action === 'supprimer_plat' && isset($_GET['id'])) {
    $monCamion->retirerPlat($_GET['id']);
} 
else {
    $monCamion->afficherMenu();
}