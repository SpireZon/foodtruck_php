<a href="index.php?action=ajouter_plat" class="btn-primary" style="padding: 5px 10px; font-size: 0.9em; border-radius: 3px;">Ajouter un plat</a>

<form action="index.php?action=commander" method="POST" style="margin-top: 20px;">
    <?php foreach ($produits as $p): ?>
        <div class="product-item">
            <label class="product-info">
                <input type="checkbox" name="selection[]" value="<?= $p->id ?>">
                <strong style="margin-left: 10px;"><?= htmlspecialchars($p->name) ?></strong>
                <span class="product-desc"><?= htmlspecialchars($p->description) ?></span>
            </label>
            
            <div style="display: flex; align-items: center;">
                <span class="product-price"><?= number_format($p->price, 2) ?> €</span>
                <a href="index.php?action=supprimer_plat&id=<?= $p->id ?>" 
                    class="delete-link" 
                    onclick="return confirm('Supprimer ce plat ?')" title="Supprimer">
                    &times;
                </a>
            </div>
        </div>
    <?php endforeach; ?>
    
    <button type="submit" class="btn btn-success" style="margin-top: 20px;">Commander</button>
</form>