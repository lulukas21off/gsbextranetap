<div class="col-md-6 col-md-offset-3">
    <h2>Administration</h2>
    <p>Mode maintenance : <strong><?php echo $maintenance ? 'ACTIVÉ' : 'désactivé'; ?></strong></p>
    <form method="post" action="index.php?uc=admin&action=basculer">
        <button class="btn <?php echo $maintenance ? 'btn-success' : 'btn-danger'; ?>">
            <?php echo $maintenance ? 'Désactiver la maintenance' : 'Activer la maintenance'; ?>
        </button>
    </form>
</div>