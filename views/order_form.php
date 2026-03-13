<h1>Passer une commande</h1>
<form action="/index.php?action=checkout" method="POST">
    <?php foreach ($availableProducts as $product): ?>
        <div>
            <input type="checkbox" name="products[]" value="<?php echo $product->id; ?>">
            <?php echo $product->name; ?> (<?php echo $product->price; ?>€)
        </div>
    <?php endforeach; ?>
    <button type="submit">Commander</button>
</form>