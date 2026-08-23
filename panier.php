<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Souk — Mon panier</title>
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="custom.css">
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    <?php
        session_start();
        require "connexion.php";

        if(!isset($_SESSION['panier'])) $_SESSION['panier'] = [];

        // remove a single item
        if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['retirer_id'])){
            $rid = intval($_POST['retirer_id']);
            unset($_SESSION['panier'][$rid]);
        }

        // empty the whole cart
        if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['vider_panier'])){
            $_SESSION['panier'] = [];
        }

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
                $items[] = [
                    'row' => $row,
                    'qte' => $qte,
                    'sousTotal' => $sousTotal
                ];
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
        <h1>Mon panier</h1>
        <span class="count"><?= $cartCount ?> article<?= $cartCount>1?'s':'' ?></span>
      </div>
    </div>

    <div class="souk-cart-page">

      <a href="liste.php" class="souk-back-link"><i class="bi bi-arrow-left"></i> Retour à la boutique</a>

      <?php if(empty($items)): ?>
        <div class="souk-empty">
          <div class="alert alert-warning">Votre panier est vide. <a href="liste.php" style="color:var(--majorelle);font-weight:600;">Continuer vos achats</a></div>
        </div>
      <?php else: ?>

        <div class="souk-cart-list">
          <?php foreach($items as $it): $row = $it['row']; ?>
            <div class="souk-cart-item">
              <img src="uploads/<?= htmlspecialchars($row['image_article']) ?>" alt="<?= htmlspecialchars($row['nom_article']) ?>">
              <div class="souk-cart-item-body">
                <h3><?= htmlspecialchars($row['nom_article']) ?></h3>
                <span class="qty">Quantité : <?= $it['qte'] ?></span>
              </div>
              <div class="souk-cart-item-price"><?= number_format($it['sousTotal'], 2) ?> USD</div>
              <form method="POST" action="">
                <input type="hidden" name="retirer_id" value="<?= $row['id_article'] ?>">
                <button type="submit" class="souk-cart-remove" aria-label="Retirer"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="souk-cart-summary">
          <form method="POST" action="">
            <button type="submit" name="vider_panier" value="1" class="souk-cart-clear">Vider le panier</button>
          </form>
          <div class="souk-cart-total">
            Total : <span><?= number_format($total, 2) ?> USD</span>
          </div>
          <a href="checkout.php" class="souk-btn souk-cart-checkout"><i class="bi bi-bag-check"></i> Passer la commande</a>
        </div>

      <?php endif; ?>

    </div>

</body>
</html>