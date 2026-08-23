<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un article — Souk</title>
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="custom.css">
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">

    <?php
      session_start();
      $msg = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    $erreur = [];

    if (
        isset($_POST['nom']) && isset($_POST['prix']) && isset($_POST['quantite']) &&
        isset($_POST['description']) && isset($_FILES['image']) && isset($_POST['sel'])
    ) {
        $nom = htmlspecialchars(trim($_POST['nom']));
        $prix = htmlspecialchars(trim($_POST['prix']));
        $quantite = htmlspecialchars(trim($_POST['quantite']));
        $description = htmlspecialchars(trim($_POST['description']));
        $sel = htmlspecialchars(trim($_POST['sel']));

        $image = $_FILES['image']['name'];
        $tmp_image = $_FILES['image']['tmp_name'];

        if (empty($nom)) $erreur[] = 'Le nom est obligatoire';
        if (empty($prix)) $erreur[] = 'Le prix est obligatoire';
        if (empty($quantite)) $erreur[] = 'La quantité est obligatoire';
        if (empty($description)) $erreur[] = 'La description est obligatoire';
        if (empty($image)) $erreur[] = "L'image est obligatoire";
        if (empty($sel)) $erreur[] = 'La catégorie est obligatoire';

        if (!empty($erreur)) {
            foreach ($erreur as $err) {
                $msg .= '<div class="alert alert-danger">' . $err . '</div>';
            }
        } else {
            move_uploaded_file($tmp_image, 'uploads/' . $image);

            try {
                require 'connexion.php';
                $sql = "INSERT INTO article(nom_article, prix_article, quantite_article, description_article, image_article, id_categorie) 
                VALUES(:nom, :prix, :quantite, :description, :image, :categorie)";
                $stm = $pdo->prepare($sql);
                $stm->bindParam(':nom', $nom);
                $stm->bindParam(':prix', $prix);
                $stm->bindParam(':quantite', $quantite);
                $stm->bindParam(':description', $description);
                $stm->bindParam(':image', $image);
                $stm->bindParam(':categorie', $sel);

                if ($stm->execute() && $stm->rowCount() > 0) {
                    $msg .= '<div class="alert alert-success">Article ajouté avec succès</div>';
                } else {
                    $msg .= '<div class="alert alert-danger">Erreur lors de l\'ajout</div>';
                }
            } catch (PDOException $e) {
                $msg .= '<div class="alert alert-danger">Erreur PDO : ' . $e->getMessage() . '</div>';
            }
        }
    }
}
    ?>
</head>
<body>

    <nav class="souk-nav">
      <div class="souk-nav-inner">
        <a href="liste.php" class="souk-brand"><span class="star8 white"></span> Souk</a>
        <div style="flex:1"></div>
        <a href="panier.php" class="souk-cart" aria-label="Panier">
          <i class="bi bi-cart3"></i>
          <?php $cartCount = isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0; ?>
          <?php if($cartCount>0): ?><span class="souk-cart-badge"><?= $cartCount ?></span><?php endif; ?>
        </a>
      </div>
    </nav>

    <div class="souk-form-wrap">
      <div class="souk-form-card">
        <div class="souk-form-head">
          <span class="star8 white lg"></span>
          <h1>Ajouter un nouvel article</h1>
        </div>
        <div class="souk-form-body">
          <?php echo $msg; ?>
          <form action="" method="POST" enctype="multipart/form-data">
            <div class="souk-field">
              <label>Nom de l'article</label>
              <input type="text" name="nom" id="nom">
            </div>

            <div class="souk-field">
              <label>Prix de l'article</label>
              <input type="text" name="prix" id="prix">
            </div>

            <div class="souk-field">
              <label>Quantité</label>
              <input type="number" name="quantite" id="quantite">
            </div>

            <div class="souk-field">
              <label>Description</label>
              <textarea name="description" id="description" cols="80" rows="5"></textarea>
            </div>

            <div class="souk-field">
              <label>Image</label>
              <input type="file" name="image" id="image">
            </div>

            <div class="souk-field">
              <label>Catégorie</label>
              <select name="sel" id="sel">
                <option value="1">Pottery &amp; Ceramics</option>
                <option value="2">Textiles &amp; Rugs</option>
                <option value="3">Leather Goods</option>
                <option value="4">Woodwork</option>
                <option value="5">Metalwork &amp; Lanterns</option>
                <option value="6">Jewelry &amp; Accessories</option>
                <option value="7">Home Decor</option>
              </select>
            </div>

            <button type="submit" class="souk-submit">Ajouter l'article</button>
          </form>
        </div>
      </div>
    </div>

</body>
</html>