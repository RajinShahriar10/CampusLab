let upcoming_div = document.getElementById('upcoming');
let past_div = document.getElementById('past');

function makeTable(){
	let table = document.createElement('table');

	let header_row = document.createElement('tr');
	header_row.style.fontStyle = 'italic';

	let equipmentTH = document.createElement('th');
	equipmentTH.innerText = "Equipment";
	let labTH = document.createElement('th');
	labTH.innerText = "Lab";
	let timeTH = document.createElement('th');
	timeTH.innerText = "Date / Time";
	let statusTH = document.createElement('th');
	statusTH.innerText = "Status";
	let actionsTH = document.createElement('th');
	actionsTH.innerText = "Actions";

	header_row.appendChild(equipmentTH);
	header_row.appendChild(labTH);
	header_row.appendChild(timeTH);
	header_row.appendChild(statusTH);
	header_row.appendChild(actionsTH);

	table.appendChild(header_row);
	return table;
}

let upcoming_table = makeTable();
let past_table = makeTable();

upcoming_div.appendChild(upcoming_table);
past_div.appendChild(past_table);

function showReservationMessage(text, isError) {
	let msg = document.getElementById('reservation-message');
	msg.innerText = text;
	if (isError) {
		msg.style.color = "#dc2626";
	} else {
		msg.style.color = "#15803d";
	}
}

function addReservationRow(reservation) {
	let row = document.createElement('tr');

	let equipment_td = document.createElement('td');
	equipment_td.innerText = reservation.equipment;
	row.appendChild(equipment_td);

	let td_html = "<td>" + reservation.lab + "</td>";
	td_html += "<td>" + reservation.time + "</td>";
	td_html += "<td>" + reservation.status + "</td>";
	row.innerHTML += td_html;

	let actions_td = document.createElement('td');
	let actions_html = "";

	if (reservation.status === "Completed") {
		actions_html += "<a href='report-fault.html'>Report Fault</a> ";
		actions_html += "<a href='session-feedback.html'>Rate Session</a>";
		actions_html += "<form action='#' method='post' class='receipt-form'>";
		actions_html += "<input type='hidden' name='reservation_id' value='" + reservation.id + "' />";
		actions_html += "<button type='submit'>Download Receipt</button>";
		actions_html += "</form>";
	} else {
		if (reservation.status === "Approved") {
			actions_html += "<a href='#qr-code'>View QR</a>";
		}
		actions_html += "<form action='#' method='post' class='reschedule-form'>";
		actions_html += "<fieldset>";
		actions_html += "<legend>Reschedule</legend>";
		actions_html += "<input type='hidden' name='reservation_id' value='" + reservation.id + "' />";
		actions_html += "<label for='new-date-" + reservation.id + "'>New Date:</label> ";
		actions_html += "<input type='date' id='new-date-" + reservation.id + "' name='new_date' required /><br />";
		actions_html += "<label for='new-start-time-" + reservation.id + "'>New Start Time:</label> ";
		actions_html += "<input type='time' id='new-start-time-" + reservation.id + "' name='new_start_time' required /><br />";
		actions_html += "<label for='new-end-time-" + reservation.id + "'>New End Time:</label> ";
		actions_html += "<input type='time' id='new-end-time-" + reservation.id + "' name='new_end_time' required /><br />";
		actions_html += "<label for='reason-" + reservation.id + "'>Reason:</label> ";
		actions_html += "<input type='text' id='reason-" + reservation.id + "' name='reason' maxlength='150' /><br />";
		actions_html += "<span class='error' id='reschedule-error-" + reservation.id + "'></span><br />";
		actions_html += "<button type='submit'>Reschedule</button>";
		actions_html += "</fieldset>";
		actions_html += "</form>";
		actions_html += "<form action='#' method='post' class='cancel-form'>";
		actions_html += "<fieldset>";
		actions_html += "<legend>Cancel</legend>";
		actions_html += "<input type='hidden' name='reservation_id' value='" + reservation.id + "' />";
		actions_html += "<label for='cancel-reason-" + reservation.id + "'>Reason:</label> ";
		actions_html += "<select id='cancel-reason-" + reservation.id + "' name='cancel_reason' required>";
		actions_html += "<option value=''>Select a reason</option>";
		actions_html += "<option value='change_of_plan'>Change of plan</option>";
		actions_html += "<option value='schedule_conflict'>Schedule conflict</option>";
		actions_html += "<option value='no_longer_needed'>No longer needed</option>";
		actions_html += "<option value='other'>Other</option>";
		actions_html += "</select><br />";
		actions_html += "<input type='checkbox' id='confirm-cancel-" + reservation.id + "' name='confirm_cancel' required /> Yes, cancel this reservation<br />";
		actions_html += "<span class='error' id='cancel-error-" + reservation.id + "'></span><br />";
		actions_html += "<button type='submit'>Cancel Reservation</button>";
		actions_html += "</fieldset>";
		actions_html += "</form>";
	}

	actions_td.innerHTML += actions_html;
	row.appendChild(actions_td);

	if (reservation.status === "Completed") {
		past_table.appendChild(row);
	} else {
		upcoming_table.appendChild(row);
	}
}

