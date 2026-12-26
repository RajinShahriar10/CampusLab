<?php
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
	header("Location: ./student/dashboard.php");
	exit();
}

$pageTitle = "Login";
$cssPath = "../assets/css/style.css";
$sidebarText = "Laboratory and Equipment Reservation System";
$menuLinks = [
	["text" => "Login", "href" => "login.php", "active" => true],
	["text" => "Register", "href" => "register.php"],
	["text" => "Forgot Password", "href" => "../common/forgot-password.html"],
	["text" => "Back to Index", "href" => "../index.html"]
];

require_once("./layout/header.php");
?>
			<h2>Login</h2>

			<form action="../controller/loginController.php" method="post">
				<fieldset>
					<legend>Login</legend>
					<label for="login-id">Email:</label>
					<input type="text" id="login-id" name="email" placeholder="Enter your email" required />
					<br />
					<label for="password">Password:</label>
					<input type="password" id="password" name="pass" placeholder="Enter your password" required />
					<br />
				</fieldset>
				<br />
				<input type="submit" value="Login" />
			</form>
			<br />
			<span style="color: red;"><?php echo isset($_GET['loginerror']) ? $_GET['loginerror'] : ''; ?></span>
			<span style="color: green;"><?php echo isset($_GET['message']) ? $_GET['message'] : ''; ?></span>

			<p>Dont have an account? <a href="register.php">Register</a></p>
			<p><a href="../common/forgot-password.html">Forgot Password?</a></p>
<?php require_once("./layout/footer.php"); ?>
