<?php
session_start();
require_once("../../model/StudentModel.php");

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
	header("Location: ../login.php?loginerror=Please login as student first");
	exit();
}

$studentModel = new StudentModel();
$reservations = $studentModel->getReservationsByEmail($_SESSION['email']);

$pageTitle = "Report Fault";
$cssPath = "../../assets/css/style.css";
$sidebarText = "Student";
$menuLinks = [
	["text" => "Dashboard", "href" => "dashboard.php"],
	["text" => "Book Equipment", "href" => "equipment-catalogue.php"],
	["text" => "My Reservations", "href" => "my-reservations.php"],
	["text" => "Report Fault", "href" => "report-fault.php", "active" => true],
	["text" => "Session Feedback", "href" => "session-feedback.php"],
	["text" => "Logout", "href" => "../../controller/logoutController.php"]
];

require_once("../layout/header.php");
?>
			<h2>Report Equipment Fault</h2>
			<form action="../../controller/faultReportController.php" method="post">
				<fieldset>
					<legend>Fault Report</legend>
					<label for="reservation-id">Reservation:</label>
					<select id="reservation-id" name="reservation_id" required>
						<option value="">Select a reservation</option>
						<?php
						for ($i = 0; $i < count($reservations); $i++) {
							$r = $reservations[$i];
							echo "<option value='" . $r['id'] . "'>" . $r['equipment_name'] . " - " . $r['booking_date'] . "</option>";
						}
						?>
					</select>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['fault_reservation_error']) ? $_SESSION['fault_reservation_error'] : ""; ?></span>
					<br />
					<label for="fault-type">Fault Type:</label>
					<select id="fault-type" name="fault_type" required>
						<option value="">Select fault type</option>
						<option value="not_powering_on">Not powering on</option>
						<option value="reading_problem">Wrong reading / display problem</option>
						<option value="cable_damage">Probe or cable damaged</option>
						<option value="calibration_error">Calibration error</option>
						<option value="physical_damage">Physical damage</option>
						<option value="other">Other</option>
					</select>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['fault_type_error']) ? $_SESSION['fault_type_error'] : ""; ?></span>
					<br />
					<label>Severity:</label>
					<br />
					<input type="radio" id="severity-low" name="severity" value="low" required /> Low
					<br />
					<input type="radio" id="severity-medium" name="severity" value="medium" /> Medium
					<br />
					<input type="radio" id="severity-high" name="severity" value="high" /> High
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['severity_error']) ? $_SESSION['severity_error'] : ""; ?></span>
					<br />
					<label for="description">Description:</label>
					<br />
					<textarea id="description" name="description" rows="5" cols="40" minlength="20" maxlength="500" placeholder="Write at least 20 characters" required></textarea>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['description_error']) ? $_SESSION['description_error'] : ""; ?></span>
					<br />
					<label>Is the equipment still usable:</label>
					<br />
					<input type="radio" id="still-usable-yes" name="still_usable" value="yes" required /> Yes
					<br />
					<input type="radio" id="still-usable-no" name="still_usable" value="no" /> No
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['still_usable_error']) ? $_SESSION['still_usable_error'] : ""; ?></span>
					<br />
					<br />
					<input type="submit" value="Submit Report" />
					<input type="reset" />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['fault_general_error']) ? $_SESSION['fault_general_error'] : ""; ?></span>
					<span style="color: green;"><?php echo isset($_GET['message']) ? $_GET['message'] : ""; ?></span>
				</fieldset>
			</form>
<?php require_once("../layout/footer.php"); ?>
