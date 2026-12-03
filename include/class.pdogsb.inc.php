
<?php

/**
 * Classe d'accès aux données.
 * Utilise les services de la classe PDO pour l'application GSB.
 *
 * @package default
 * @author Cheri Bibi
 * @version 1.0
 * @link http://www.php.net/manual/fr/book.pdo.php
 */
class PdoGsb {
    private static $serveur = 'mysql:host=localhost';
    private static $bdd = 'dbname=gsbextranetAP';
    private static $user = 'gsbextanetAPadmin';
    private static $mdp = 'Mdprobuste1';
    private static $monPdo;
    private static $monPdoGsb = null;

    private function __construct() {
        PdoGsb::$monPdo = new PDO(PdoGsb::$serveur . ';' . PdoGsb::$bdd, PdoGsb::$user, PdoGsb::$mdp);
        PdoGsb::$monPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        PdoGsb::$monPdo->query("SET CHARACTER SET utf8");
    }

    public function _destruct() {
        PdoGsb::$monPdo = null;
    }

    public static function getPdoGsb() {
        if (PdoGsb::$monPdoGsb == null) {
            PdoGsb::$monPdoGsb = new PdoGsb();
        }
        return PdoGsb::$monPdoGsb;
    }

    function checkUser($login, $pwd): bool {
        $user = false;
        $pdo = PdoGsb::$monPdo;
        $monObjPdoStatement = $pdo->prepare("SELECT motDePasse FROM medecin WHERE mail= :login AND token IS NULL");
        $monObjPdoStatement->bindValue(':login', $login, PDO::PARAM_STR);
        if ($monObjPdoStatement->execute()) {
            $unUser = $monObjPdoStatement->fetch();
            if (is_array($unUser)) {
                if (password_verify($pwd, $unUser['motDePasse']))
                    $user = true;
            }
        } else
            throw new Exception("erreur dans la requête");
        return $user;
    }

    function donneLeMedecinByMail($login) {
        $pdo = PdoGsb::$monPdo;
        $monObjPdoStatement = $pdo->prepare("SELECT idMedecin, nom, prenom, mail, role FROM medecin WHERE mail= :login");
        $monObjPdoStatement->bindValue(':login', $login, PDO::PARAM_STR);
        if ($monObjPdoStatement->execute()) {
            $unUser = $monObjPdoStatement->fetch();
        } else
            throw new Exception("erreur dans la requête");
        return $unUser;
    }

