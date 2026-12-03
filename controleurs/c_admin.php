<?php
exigerAdmin();
include("vues/v_sommaire.php");

$action = 'maintenance';
if (isset($_GET['action'])) {
    $action = $_GET['action'];
}

if ($action == 'basculer') {
    if ($pdo->maintenanceActive()) {
        $pdo->setMaintenance(false);
    } else {
        $pdo->setMaintenance(true);
    }
}

$maintenance = $pdo->maintenanceActive();
include("vues/v_admin.php");
?>