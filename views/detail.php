<div class="detail-container">
    <div class="detail-info" style="margin-bottom: 20px; padding: 15px; background: #f9f9f9; border-radius: 5px; border-left: 4px solid #e67e22;">
        <p><strong>Catégorie :</strong> <?= htmlspecialchars($p->category) ?></p>
        <p><strong>Prix actuel :</strong> <span class="product-price"><?= number_format($p->price, 2) ?> €</span></p>
    </div>

    <form action="index.php?action=update_description&id=<?= $p->id ?>" method="POST">
        <div class="form-group">
            <label for="description"><strong>Description du plat :</strong></label>
            <textarea 
                name="description" 
                id="description" 
                rows="6" 
                class="form-control" 
                placeholder="Entrez la description ici..."
            ><?= htmlspecialchars($p->description) ?></textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn btn-primary" style="flex: 2;">
                Enregistrer les modifications
            </button>
            <a href="index.php" class="btn btn-cancel" style="flex: 1; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                Annuler
            </a>
        </div>
    </form>
</div>