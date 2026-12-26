<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
$currentTheme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light";
$themeCssPath = $assetPrefix . "assets/css/" . $currentTheme . ".css";
$themeLabel = $currentTheme === "light" ? "dark" : "light";
?>
<!DOCTYPE html>
<html>
<head>
	<title><?php echo $pageTitle; ?></title>
	<link rel="stylesheet" href="<?php echo $cssPath; ?>">
	<link rel="stylesheet" href="<?php echo $themeCssPath; ?>">
	<?php if (isset($extraHead)) { echo $extraHead; } ?>
</head>
<body>
	<div class="container">
		<div class="sidebar">
			<h1>CampusLab</h1>
			<p><?php echo $sidebarText; ?></p>
			<?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) { ?>
				<p>Welcome, <?php echo $_SESSION['name']; ?> (<?php echo $_SESSION['role']; ?>)</p>
			<?php } ?>
			<ul>
				<?php foreach ($menuLinks as $link) { ?>
					<li><a class="<?php echo isset($link['active']) && $link['active'] ? 'active' : ''; ?>" href="<?php echo $link['href']; ?>"><?php echo $link['text']; ?></a></li>
				<?php } ?>
			</ul>
		</div>
		<div class="main-content">
