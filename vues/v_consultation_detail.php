<div class="col-md-8 col-md-offset-2">
    <h2><?php echo htmlspecialchars($produit['nom']); ?></h2>

    <?php if ($produit['image']) { ?>
        <img src="images/produits/<?php echo htmlspecialchars($produit['image']); ?>" width="300" alt="">
    <?php } ?>

    <h4>Objectif</h4>
    <p><?php echo htmlspecialchars($produit['objectif']); ?></p>

    <h4>Information</h4>
    <p><?php echo htmlspecialchars($produit['information']); ?></p>

    <h4>Effets indésirables</h4>
    <p><?php echo htmlspecialchars($produit['effetIndesirable']); ?></p>

    <a href="index.php?uc=consultation&action=liste" class="btn btn-default">Retour aux produits</a>
</div>