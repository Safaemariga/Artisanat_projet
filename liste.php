<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Souk — Catalogue</title>
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="custom.css">
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    <?php
    session_start();
        $msg='';
        $result=[];

       try
       {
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

         if($_SERVER['REQUEST_METHOD']=='POST'){

            if(!empty($_POST['search']))
            {
                $search=htmlspecialchars(trim($_POST['search']));
                $sql='SELECT * FROM article WHERE nom_article LIKE :search';
                $stm=$pdo->prepare($sql);
                $stm->execute(['search'=>"%$search%"]); 
                $result=$stm->fetchAll(PDO::FETCH_ASSOC);
                $_SESSION['result']=$result;
            }

            elseif(!empty($_POST['sel']))
            {
                $_SESSION['sel']=$_POST['sel'];
                $sel=htmlspecialchars(trim($_POST['sel']));
               $sql1='SELECT article.*, categories.designation_categorie FROM article 
                JOIN categories ON article.id_categorie = categories.id_categorie 
                WHERE article.id_categorie = :sel';

                $stm1=$pdo->prepare($sql1);
                $stm1->execute(['sel'=> $sel]);
                $result=$stm1->fetchAll(PDO::FETCH_ASSOC);
            }

            elseif(!empty($_POST['selc']))
            {
                $selc=htmlspecialchars(trim($_POST['selc']));
                if($selc=='1')
                {
                    $sql2='SELECT * FROM article ORDER BY prix_article ASC';
                }
                elseif($selc=='2')
                {
                    $sql2='SELECT * FROM article ORDER BY prix_article DESC';
                }

                $stm2=$pdo->prepare($sql2);
                $stm2->execute();
                $result=$stm2->fetchAll(PDO::FETCH_ASSOC);
            }

            else
            {
                // "Toutes les catégories" (sel = "") or any other submit with
                // no active filter falls back to showing every article.
                $sql3b='SELECT * FROM article';
                $stm3b=$pdo->prepare($sql3b);
                $stm3b->execute();
                $result=$stm3b->fetchAll(PDO::FETCH_ASSOC);
            }

            if(empty($result))
            {
                 $msg = "<div class='alert alert-warning mt-3'>Aucun article trouvé.</div>";
            }
        }
        else
        {
            $sql3='SELECT * FROM article';
            $stm3=$pdo->prepare($sql3);
            $stm3->execute();
            $result=$stm3->fetchAll(PDO::FETCH_ASSOC);
        }
           
            

       }
       catch(PDOException $e)
       {
        echo "Connection failed: " . $e->getMessage();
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

    <div class="souk-hero">
      <div class="souk-hero-inner">
        <h1><?= (isset($_POST['sel']) && $_POST['sel']!='')? $categories[$_POST['sel']]: 'Tous les articles'?></h1>
        <span class="count"><?= count($result) ?> article<?= count($result)>1?'s':'' ?></span>
      </div>
    </div>

    <form action="" method="POST" class="souk-toolbar">
        <label>Trier par</label>
        <select name="selc" id="selc" onchange="this.form.submit()">
            <option value="">Par défaut</option>
            <option value="1"> Moins cher au plus cher</option>
            <option value="2">Plus cher au moins cher</option>
        </select>
    </form>

    <?php if(!empty($msg)): ?>
    <div class="souk-empty"><?= $msg ?></div>
    <?php endif; ?>

    <?php if(!empty($result)):?>
    <div class="souk-grid">
         <?php foreach($result as $row):?>
          <a href="show.php?id=<?= $row['id_article'] ?>" class="souk-card">
            <div class="souk-card-media">
               <img src="uploads/<?= htmlspecialchars($row['image_article'])  ?>" alt="article">
               <div class="souk-card-fav"><span class="star-toggle"><span class="star8"></span></span></div>
            </div>
            <div class="souk-card-body">
               <h3><?= htmlspecialchars($row['nom_article']);?></h3>
               <p><?= htmlspecialchars($row['description_article']) ?></p>
               <span class="souk-price"><?= htmlspecialchars($row['prix_article']) ?> USD</span>
            </div>
        </a>
        <?php endforeach;?>
    </div>
    <?php endif; ?>

</body>
</html>