<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= esc($page['title']); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/images.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="assets/scripts/global.js" defer></script>
    <script src="assets/scripts/navigation.js" defer></script>
</head>

<body>
<div id="wrapper">
<header>

    <a href="login.php" class="logo">
        <img src="assets/images/punkemart.svg"
             alt="PunkéMart">
    </a>

</header>


<main>

    <div class="textContainer">

        <p>Login not available, click below to redirect to either the admin pages, or public pages:</p>

        <div class="redirect-buttons">
            <a href="admin_home.php" class="action-button">Admin</a>
            <a href="index.php" class="action-button">Public</a>
        </div>

    </div>

</main>

<footer>
    Copyright &copy; 2026<br>
    This page was last updated on:
    <span class="lastModified"></span>
</footer>

</div>
</body>

</html>