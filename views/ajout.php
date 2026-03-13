<form action="index.php?action=sauvegarder_plat" method="POST">
    <div class="form-group">
        <label>Nom du plat</label>
        <input type="text" name="nom" class="form-control" required placeholder="Saisir un plat :">
    </div>

    <div style="display: flex; gap: 20px;">
        <div class="form-group" style="flex: 1;">
            <label>Prix (€)</label>
            <input type="number" step="0.01" name="prix" class="form-control" required placeholder="X €">
        </div>
        <div class="form-group" style="flex: 1;">
            <label>Catégorie</label>
            <select name="categorie" class="form-control">
                <option value="Burgers">Burgers</option>
                <option value="Accompagnements">Accompagnements</option>
                <option value="Boissons">Boissons</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="3" class="form-control"></textarea>
    </div>

    <div style="display: flex; gap: 10px; margin-top: 10px;">
        <button type="submit" class="btn btn-primary" style="flex: 2;">Enregistrer le produit</button>
        <a href="index.php" class="btn btn-cancel" style="flex: 1;">Annuler</a>
    </div>
</form>