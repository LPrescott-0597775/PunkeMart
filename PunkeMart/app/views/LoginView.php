<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= esc($page['title']); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= STYLE_URL ?>styles.css" />
    <link rel="stylesheet" href="<?= STYLE_URL ?>images.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="<?= SCRIPT_URL ?>global.js" defer></script>
    <script src="<?= SCRIPT_URL ?>navigation.js" defer></script>
</head>

<body>
	<?php require_once PARTIAL_PATH . 'header.php'; ?>
		<main>
			<div class="textContainer">
			<h2>Login</h2>
			<?php $error = $page['error'] ?? ''; ?>
			<?php if ($error !== ''): ?>
				<p><?= esc($error) ?></p>
			<?php endif; ?>
			<form method="post" action="<?= BASE_URL ?>index.php?page=login">
				<p><label for="username">Username</label>
				<input type="text" name="username" id="username" autocomplete="username" required></p>
				<p><label for="password">Password</label>
				<input type="password" name="password" id="password" autocomplete="current-password" required></p>
				<div class="formActions">
					<button type="submit">Login</button>
					<a class="action-button" href="<?= BASE_URL ?>index.php?page=home">Return to Public Site</a>
				</div>
			</form>
			</div>
		</main>
	<?php require_once PARTIAL_PATH . 'footer.php'; ?>
</body>

</html>