let reservation_select = document.getElementById('reservation-id');

function addReservationOption(reservation){
	if (reservation.status === "Completed"){
		let option = document.createElement('option');
		option.value = reservation.id;
		option.innerText = reservation.equipment + " - " + reservation.time;
		reservation_select.appendChild(option);
	}
}

reservations.forEach(addReservationOption);

function validateFaultForm() {
	clearErrors();
	let reservationId = document.getElementById('reservation-id').value;
	let faultType = document.getElementById('fault-type').value;
	let severity = getRadio('severity');
	let description = document.getElementById('description').value;
	let faultPhoto = document.getElementById('fault-photo');
	let stillUsable = getRadio('still_usable');
	let valid = true;

	if (isEmpty(reservationId)) {
		showError('reservation-id', "Please select a reservation.");
		valid = false;
	}

	if (isEmpty(faultType)) {
		showError('fault-type', "Please select a fault type.");
		valid = false;
	}

	if (isEmpty(severity)) {
		let err = document.getElementById('severity-error');
		if (err) { err.innerText = "Please select a severity."; }
		valid = false;
	}

	if (isEmpty(description)) {
		showError('description', "Please enter a description.");
		valid = false;
	} else if (description.trim().length < 20) {
		showError('description', "Description must be at least 20 characters.");
		valid = false;
	}

	if (faultPhoto.files && faultPhoto.files.length > 0) {
		if (!isImageFile(faultPhoto)) {
			showError('fault-photo', "Please select a valid image file.");
			valid = false;
		} else if (isTooBig(faultPhoto, MAX_FILE_MB)) {
			showError('fault-photo', "Image must be 2MB or smaller.");
			valid = false;
		}
	}

	if (isEmpty(stillUsable)) {
		let err = document.getElementById('still-usable-error');
		if (err) { err.innerText = "Please select an option."; }
		valid = false;
	}

	let message = document.getElementById('fault-message');
	if (valid) {
		message.innerText = "Fault report submitted successfully!";
		message.style.color = "#15803d";
	} else {
		message.innerText = "";
	}
	return false;
}

let faultForm = document.getElementById('fault-form');
faultForm.addEventListener('submit', function(event) {
	event.preventDefault();
	validateFaultForm();
});
