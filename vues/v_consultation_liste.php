<div class="col-md-8 col-md-offset-2">
    <h2>Nos produits</h2>
    <table class="table table-striped">
        <?php foreach ($produits as $p): ?>
            <tr>
                <td>
                    <?php if ($p['image']): ?>
                        <img src="images/produits/<?= htmlspecialchars($p['image']) ?>" width="60" alt="">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['nom']) ?></td>
                <td>
                    <a href="index.php?uc=consultation&action=voir&id=<?= (int)$p['idProduit'] ?>"
                       class="btn btn-xs btn-info">Consulter</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>