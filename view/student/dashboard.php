<?php
session_start();
require_once("../../model/StudentModel.php");

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
	header("Location: ../login.php?loginerror=Please login as student first");
	exit();
}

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
$cssPath = "../../assets/css/style.css";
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
<?php require_once("../layout/footer.php"); ?>
