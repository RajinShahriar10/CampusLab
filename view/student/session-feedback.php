<?php
session_start();
require_once("../../model/StudentModel.php");

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
	header("Location: ../login.php?loginerror=Please login as student first");
	exit();
}

$studentModel = new StudentModel();
$reservations = $studentModel->getReservationsByEmail($_SESSION['email']);

$pageTitle = "Session Feedback";
$cssPath = "../../assets/css/style.css";
$sidebarText = "Student";
$menuLinks = [
	["text" => "Dashboard", "href" => "dashboard.php"],
	["text" => "Book Equipment", "href" => "equipment-catalogue.php"],
	["text" => "My Reservations", "href" => "my-reservations.php"],
	["text" => "Report Fault", "href" => "report-fault.php"],
	["text" => "Session Feedback", "href" => "session-feedback.php", "active" => true],
	["text" => "Logout", "href" => "../../controller/logoutController.php"]
];

require_once("../layout/header.php");
?>
			<h2>Session Feedback</h2>

			<form action="../../controller/feedbackController.php" method="post">
				<fieldset>
					<legend>Feedback</legend>
					<label for="reservation-id">Completed Reservation:</label>
					<select id="reservation-id" name="reservation_id" required>
						<option value="">Select a reservation</option>
						<?php
						for ($i = 0; $i < count($reservations); $i++) {
							$r = $reservations[$i];
							echo "<option value='" . $r['id'] . "'>" . $r['equipment_name'] . " - " . $r['booking_date'] . "</option>";
						}
						?>
					</select>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['feedback_reservation_error']) ? $_SESSION['feedback_reservation_error'] : ""; ?></span>
					<br />
					<label>Rating (1 = poor, 5 = excellent):</label>
					<br />
					<input type="radio" id="rating-1" name="rating" value="1" required /> 1
					<br />
					<input type="radio" id="rating-2" name="rating" value="2" /> 2
					<br />
					<input type="radio" id="rating-3" name="rating" value="3" /> 3
					<br />
					<input type="radio" id="rating-4" name="rating" value="4" /> 4
					<br />
					<input type="radio" id="rating-5" name="rating" value="5" /> 5
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['rating_error']) ? $_SESSION['rating_error'] : ""; ?></span>
					<br />
					<label for="equipment-condition">Equipment Condition:</label>
					<select id="equipment-condition" name="equipment_condition" required>
						<option value="">Select condition</option>
						<option value="excellent">Excellent</option>
						<option value="good">Good</option>
						<option value="fair">Fair</option>
						<option value="poor">Poor</option>
					</select>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['condition_error']) ? $_SESSION['condition_error'] : ""; ?></span>
					<br />
					<label>Was the technician helpful:</label>
					<br />
					<input type="radio" id="technician-helpful-yes" name="technician_helpful" value="yes" required /> Yes
					<br />
					<input type="radio" id="technician-helpful-no" name="technician_helpful" value="no" /> No
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['helpful_error']) ? $_SESSION['helpful_error'] : ""; ?></span>
					<br />
					<label for="comments">Comments:</label>
					<br />
					<textarea id="comments" name="comments" rows="4" cols="40" maxlength="500"></textarea>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['comments_error']) ? $_SESSION['comments_error'] : ""; ?></span>
					<br />
					<input type="submit" value="Submit Feedback" />
					<input type="reset" />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['feedback_general_error']) ? $_SESSION['feedback_general_error'] : ""; ?></span>
					<span style="color: green;"><?php echo isset($_GET['message']) ? $_GET['message'] : ""; ?></span>
				</fieldset>
			</form>
<?php require_once("../layout/footer.php"); ?>
