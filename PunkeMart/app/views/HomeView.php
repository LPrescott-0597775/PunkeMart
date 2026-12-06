<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= esc($page['title']); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= STYLE_URL ?>styles.css" />
    <link rel="stylesheet" href="<?= STYLE_URL ?>images.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="<?= SCRIPT_URL ?>navigation.js" defer></script>
    <script src="<?= SCRIPT_URL ?>global.js" defer></script>
</head>

<body>
<div id="wrapper">
<?php require PARTIAL_PATH . 'header.php'; ?>


<main>

    <img src="<?= IMAGE_URL ?>punkemart_home_promo.jpg"
         alt=""
         class="homeImage">

    <div class="textContainer">

        <p>At Punk&#233;Mart, we asked ourselves one very important question: “What if Pokémon had a punk phase?” Nobody stopped us, so here we are. We make gear for trainers who think catching ’em all sounds better with an electric guitar, some ripped jeans, their favorite combat boots, and an attitude.</p>

        <p>Whether you’re set on defining your own meta or just here for the spooky ghost types, we’ve got something for you. So grab your favorite Poké Ball, crank up the music, and embrace your inner rebel. Go catch ’em all, and look cool doing it!</p>

    </div>

    <div class="shopnow">
        <a class="shopnow" href="<?= BASE_URL ?>index.php?page=shop">Shop Now!</a>
    </div>

</main>

<?php require PARTIAL_PATH . 'footer.php'; ?>

</div>

</body>

</html>