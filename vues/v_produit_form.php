<?php
$valeurs = array();
foreach (array('nom', 'objectif', 'information', 'effetIndesirable') as $champ) {
    if (isset($_POST[$champ])) {
        $valeurs[$champ] = $_POST[$champ];
    } elseif ($produit) {
        $valeurs[$champ] = $produit[$champ];
    } else {
        $valeurs[$champ] = '';
    }
}
?>
<div class="col-md-6 col-md-offset-3">
    <h2><?= $produit ? 'Modifier le produit' : 'Ajouter un produit' ?></h2>
    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nom">Nom</label>
            <input id="nom" name="nom" class="form-control" required maxlength="60"
                   value="<?= htmlspecialchars($valeurs['nom']) ?>">
        </div>
        <div class="form-group">
            <label for="objectif">Objectif</label>
            <textarea id="objectif" name="objectif" class="form-control" rows="3" required><?= htmlspecialchars($valeurs['objectif']) ?></textarea>
        </div>
        <div class="form-group">
            <label for="information">Information</label>
            <textarea id="information" name="information" class="form-control" rows="3" required><?= htmlspecialchars($valeurs['information']) ?></textarea>
        </div>
        <div class="form-group">
            <label for="effetIndesirable">Effets indésirables</label>
            <textarea id="effetIndesirable" name="effetIndesirable" class="form-control" rows="3" required><?= htmlspecialchars($valeurs['effetIndesirable']) ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Image (jpg, png, webp, 2 Mo max)</label>
            <?php if ($produit && !empty($produit['image'])): ?>
                <p><img src="images/produits/<?= htmlspecialchars($produit['image']) ?>" width="120" alt=""></p>
            <?php endif; ?>
            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </div>
        <button class="btn btn-success">Enregistrer</button>
        <a href="index.php?uc=produits&action=liste" class="btn btn-default">Annuler</a>
    </form>
</div>