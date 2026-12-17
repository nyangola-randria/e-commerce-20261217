<!--h1>Welcome to the FlightPHP Skeleton Example!</h1>
<!?php if(!empty($message)) { ?>
<h3><!?=$message?></h3-->
<!--?php } ?-->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - E-commerce</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="/" class="logo">E-Varotra</a>
                <ul class="menu">
                    <li><a href="/">Accueil</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1>Bienvenue sur notre boutique</h1>
        
        <section class="product-list">
        <?php foreach($produits as $produit){ ?>

            <article class="product-card">
                <a href="/products/<?= $produit['id'] ?>">
                    <img src="<?= htmlspecialchars($produit['img']) ?>" alt="Produit">
                    <h2><?= htmlspecialchars($produit['name']) ?></h2>
                    <p>Prix : <?= htmlspecialchars($produit['prix']) ?></p>
                </a>
            </article>

        <?php } ?>

            <!-- Ajoutez d'autres produits ici -->
        </section>
    </main>
    <footer>
        <p>&copy; 2025 E-Varotra</p>
    </footer>
</body>
</html>