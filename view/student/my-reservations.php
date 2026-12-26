<?php
session_start();
require_once("../../model/StudentModel.php");

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
	header("Location: ../login.php?loginerror=Please login as student first");
	exit();
}

$studentModel = new StudentModel();
$reservations = $studentModel->getReservationsByEmail($_SESSION['email']);

$pageTitle = "My Reservations";
$cssPath = "../../assets/css/style.css";
$sidebarText = "Student";
$menuLinks = [
	["text" => "Dashboard", "href" => "dashboard.php"],
	["text" => "Book Equipment", "href" => "equipment-catalogue.php"],
	["text" => "My Reservations", "href" => "my-reservations.php", "active" => true],
	["text" => "Report Fault", "href" => "report-fault.php"],
	["text" => "Session Feedback", "href" => "session-feedback.php"],
	["text" => "Logout", "href" => "../../controller/logoutController.php"]
];

require_once("../layout/header.php");
?>
			<h2>My Reservations</h2>
			<span style="color: green;"><?php echo isset($_GET['message']) ? $_GET['message'] : ""; ?></span>
			<h3>Upcoming Reservations</h3>
			<table>
				<tr>
					<th>Equipment</th>
					<th>Lab</th>
					<th>Date / Time</th>
					<th>Status</th>
				</tr>
				<?php
				$foundUpcoming = false;
				for ($i = 0; $i < count($reservations); $i++) {
					$r = $reservations[$i];
					if ($r['status'] !== 'Completed') {
						$foundUpcoming = true;
						echo "<tr>";
						echo "<td>" . $r['equipment_name'] . "</td>";
						echo "<td>" . $r['lab_name'] . "</td>";
						echo "<td>" . $r['booking_date'] . " " . $r['start_time'] . "-" . $r['end_time'] . "</td>";
						echo "<td>" . $r['status'] . "</td>";
						echo "</tr>";
					}
				}
				if (!$foundUpcoming) {
					echo "<tr><td colspan='4'>No upcoming reservations.</td></tr>";
				}
				?>
			</table>
			<br />
			<h3>Past Reservations</h3>
			<table>
				<tr>
					<th>Equipment</th>
					<th>Lab</th>
					<th>Date / Time</th>
					<th>Status</th>
				</tr>
				<?php
				$foundPast = false;
				for ($i = 0; $i < count($reservations); $i++) {
					$r = $reservations[$i];
					if ($r['status'] === 'Completed') {
						$foundPast = true;
						echo "<tr>";
						echo "<td>" . $r['equipment_name'] . "</td>";
						echo "<td>" . $r['lab_name'] . "</td>";
						echo "<td>" . $r['booking_date'] . " " . $r['start_time'] . "-" . $r['end_time'] . "</td>";
						echo "<td>" . $r['status'] . "</td>";
						echo "</tr>";
					}
				}
				if (!$foundPast) {
					echo "<tr><td colspan='4'>No past reservations.</td></tr>";
				}
				?>
			</table>
			<br />
			<h3 id="qr-code">Check-in QR Code</h3>
			<img src="../../assets/images/dummy qr.jpeg" alt="Check-in QR code" width="120" height="120" />
			<p>Show this QR code to the Lab Technician.</p>
<?php require_once("../layout/footer.php"); ?>
