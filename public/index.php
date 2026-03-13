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
elseif ($action === 'voir_plat' && isset($_GET['id'])) {
    $monCamion->afficherDetail($_GET['id']);
}
elseif ($action === 'update_description' && isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $monCamion->mettreAJourDescription($_GET['id'], $_POST['description']);
}
else {
    $monCamion->afficherMenu();
}