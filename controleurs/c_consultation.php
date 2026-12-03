<?php
if (!estConnecte()) {
    http_response_code(403);
    echo 'Accès refusé';
    exit;
}
include("vues/v_sommaire.php");

$action = 'liste';
if (isset($_GET['action'])) {
    $action = $_GET['action'];
}

switch($action){

    case 'voir':{
        $id = 0;
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
        }

        $produit = $pdo->getProduit($id);

        if ($produit) {
            $pdo->enregistrerConsultation((int)$_SESSION['id'], $id);
            include("vues/v_consultation_detail.php");
        } else {
            echo 'Produit introuvable';
        }
        break;
    }

    default:{
        $produits = $pdo->getTousLesProduits();
        include("vues/v_consultation_liste.php");
        break;
    }
}
?>