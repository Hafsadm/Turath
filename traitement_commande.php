<?php
require_once 'connexion.php';

// Sécurité : Vérifier si l'utilisateur est connecté et si le panier n'est pas vide
if (!isset($_SESSION['user_id']) || empty($_SESSION['panier'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $adresse = trim($_POST['adresse_livraison'] ?? '');
    $ville = trim($_POST['ville_livraison'] ?? '');
    $telephone = trim($_POST['telephone_livraison'] ?? '');
    $methode_paiement = $_POST['methode_paiement'] ?? 'livraison'; // Récupère le choix (livraison ou carte)
    
    $numero_commande = 'CMD-' . strtoupper(uniqid()); 
    $total_final = 0;

    try {
        $pdo->beginTransaction(); 

        // 1. Calculer le total réel à partir de la table produits
        foreach ($_SESSION['panier'] as $id_produit => $quantite) {
            $stmt = $pdo->prepare("SELECT prix FROM produits WHERE id = ?");
            $stmt->execute([$id_produit]);
            $produit = $stmt->fetch();
            if ($produit) {
                $total_final += $produit['prix'] * $quantite;
            }
        }

        // 2. Insérer dans la table 'commande'
        // Note: J'ai ajouté 'methode_paiement' si tu as mis à jour ta table
        $stmt = $pdo->prepare("
            INSERT INTO commande (user_id, numero_commande, total_ttc, adresse_livraison, ville_livraison, telephone_livraison, statut, date_commande) 
            VALUES (?, ?, ?, ?, ?, ?, 'en attente', NOW())
        ");
        $stmt->execute([$user_id, $numero_commande, $total_final, $adresse, $ville, $telephone]);
        
        $commande_id = $pdo->lastInsertId();

        // 3. Insérer les détails dans 'commande_detail'
        $stmt_detail = $pdo->prepare("
            INSERT INTO commande_details (commande_id, produit_id, quantite, prix_unitaire) 
            VALUES (?, ?, ?, ?)
        ");

        foreach ($_SESSION['panier'] as $id_produit => $quantite) {
            $stmt = $pdo->prepare("SELECT prix FROM produits WHERE id = ?");
            $stmt->execute([$id_produit]);
            $p = $stmt->fetch();
            
            if ($p) {
                $stmt_detail->execute([$commande_id, $id_produit, $quantite, $p['prix']]);
            }
        }

        // 4. Gestion de la table 'paiement'
        if ($methode_paiement === 'livraison') {
            // Pour la livraison, on crée l'enregistrement de paiement avec le statut 'En attente'
            $stmt_pay = $pdo->prepare("
                INSERT INTO paiements (commande_id, montant, mode_paiement, statut_paiement, date_paiement) 
                VALUES (?, ?, 'Paiement à la livraison', 'En attente', NOW())
            ");
            $stmt_pay->execute([$commande_id, $total_final]);

            $pdo->commit();
            unset($_SESSION['panier']); // On vide le panier car la commande est validée
            header("Location: confirmation.php?id=" .$numero_commande . "&commande_id=" . $commande_id);
        } 
        else {
            // Pour le paiement en ligne, on commit la commande mais on attend le paiement
            $pdo->commit();
            
            // On stocke les infos en session pour la page de paiement
            $_SESSION['pending_commande_id'] = $commande_id;
            $_SESSION['pending_num_commande'] = $numero_commande;
            $_SESSION['pending_amount'] = $total_final;
            
            header("Location: page_paiement_ligne.php");
        }
        exit();


    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Erreur lors du traitement : " . $e->getMessage());
    }
}