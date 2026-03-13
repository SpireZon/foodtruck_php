<?php
namespace App\Repository;

use App\Entity\Database;

class ProductRepository {
    private $bdd;

    public function __construct() {
        $this->bdd = Database::connecter();
    }

    public function recupererLaCarte() {
        $requete = $this->bdd->query("SELECT * FROM products ORDER BY id DESC");
        return $requete->fetchAll();
    }

    public function trouverProduitParId($id) {
        $requete = $this->bdd->prepare("SELECT * FROM products WHERE id = ?");
        $requete->execute([$id]);
        return $requete->fetch();
    }

    public function ajouterAuCatalogue($nom, $prix, $desc, $cat) {
        $sql = "INSERT INTO products (name, price, description, category) VALUES (?, ?, ?, ?)";
        $requete = $this->bdd->prepare($sql);
        return $requete->execute([$nom, $prix, $desc, $cat]);
    }

    public function supprimerProduit($id) {
    $req = $this->bdd->prepare("DELETE FROM products WHERE id = ?");
    return $req->execute([$id]);
    }

public function modifierDescription($id, $nouvelleDesc) {
    $sql = "UPDATE products SET description = ? WHERE id = ?";
    $requete = $this->bdd->prepare($sql);
    return $requete->execute([$nouvelleDesc, $id]);
}
}