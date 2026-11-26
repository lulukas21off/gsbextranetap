<?php
exigerAdmin();
include("vues/v_sommaire.php");

$action = isset($_GET['action']) ? $_GET['action'] : 'liste';
$erreur = null;
$produit = null;

switch($action){

	case 'creer':{
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			try {
				$image = uploaderImage($_FILES['image']);
				$pdo->creerProduit($_POST['nom'], $_POST['objectif'],
				                   $_POST['information'], $_POST['effetIndesirable'], $image);
				$produits = $pdo->getTousLesProduits();
				include("vues/v_produits_liste.php");
				break;
			} catch (Exception $e) { $erreur = $e->getMessage(); }
		}
		include("vues/v_produit_form.php");
		break;
	}

	case 'modifier':{
		$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
		$produit = $pdo->getProduit($id);
		if (!$produit) { http_response_code(404); exit('Produit introuvable'); }

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			try {
				$nouvelle = uploaderImage($_FILES['image']);
				$image = ($nouvelle !== null) ? $nouvelle : $produit['image'];
				$pdo->modifierProduit($id, $_POST['nom'], $_POST['objectif'],
				                      $_POST['information'], $_POST['effetIndesirable'], $image);
				if ($nouvelle !== null && $produit['image']) {
					@unlink(DOSSIER_IMAGES_PRODUITS . '/' . $produit['image']);
				}
				$produits = $pdo->getTousLesProduits();
				include("vues/v_produits_liste.php");
				break;
			} catch (Exception $e) { $erreur = $e->getMessage(); }
		}
		include("vues/v_produit_form.php");
		break;
	}

	case 'supprimer':{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
		$id = (int)$_POST['id'];
		$p = $pdo->getProduit($id);
		if ($p) {
			$pdo->supprimerProduit($id);
			if ($p['image']) @unlink(DOSSIER_IMAGES_PRODUITS . '/' . $p['image']);
		}
		$produits = $pdo->getTousLesProduits();
		include("vues/v_produits_liste.php");
		break;
	}
	

	default:{
		$produits = $pdo->getTousLesProduits();
		include("vues/v_produits_liste.php");
		break;
	}
}
?>