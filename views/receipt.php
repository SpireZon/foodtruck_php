<div class="receipt">
    <?php if (empty($articles)): ?>
        <p>Panier vide.</p>
    <?php else: ?>
        <?php foreach ($articles as $a): ?>
            <div class="receipt-row">
                <span><?= htmlspecialchars($a->name) ?></span>
                <span><?= number_format($a->price, 2) ?> €</span>
            </div>
        <?php endforeach; ?>
        
        <div class="receipt-total">
            <span>TOTAL :</span>
            <span><?= number_format($total, 2) ?> €</span>
        </div>
    <?php endif; ?>
</div>

<p style="text-align: center; margin-top: 20px;">
    <a href="index.php" class="btn btn-dark">Retour au menu</a>
</p>