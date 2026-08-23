<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Souk — Commande</title>
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="custom.css">
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    <?php
        session_start();
        require "connexion.php";

        if(!isset($_SESSION['panier'])) $_SESSION['panier'] = [];

        $items = [];
        $total = 0;

        if(!empty($_SESSION['panier'])){
            $ids = array_keys($_SESSION['panier']);
            $in  = implode(',', array_fill(0, count($ids), '?'));
            $sql = "SELECT * FROM article WHERE id_article IN ($in)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($ids);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach($rows as $row){
                $qte = $_SESSION['panier'][$row['id_article']];
                $sousTotal = $row['prix_article'] * $qte;
                $total += $sousTotal;
                $items[] = ['row'=>$row, 'qte'=>$qte, 'sousTotal'=>$sousTotal];
            }
        }

        $erreurs = [];
        $commandeConfirmee = false;
        $numeroCommande = '';

        if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['confirmer_commande'])){
            $nom      = htmlspecialchars(trim($_POST['nom_client'] ?? ''));
            $telephone= htmlspecialchars(trim($_POST['telephone'] ?? ''));
            $adresse  = htmlspecialchars(trim($_POST['adresse'] ?? ''));
            $ville    = htmlspecialchars(trim($_POST['ville'] ?? ''));
            $paiement = $_POST['paiement'] ?? '';

            if(empty($nom)) $erreurs[] = 'Le nom est obligatoire';
            if(empty($telephone)) $erreurs[] = 'Le téléphone est obligatoire';
            if(empty($adresse)) $erreurs[] = "L'adresse est obligatoire";
            if(empty($ville)) $erreurs[] = 'La ville est obligatoire';
            if(empty($paiement)) $erreurs[] = 'Choisissez un mode de paiement';
            if(empty($items)) $erreurs[] = 'Votre panier est vide';

            if(empty($erreurs)){
                $numeroCommande = 'SK-' . date('ymd') . '-' . rand(1000,9999);
                $commandeConfirmee = true;
                $_SESSION['panier'] = [];
                $items = [];
            }
        }

        $cartCount = array_sum($_SESSION['panier']);
    ?>
</head>
<body>

    <nav class="souk-nav">
      <div class="souk-nav-inner">
        <a href="liste.php" class="souk-brand"><span class="star8 white"></span> Souk</a>
        <div style="flex:1"></div>
        <a href="panier.php" class="souk-cart" aria-label="Panier">
          <i class="bi bi-cart3"></i>
          <?php if($cartCount>0): ?><span class="souk-cart-badge"><?= $cartCount ?></span><?php endif; ?>
        </a>
      </div>
    </nav>

    <div class="souk-hero">
      <div class="souk-hero-inner">
        <h1><?= $commandeConfirmee ? 'Commande confirmée' : 'Finaliser la commande' ?></h1>
      </div>
    </div>

    <div class="souk-checkout-page">

      <?php if($commandeConfirmee): ?>

        <div class="souk-confirm">
          <div class="souk-confirm-icon"><i class="bi bi-check-circle"></i></div>
          <h2>Merci pour votre commande !</h2>
          <p>Votre numéro de commande est <strong><?= $numeroCommande ?></strong>. Vous recevrez un appel de confirmation avant la livraison.</p>
          <a href="liste.php" class="souk-btn">Continuer mes achats</a>
        </div>

      <?php elseif(empty($items)): ?>

        <div class="souk-empty">
          <div class="alert alert-warning">Votre panier est vide. <a href="liste.php" style="color:var(--majorelle);font-weight:600;">Continuer vos achats</a></div>
        </div>

      <?php else: ?>

        <a href="panier.php" class="souk-back-link"><i class="bi bi-arrow-left"></i> Retour au panier</a>

        <div class="souk-checkout-grid">

          <form method="POST" action="" class="souk-checkout-form">

            <?php if(!empty($erreurs)): ?>
              <?php foreach($erreurs as $err): ?>
                <div class="alert alert-danger"><?= $err ?></div>
              <?php endforeach; ?>
            <?php endif; ?>

            <h3>Informations de livraison</h3>
            <div class="souk-field">
              <label>Nom complet</label>
              <input type="text" name="nom_client">
            </div>
            <div class="souk-field">
              <label>Téléphone</label>
              <input type="text" name="telephone">
            </div>
            <div class="souk-field">
              <label>Adresse</label>
              <input type="text" name="adresse">
            </div>
            <div class="souk-field">
              <label>Ville</label>
              <input type="text" name="ville">
            </div>

            <h3>Mode de paiement</h3>
            <label class="souk-pay-option">
              <input type="radio" name="paiement" value="carte">
              <span class="souk-pay-icon"><i class="bi bi-credit-card"></i></span>
              <span class="souk-pay-text">
                <strong>Carte bancaire</strong>
                <small>Paiement sécurisé en ligne</small>
              </span>
            </label>
            <label class="souk-pay-option">
              <input type="radio" name="paiement" value="livraison" checked>
              <span class="souk-pay-icon"><i class="bi bi-wallet2"></i></span>
              <span class="souk-pay-text">
                <strong>Paiement à la livraison</strong>
                <small>Payez en espèces à la réception</small>
              </span>
            </label>

            <button type="submit" name="confirmer_commande" value="1" class="souk-btn souk-checkout-submit">
              <i class="bi bi-lock"></i> Confirmer la commande
            </button>
          </form>

          <div class="souk-order-summary">
            <h3>Votre commande</h3>
            <?php foreach($items as $it): $row = $it['row']; ?>
              <div class="souk-order-line">
                <span><?= htmlspecialchars($row['nom_article']) ?> <span class="qty">x<?= $it['qte'] ?></span></span>
                <span><?= number_format($it['sousTotal'],2) ?> USD</span>
              </div>
            <?php endforeach; ?>
            <div class="souk-order-total">
              <span>Total</span>
              <span><?= number_format($total,2) ?> USD</span>
            </div>
          </div>

        </div>

      <?php endif; ?>

    </div>

</body>
</html>