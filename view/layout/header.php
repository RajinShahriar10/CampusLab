<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
	<title><?php echo $pageTitle; ?></title>
	<link rel="stylesheet" href="<?php echo $cssPath; ?>">
</head>
<body>
	<div class="container">
		<div class="sidebar">
			<h1>CampusLab</h1>
			<p><?php echo $sidebarText; ?></p>
			<ul>
				<?php foreach ($menuLinks as $link) { ?>
					<li><a class="<?php echo isset($link['active']) && $link['active'] ? 'active' : ''; ?>" href="<?php echo $link['href']; ?>"><?php echo $link['text']; ?></a></li>
				<?php } ?>
			</ul>
		</div>
		<div class="main-content">
