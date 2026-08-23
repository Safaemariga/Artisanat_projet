<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Souk — Détail article</title>
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="custom.css">
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">

    <?php
        
        session_start();
        require "connexion.php";

        $categories=[
            '1'=>'Pottery & Ceramics',
            '2'=>'Textiles & Rugs',
            '3'=>'Leather Goods',
            '4'=>'Woodwork',
            '5'=>'Metalwork & Lanterns',
            '6'=>'Jewelry & Accessories',
            '7'=>'Home Decor'
        ];

        if(!isset($_GET['id'])){
            echo "<div class='alert alert-danger'>Cet article n'existe pas</div>";
            exit;
        }

        try{
          $id=intval($_GET['id']);
            $sql="SELECT article.*,categories.designation_categorie FROM article JOIN categories ON article.id_categorie=categories.id_categorie
            WHERE id_article = :id";
            $stmt=$pdo->prepare($sql);
            $stmt->execute(['id'=>$id]);
            $result=$stmt->fetch(PDO::FETCH_ASSOC);

            if(!$result){
              echo "<div class='alert alert-danger'>Article introuvable</div>";
              exit;
            }
        }
        catch(PDOException $e)
        {
            echo "Connection failed: " . $e->getMessage();
        }

        $panierMsg = '';
        if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajouter_panier'])){
            $idc = intval($_POST['id_article']);
            $qte = isset($_POST['quantite_panier']) ? max(1, intval($_POST['quantite_panier'])) : 1;
            if(!isset($_SESSION['panier'])) $_SESSION['panier'] = [];
            if(isset($_SESSION['panier'][$idc])){
                $_SESSION['panier'][$idc] += $qte;
            } else {
                $_SESSION['panier'][$idc] = $qte;
            }
            $panierMsg = "Article ajouté au panier !";
        }
        
        
        
     ?>
</head>
<body>

    <nav class="souk-nav">
      <div class="souk-nav-inner">
        <a href="liste.php" class="souk-brand"><span class="star8 white"></span> Souk</a>
        <form action="" method="POST" class="souk-search-form">
            <select name="sel" id="sel" class="souk-select" onchange="this.form.submit()">
                <option value="">Toutes les catégories</option>
                <option value="1" <?= (isset($_POST['sel'])&& $_POST['sel']=='1')? 'selected' :'' ?>>Pottery &amp; Ceramics</option>
                <option value="2" <?= (isset($_POST['sel']) && $_POST['sel']=='2' ) ? 'selected':''?>>Textiles &amp; Rugs</option>
                <option value="3"<?= (isset($_POST['sel']) && $_POST['sel']=='3')? 'selected':'' ?>>Leather Goods</option>
                <option value="4" <?= (isset($_POST['sel']) && $_POST['sel']=='4')? 'selected':'' ?>>Woodwork</option>
                <option value="5" <?= (isset($_POST['sel']) && $_POST['sel']=='5')? 'selected':'' ?>>Metalwork &amp; Lanterns</option>
                <option value="6" <?= (isset($_POST['sel']) && $_POST['sel']=='6')? 'selected':'' ?>>Jewelry &amp; Accessories</option>
                <option value="7" <?= (isset($_POST['sel']) && $_POST['sel']=='7')? 'selected':'' ?>>Home Decor</option>
            </select>
            <div class="souk-search-box">
                <input type="text" name="search" placeholder="Vous pouvez chercher quoi ?">
                <button><i class="bi bi-search"></i></button>
            </div>
        </form>
        <a href="panier.php" class="souk-cart" aria-label="Panier">
          <i class="bi bi-cart3"></i>
          <?php $cartCount = isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0; ?>
          <?php if($cartCount>0): ?><span class="souk-cart-badge"><?= $cartCount ?></span><?php endif; ?>
        </a>
      </div>
    </nav>

    <div class="souk-breadcrumb">
      <a href="liste.php">Accueil</a>
      <span class="star8"></span>
      <a href="#"><?= $result['designation_categorie']; ?></a>
      <span class="star8"></span>
      <span class="current"><?= $result['nom_article']; ?></span>
    </div>

    <section class="souk-detail">
      <div class="souk-detail-media">
        <img src="uploads/<?= $result['image_article'] ?>" alt="article">
      </div>
      <div class="souk-detail-body">
        <div class="eyebrow"><span class="star8 rust"></span> <?= $result['designation_categorie']; ?></div>
        <h1><?= $result['nom_article'] ?></h1>
        <div class="souk-detail-price"><?= $result['prix_article']?> USD</div>
        <p class="desc"><?= $result['description_article'] ?></p>

        <?php if(!empty($panierMsg)): ?>
        <div class="souk-flash"><div class="alert"><i class="bi bi-check-circle"></i> <?= $panierMsg ?></div></div>
        <?php endif; ?>

        <form method="POST" action="">
        <input type="hidden" name="id_article" value="<?= $result['id_article'] ?>">
        <div class="souk-qty-row">
          <div class="souk-qty">
            <input type="number" name="quantite_panier" min="1" max="20" value="1">
          </div>
          <button type="submit" name="ajouter_panier" value="1" class="souk-btn"><i class="bi bi-cart"></i> Ajouter au panier</button>
        </div>
        </form>

        <div class="souk-trust">
          <div class="item"><span class="badge"><i class="bi bi-shield-check"></i></span> Paiement par carte en toute sécurité</div>
          <div class="item"><span class="badge"><i class="bi bi-truck"></i></span> Livraison gratuite partout au Maroc</div>
          <div class="item"><span class="badge"><i class="bi bi-wallet2"></i></span> Paiement en espèces à la livraison</div>
        </div>
      </div>
    </section>

</body>
</html>