<?php
session_start();
require_once("../../model/StudentModel.php");

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
	header("Location: ../login.php?loginerror=Please login as student first");
	exit();
}

$studentModel = new StudentModel();
$equipmentList = $studentModel->getEquipment();
$selectedEquipment = isset($_GET['equipment_id']) ? $_GET['equipment_id'] : "";

$pageTitle = "Equipment Catalogue";
$cssPath = "../../assets/css/style.css";
$sidebarText = "Student";
$menuLinks = [
	["text" => "Dashboard", "href" => "dashboard.php"],
	["text" => "Book Equipment", "href" => "equipment-catalogue.php", "active" => true],
	["text" => "My Reservations", "href" => "my-reservations.php"],
	["text" => "Report Fault", "href" => "report-fault.php"],
	["text" => "Session Feedback", "href" => "session-feedback.php"],
	["text" => "Logout", "href" => "../../controller/logoutController.php"]
];

require_once("../layout/header.php");
?>
			<h2>Equipment Catalogue and Booking</h2>
			<form action="equipment-catalogue.php" method="get">
				<fieldset>
					<legend>Filter and Search</legend>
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
					<label for="search">Search:</label>
					<input type="text" id="search" name="search" placeholder="e.g. Oscilloscope, Multimeter" />
					<br />
					<input type="submit" value="Search" />
				</fieldset>
			</form>
			<br />

			<h3>Equipment List</h3>
			<div id="equipment-list">
				<?php
				$labFilter = isset($_GET['lab']) ? $_GET['lab'] : "";
				$categoryFilter = isset($_GET['category']) ? $_GET['category'] : "";
				$search = isset($_GET['search']) ? trim($_GET['search']) : "";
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
					if ($search !== "" && stripos($item['name'], $search) === false && stripos($item['lab'], $search) === false && stripos($item['category'], $search) === false) {
						$ok = false;
					}
					if ($ok) {
						$found = true;
						echo "<h4>" . $item['name'] . "</h4>";
						echo "<p>" . $item['lab'] . " | " . $item['category'] . "</p>";
						echo "<p>Status: " . $item['status'] . "</p>";
						echo "<a href='equipment-catalogue.php?equipment_id=" . $item['id'] . "#booking-request'>Book</a>";
						echo "<hr />";
					}
				}
				if (!$found) {
					echo "<p>No equipment found.</p>";
				}
				?>
			</div>

			<h3 id="booking-request">Booking Request</h3>
			<form action="../../controller/bookingController.php" method="post">
				<fieldset>
					<legend>Booking Request Form</legend>
					<label for="equipment-id">Equipment:</label>
					<select id="equipment-id" name="equipment_id" required>
						<option value="">Select equipment</option>
						<?php
						for ($i = 0; $i < count($equipmentList); $i++) {
							$item = $equipmentList[$i];
							$selected = "";
							if ((string)$item['id'] === (string)$selectedEquipment) {
								$selected = "selected";
							}
							echo "<option value='" . $item['id'] . "' " . $selected . ">" . $item['name'] . " - " . $item['lab'] . "</option>";
						}
						?>
					</select>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['equipment_error']) ? $_SESSION['equipment_error'] : ""; ?></span>
					<br />

					<label for="booking-date">Date:</label>
					<input type="date" id="booking-date" name="booking_date" required />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['booking_date_error']) ? $_SESSION['booking_date_error'] : ""; ?></span>
					<br />
					<label for="start-time">Start Time:</label>
					<input type="time" id="start-time" name="start_time" required />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['start_time_error']) ? $_SESSION['start_time_error'] : ""; ?></span>
					<br />
					<label for="end-time">End Time:</label>
					<input type="time" id="end-time" name="end_time" required />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['end_time_error']) ? $_SESSION['end_time_error'] : ""; ?></span>
					<br />
					<label for="purpose">Purpose:</label>
					<br />
					<textarea id="purpose" name="purpose" rows="3" cols="40" maxlength="250" placeholder="Why do you need this equipment?" required></textarea>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['purpose_error']) ? $_SESSION['purpose_error'] : ""; ?></span>
					<br />
					<input type="checkbox" id="agree-rules" name="agree_rules" required /> Agree to the lab rules
					<br />
					<br />
					<button type="submit">Submit Request</button>
					<button type="reset">Reset</button>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['booking_general_error']) ? $_SESSION['booking_general_error'] : ""; ?></span>
					<span style="color: green;"><?php echo isset($_GET['message']) ? $_GET['message'] : ""; ?></span>
				</fieldset>
			</form>
<?php require_once("../layout/footer.php"); ?>