    public function tailleChampsMail() {
        $pdoStatement = PdoGsb::$monPdo->prepare("SELECT CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS
WHERE table_name = 'medecin' AND COLUMN_NAME = 'mail'");
        $pdoStatement->execute();
        $leResultat = $pdoStatement->fetch();
        return $leResultat[0];
    }

    /**
     * Crée le médecin ET enregistre son consentement (même transaction).
     */
    public function creeMedecin($email, $mdp, $prenom, $nom) {
        try {
            PdoGsb::$monPdo->beginTransaction();

            $pdoStatement = PdoGsb::$monPdo->prepare(
                "INSERT INTO medecin(nom,prenom, mail, motDePasse, dateCreation) "
                . "VALUES (:leNom,:lePrenom, :leMail, :leMdp, now())");
            $pdoStatement->bindValue(':leMail', $email);
            $pdoStatement->bindValue(':leMdp', $mdp);
            $pdoStatement->bindValue(':lePrenom', $prenom);
            $pdoStatement->bindValue(':leNom', $nom);

            if (!$pdoStatement->execute()) {
                PdoGsb::$monPdo->rollBack();
                return false;
            }

            $idMedecin = (int) PdoGsb::$monPdo->lastInsertId();
            $this->ajouterConsentement($idMedecin, $this->getVersionCourante());

            PdoGsb::$monPdo->commit();
            return true;
        } catch (PDOException $e) {
            if (PdoGsb::$monPdo->inTransaction()) {
                PdoGsb::$monPdo->rollBack();
            }
            return false;
        }
    }

    public function getVersionCourante(): int {
        $req = PdoGsb::$monPdo->prepare(
            "SELECT idVersion FROM politique_version
             WHERE dateDebutValidite <= CURDATE()
               AND (dateFinValidite IS NULL OR dateFinValidite >= CURDATE())
             ORDER BY dateDebutValidite DESC LIMIT 1");
        $req->execute();
        return (int) $req->fetchColumn();
    }

    public function getDerniereVersionAcceptee(int $idMedecin): int {
        $req = PdoGsb::$monPdo->prepare(
            "SELECT idVersion FROM consentement
             WHERE idMedecin = :id ORDER BY dateConsentement DESC LIMIT 1");
        $req->bindValue(':id', $idMedecin, PDO::PARAM_INT);
        $req->execute();
        return (int) $req->fetchColumn();
    }

    public function ajouterConsentement(int $idMedecin, int $idVersion): void {
        $req = PdoGsb::$monPdo->prepare(
            "INSERT INTO consentement (idMedecin, idVersion) VALUES (:idM, :idV)");
        $req->bindValue(':idM', $idMedecin, PDO::PARAM_INT);
        $req->bindValue(':idV', $idVersion, PDO::PARAM_INT);
        $req->execute();
    }

    function testMail($email) {
        $pdo = PdoGsb::$monPdo;
        $pdoStatement = $pdo->prepare("SELECT count(*) as nbMail FROM medecin WHERE mail = :leMail");
        $pdoStatement->bindValue(':leMail', $email);
        $pdoStatement->execute();
        $resultatRequete = $pdoStatement->fetch();
        return ($resultatRequete['nbMail'] != 0);
    }

    public function connexionInitiale($mail) {
        $medecin = $this->donneLeMedecinByMail($mail);
        if ($medecin !== false) {
            $this->ajouteConnexionInitiale($medecin['idMedecin']);
        }
    }

    public function ajouteConnexionInitiale($idMedecin) {
        $pdoStatement = PdoGsb::$monPdo->prepare(
            "INSERT INTO historiqueconnexion (dateDebutLog, dateFinLog, idMedecin)
             VALUES (NOW(), NOW(), :leMedecin)"
        );
        $pdoStatement->bindValue(':leMedecin', $idMedecin, PDO::PARAM_INT);
        return $pdoStatement->execute();
    }

    function donneinfosmedecin($idMedecin) {
        $pdo = PdoGsb::$monPdo;
        $monObjPdoStatement = $pdo->prepare("SELECT idMedecin, nom, prenom FROM medecin WHERE idMedecin= :lId");
        $monObjPdoStatement->bindValue(':lId', $idMedecin, PDO::PARAM_INT);
        if ($monObjPdoStatement->execute()) {
            $unUser = $monObjPdoStatement->fetch();
        } else
            throw new Exception("erreur");
        return $unUser;
    }

    public function getDonneesMedecin(int $id) {
        $req = PdoGsb::$monPdo->prepare("SELECT * FROM medecin WHERE idMedecin = :lId");
        $req->bindValue(':lId', $id, PDO::PARAM_INT);
        $req->execute();
        $donnees = $req->fetch(PDO::FETCH_ASSOC);
        if ($donnees === false) {
            return null;
        }
        unset($donnees['idMedecin'], $donnees['motDePasse']);
        return $donnees;
    }

    
    public function getTousLesProduits() {
        return PdoGsb::$monPdo->query("SELECT * FROM produit ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProduit(int $id) {
        $req = PdoGsb::$monPdo->prepare("SELECT * FROM produit WHERE idProduit = :id");
        $req->bindValue(':id', $id, PDO::PARAM_INT);
        $req->execute();
        return $req->fetch(PDO::FETCH_ASSOC);
    }

    public function creerProduit($nom, $objectif, $info, $effets, $image): int {
        $req = PdoGsb::$monPdo->prepare(
            "INSERT INTO produit (nom, objectif, information, effetIndesirable, image)
             VALUES (:nom, :obj, :info, :eff, :img)");
        $req->bindValue(':nom', $nom);
        $req->bindValue(':obj', $objectif);
        $req->bindValue(':info', $info);
        $req->bindValue(':eff', $effets);
        $req->bindValue(':img', $image);
        $req->execute();
        return (int) PdoGsb::$monPdo->lastInsertId();
    }

    public function modifierProduit(int $id, $nom, $objectif, $info, $effets, $image): void {
        $req = PdoGsb::$monPdo->prepare(
            "UPDATE produit SET nom=:nom, objectif=:obj, information=:info,
             effetIndesirable=:eff, image=:img WHERE idProduit=:id");
        $req->bindValue(':nom', $nom);
        $req->bindValue(':obj', $objectif);
        $req->bindValue(':info', $info);
        $req->bindValue(':eff', $effets);
        $req->bindValue(':img', $image);
        $req->bindValue(':id', $id, PDO::PARAM_INT);
        $req->execute();
    }

    public function supprimerProduit(int $id): void {
        PdoGsb::$monPdo->beginTransaction();
        try {
            $req1 = PdoGsb::$monPdo->prepare("DELETE FROM consulter WHERE idProduit = :id");
            $req1->bindValue(':id', $id, PDO::PARAM_INT);
            $req1->execute();
            $req2 = PdoGsb::$monPdo->prepare("DELETE FROM produit WHERE idProduit = :id");
            $req2->bindValue(':id', $id, PDO::PARAM_INT);
            $req2->execute();
            PdoGsb::$monPdo->commit();
        } catch (PDOException $e) {
            PdoGsb::$monPdo->rollBack();
            throw $e;
        }
    }
    public function getStatsProduitsConsultes(){
        return PdoGsb::$monPdo->query(
            "SELECT p.nom, COUNT(c.idMedecin) AS nb
             FROM produit p
             JOIN consulter c ON c.idProduit = p.idProduit
             GROUP BY p.idProduit, p.nom
             ORDER BY nb DESC")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getStatsConsultationsParJour() {
        return PdoGsb::$monPdo->query(
            "SELECT `Date` AS jour, COUNT(*) AS nb
             FROM consulter
             GROUP BY `Date`
             ORDER BY `Date` DESC")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function enregistrerConsultation(int $idMedecin, int $idProduit): void {
        $req = PdoGsb::$monPdo->prepare(
            "INSERT INTO consulter (idMedecin, idProduit, `Date`, Heure)
             VALUES (:idMedecin, :idProduit, CURDATE(), CURTIME())");
        $req->bindValue(':idMedecin', $idMedecin, PDO::PARAM_INT);
        $req->bindValue(':idProduit', $idProduit, PDO::PARAM_INT);
        $req->execute();
    }
    public function maintenanceActive() {
        $req = PdoGsb::$monPdo->query("SELECT valeur FROM parametre WHERE cle = 'maintenance'");
        return $req->fetchColumn() === '1';
    }
    public function setMaintenance($actif) {
        $req = PdoGsb::$monPdo->prepare("UPDATE parametre SET valeur = :valeur WHERE cle = 'maintenance'");
        if ($actif) {
            $req->bindValue(':valeur', '1');
        } else {
            $req->bindValue(':valeur', '0');
        }
        $req->execute();
    }
    public function journaliser($idMedecin, $action, $idProduit) {
        $req = PdoGsb::$monPdo->prepare(
            "INSERT INTO journal_operation (idMedecin, action, idProduit, adresseIP, dateOperation)
             VALUES (:idMedecin, :action, :idProduit, :ip, NOW())");
        $req->bindValue(':idMedecin', $idMedecin, PDO::PARAM_INT);
        $req->bindValue(':action', $action);
        $req->bindValue(':idProduit', $idProduit);
        $req->bindValue(':ip', $_SERVER['REMOTE_ADDR']);
        $req->execute();
    }

    public function getJournal() {
        return PdoGsb::$monPdo->query(
            "SELECT j.dateOperation, j.action, j.idProduit, j.adresseIP, m.mail
             FROM journal_operation j
             JOIN medecin m ON m.idMedecin = j.idMedecin
             ORDER BY j.dateOperation DESC
             LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
    }

}
?>