reservations.forEach(addReservationRow);

let rescheduleForms = document.querySelectorAll('.reschedule-form');
for (let i = 0; i < rescheduleForms.length; i++) {
	rescheduleForms[i].addEventListener('submit', function(event) {
		event.preventDefault();
		let form = event.target;
		let reservationId = form.querySelector('input[name="reservation_id"]').value;
		let newDate = form.querySelector('input[name="new_date"]').value;
		let newStart = form.querySelector('input[name="new_start_time"]').value;
		let newEnd = form.querySelector('input[name="new_end_time"]').value;
		let errorSpan = document.getElementById('reschedule-error-' + reservationId);
		errorSpan.innerText = "";

		if (isEmpty(newDate)) {
			errorSpan.innerText = "Please select a new date.";
			return;
		}
		if (isPastDate(newDate)) {
			errorSpan.innerText = "New date cannot be in the past.";
			return;
		}
		if (isEmpty(newStart) || isEmpty(newEnd)) {
			errorSpan.innerText = "Please select start and end time.";
			return;
		}
		if (newStart < LAB_OPEN || newEnd > LAB_CLOSE) {
			errorSpan.innerText = "Time must be within lab hours (09:00 - 17:00).";
			return;
		}
		if (!isEndAfterStart(newStart, newEnd)) {
			errorSpan.innerText = "End time must be after start time.";
			return;
		}
		if (hoursBetween(newStart, newEnd) > MAX_BOOKING_HOURS) {
			errorSpan.innerText = "Booking cannot be more than 2 hours.";
			return;
		}

		showReservationMessage("Reschedule request submitted for reservation #" + reservationId + ".", false);
	});
}

let cancelForms = document.querySelectorAll('.cancel-form');
for (let i = 0; i < cancelForms.length; i++) {
	cancelForms[i].addEventListener('submit', function(event) {
		event.preventDefault();
		let form = event.target;
		let reservationId = form.querySelector('input[name="reservation_id"]').value;
		let reason = form.querySelector('select[name="cancel_reason"]').value;
		let confirmBox = form.querySelector('input[name="confirm_cancel"]').checked;
		let errorSpan = document.getElementById('cancel-error-' + reservationId);
		errorSpan.innerText = "";

		if (isEmpty(reason)) {
			errorSpan.innerText = "Please select a reason.";
			return;
		}
		if (!confirmBox) {
			errorSpan.innerText = "Please confirm the cancellation.";
			return;
		}

		showReservationMessage("Reservation #" + reservationId + " cancelled.", false);
		let row = form.parentNode;
		while (row && row.tagName !== "TR") {
			row = row.parentNode;
		}
		if (row && row.parentNode) {
			row.parentNode.removeChild(row);
		}
	});
}

let receiptForms = document.querySelectorAll('.receipt-form');
for (let i = 0; i < receiptForms.length; i++) {
	receiptForms[i].addEventListener('submit', function(event) {
		event.preventDefault();
		let reservationId = event.target.querySelector('input[name="reservation_id"]').value;
		showReservationMessage("Receipt download requested for reservation #" + reservationId + ".", false);
	});
}

