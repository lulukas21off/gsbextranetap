<div class="col-md-10 col-md-offset-1">
    <h2>Gestion des produits</h2>
    <p><a href="index.php?uc=produits&action=creer" class="btn btn-primary">Ajouter un produit</a></p>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Objectif</th>
                <th>Information</th>
                <th>Effets indésirables</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($produits as $p): ?>
            <tr>
                <td>
                    <?php if ($p['image']): ?>
                        <img src="images/produits/<?= htmlspecialchars($p['image']) ?>" width="60" alt="">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['nom']) ?></td>
                <td><?= nl2br(htmlspecialchars($p['objectif'])) ?></td>
                <td><?= nl2br(htmlspecialchars($p['information'])) ?></td>
                <td><?= nl2br(htmlspecialchars($p['effetIndesirable'])) ?></td>
                <td>
                    <a href="index.php?uc=produits&action=modifier&id=<?= (int)$p['idProduit'] ?>"
                       class="btn btn-xs btn-warning">Modifier</a>
                    <form method="post" action="index.php?uc=produits&action=supprimer"
                          style="display:inline" onsubmit="return confirm('Supprimer ce produit ?')">
                        <input type="hidden" name="id" value="<?= (int)$p['idProduit'] ?>">
                        <button class="btn btn-xs btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>