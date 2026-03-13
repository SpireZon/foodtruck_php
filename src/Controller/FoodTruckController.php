<?php
namespace App\Controller;

use App\Repository\ProductRepository;

class FoodTruckController {
    private $catalogue;

    public function __construct() {
        $this->catalogue = new ProductRepository();
    }

    public function afficherMenu() {
        $listeProduits = $this->catalogue->recupererLaCarte();
        $this->genererVue('menu', [
            'produits' => $listeProduits,
            'titre'    => 'Notre Carte'
        ]);
    }

    public function formulaireAjout() {
        $this->genererVue('ajout', [
            'titre' => 'Ajouter un nouveau plat'
        ]);
    }

    public function enregistrerPlat($donnees) {
        $this->catalogue->ajouterAuCatalogue(
            $donnees['nom'],
            $donnees['prix'],
            $donnees['description'],
            $donnees['categorie']
        );
        header('Location: index.php');
        exit;
    }

    public function retirerPlat($id) {
        $this->catalogue->supprimerProduit($id);
        header('Location: index.php');
        exit;
    }

    public function encaisser($idsChoisis) {
        $panier = [];
        $total = 0;
        foreach ($idsChoisis as $id) {
            $article = $this->catalogue->trouverProduitParId($id);
            if ($article) {
                $panier[] = $article;
                $total += $article->price;
            }
        }
        $this->genererVue('receipt', ['articles' => $panier, 'total' => $total, 'titre' => 'Merci !']);
    }

    public function afficherDetail($id) {
        $produit = $this->catalogue->trouverProduitParId($id);
        if (!$produit) {
            header('Location: index.php');
            exit;
        }
        $this->genererVue('detail', [
            'p' => $produit,
            'titre' => 'Modifier ' . $produit->name
        ]);
    }
    
    public function mettreAJourDescription($id, $desc) {
        $this->catalogue->modifierDescription($id, $desc);
        header('Location: index.php'); 
        exit;
    }

    private function genererVue($nomFichier, $donnees = []) {
        extract($donnees);
        ob_start();
        require __DIR__ . '/../../views/' . $nomFichier . '.php';  
        $contenuPage = ob_get_clean();
        require __DIR__ . '/../../views/layout.php';         
    }
}