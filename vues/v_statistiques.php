<div class="col-md-8 col-md-offset-2">
    <h2>Statistiques</h2>

    <h3>Produits les plus consultés</h3>
    <table class="table table-striped">
        <tr><th>Produit</th><th>Consultations</th></tr>
        <?php foreach ($statsProduits as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['nom']) ?></td>
                <td><?= (int)$s['nb'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Consultations par jour</h3>
    <table class="table table-striped">
        <tr><th>Jour</th><th>Consultations</th></tr>
        <?php foreach ($statsJours as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['jour']) ?></td>
                <td><?= (int)$s['nb'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>