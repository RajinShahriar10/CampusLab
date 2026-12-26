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

function validateFeedbackForm() {
	clearErrors();
	let reservationId = document.getElementById('reservation-id').value;
	let rating = getRadio('rating');
	let condition = document.getElementById('equipment-condition').value;
	let helpful = getRadio('technician_helpful');
	let comments = document.getElementById('comments').value;
	let valid = true;

	if (isEmpty(reservationId)) {
		showError('reservation-id', "Please select a reservation.");
		valid = false;
	}

	if (isEmpty(rating)) {
		let err = document.getElementById('rating-error');
		if (err) { err.innerText = "Please select a rating."; }
		valid = false;
	}

	if (isEmpty(condition)) {
		showError('equipment-condition', "Please select equipment condition.");
		valid = false;
	}

	if (isEmpty(helpful)) {
		let err = document.getElementById('technician-helpful-error');
		if (err) { err.innerText = "Please select an option."; }
		valid = false;
	}

	if (!isEmpty(comments) && comments.trim().length < 5) {
		showError('comments', "Comments must be at least 5 characters if provided.");
		valid = false;
	}

	let message = document.getElementById('feedback-message');
	if (valid) {
		message.innerText = "Thank you! Your feedback was submitted.";
		message.style.color = "#15803d";
	} else {
		message.innerText = "";
	}
	return false;
}

let feedbackForm = document.getElementById('feedback-form');
feedbackForm.addEventListener('submit', function(event) {
	event.preventDefault();
	validateFeedbackForm();
});
