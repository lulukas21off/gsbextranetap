<div class="col-md-8 col-md-offset-2">
    <h2>Journal des opérations</h2>
    <table class="table table-striped">
        <tr>
            <th>Date</th>
            <th>Compte</th>
            <th>Adresse IP</th>
            <th>Action</th>
            <th>Produit</th>
        </tr>
        <?php foreach ($journal as $l): ?>
            <tr>
                <td><?php echo htmlspecialchars($l['dateOperation']); ?></td>
                <td><?php echo htmlspecialchars($l['mail']); ?></td>
                <td><?php echo htmlspecialchars($l['adresseIP']); ?></td>
                <td><?php echo htmlspecialchars($l['action']); ?></td>
                <td><?php echo (int)$l['idProduit']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>