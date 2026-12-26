<?php
require_once("./auth.php");
require_once("../../model/StudentModel.php");

$studentModel = new StudentModel();
$equipmentList = $studentModel->getEquipment();
$reservations = $studentModel->getReservationsByEmail($_SESSION['email']);

$nextReservation = "No reservation yet";
$pendingCount = 0;
for ($i = 0; $i < count($reservations); $i++) {
	if ($reservations[$i]['status'] === 'Pending') {
		$pendingCount++;
	}
}
if (count($reservations) > 0) {
	$nextReservation = $reservations[0]['equipment_name'] . " - " . $reservations[0]['lab_name'] . " (" . $reservations[0]['booking_date'] . " " . $reservations[0]['start_time'] . "-" . $reservations[0]['end_time'] . ")";
}

$pageTitle = "Student Dashboard";
$assetPrefix = "../../";
$cssPath = "../../assets/css/style.css";
$extraHead = '<script src="../../assets/js/equipment-ajax.js"></script>';
$sidebarText = "Student";
$menuLinks = [
	["text" => "Dashboard", "href" => "dashboard.php", "active" => true],
	["text" => "Book Equipment", "href" => "equipment-catalogue.php"],
	["text" => "My Reservations", "href" => "my-reservations.php"],
	["text" => "Report Fault", "href" => "report-fault.php"],
	["text" => "Session Feedback", "href" => "session-feedback.php"],
	["text" => "Logout", "href" => "../../controller/logoutController.php"]
];

require_once("../layout/header.php");
?>
			<h2>Student Dashboard</h2>
			<p>Welcome, <?php echo $_SESSION['name']; ?> (<?php echo $_SESSION['email']; ?>)</p>
			<p>You last logged in on: <?php echo isset($_SESSION['last_login']) ? $_SESSION['last_login'] : ""; ?></p>
			<h3>Next Reservation</h3>
			<p><?php echo $nextReservation; ?></p>
			<h3>Pending Requests</h3>
			<p><?php echo $pendingCount; ?></p>
			<h3>My Reservations</h3>
			<p><a href="my-reservations.php">View QR for approved reservations</a></p>
			<br />

			<form action="dashboard.php" method="get">
				<fieldset>
					<legend>Live Equipment Availability</legend>
					<label for="lab-id">Lab:</label>
					<select id="lab-id" name="lab">
						<option value="">All labs</option>
						<option value="IEC Lab">IEC (Introduction to Electrical Circuits) Lab</option>
						<option value="Electronic Device Lab">Electronic Device Lab</option>
						<option value="Digital Logic and Circuits Lab">Digital Logic and Circuits Lab</option>
						<option value="Microprocessor Lab">Microprocessor Lab</option>
					</select>
					<br />
					<label for="category">Category:</label>
					<select id="category" name="category">
						<option value="">All categories</option>
						<option value="Measuring Instrument">Measuring Instrument</option>
						<option value="Power Supply">Power Supply</option>
						<option value="Signal Generator">Signal Generator</option>
						<option value="Trainer Kit">Trainer Kit</option>
						<option value="Microcontroller Board">Microcontroller Board</option>
					</select>
					<br />
					<input type="submit" value="Search" />
				</fieldset>
			</form>

			<br />
			<div id="availability-list">
				<?php
				$labFilter = isset($_GET['lab']) ? $_GET['lab'] : "";
				$categoryFilter = isset($_GET['category']) ? $_GET['category'] : "";
				$found = false;
				for ($i = 0; $i < count($equipmentList); $i++) {
					$item = $equipmentList[$i];
					$ok = true;
					if ($labFilter !== "" && $item['lab'] !== $labFilter) {
						$ok = false;
					}
					if ($categoryFilter !== "" && $item['category'] !== $categoryFilter) {
						$ok = false;
					}
					if ($ok) {
						$found = true;
						echo "<h4>" . $item['name'] . "</h4>";
						echo "<p>" . $item['lab'] . " | " . $item['category'] . "</p>";
						echo "<p>Status: " . $item['status'] . "</p>";
						echo "<a href='equipment-catalogue.php?equipment_id=" . $item['id'] . "'>Book Now</a>";
						echo "<hr />";
					}
				}
				if (!$found) {
					echo "<p>No equipment found.</p>";
				}
				?>
			</div>

			<br />
			<fieldset>
				<legend>Live Equipment Availability (AJAX)</legend>
				<label for="ajax-lab">Lab:</label>
				<select id="ajax-lab">
					<option value="">All labs</option>
					<option value="IEC Lab">IEC (Introduction to Electrical Circuits) Lab</option>
					<option value="Electronic Device Lab">Electronic Device Lab</option>
					<option value="Digital Logic and Circuits Lab">Digital Logic and Circuits Lab</option>
					<option value="Microprocessor Lab">Microprocessor Lab</option>
				</select>
				<br />
				<label for="ajax-category">Category:</label>
				<select id="ajax-category">
					<option value="">All categories</option>
					<option value="Measuring Instrument">Measuring Instrument</option>
					<option value="Power Supply">Power Supply</option>
					<option value="Signal Generator">Signal Generator</option>
					<option value="Trainer Kit">Trainer Kit</option>
					<option value="Microcontroller Board">Microcontroller Board</option>
				</select>
				<br />
				<label for="ajax-search">Search:</label>
				<input type="text" id="ajax-search" placeholder="e.g. Oscilloscope, Multimeter" />
				<br />
				<button type="button" onclick="fetchEquipmentAvailability()">Load Live Availability</button>
				<br />
				<br />
				<table id="availability_table">
					<tr>
						<th>Name</th>
						<th>Lab</th>
						<th>Category</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</table>
			</fieldset>
			<br />
			<a href="../../controller/themeController.php?currentPage=student/dashboard">Switch to <?php echo $currentTheme === "light" ? "dark" : "light" ?> mode</a>
<?php require_once("../layout/footer.php"); ?>
