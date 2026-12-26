let equipment_list = document.getElementById('equipment-list');
let equipment_select = document.getElementById('equipment-id');

function addEquipmentItem(item){
	let img = document.createElement('img');
	img.src = "../assets/images/" + item.image;
	img.alt = item.name;
	img.width = 80;
	img.height = 80;
	equipment_list.appendChild(img);

	let name_h4 = document.createElement('h4');
	name_h4.innerText = item.name;
	equipment_list.appendChild(name_h4);

	let info_p = document.createElement('p');
	info_p.innerText = item.lab + " | " + item.category;
	equipment_list.appendChild(info_p);

	let status_p = document.createElement('p');
	status_p.innerText = "Status: " + item.status;
	equipment_list.appendChild(status_p);

	if (item.status === "Available") {
		let book_link = document.createElement('a');
		book_link.href = "#booking-request";
		book_link.innerText = "Book";
		book_link.addEventListener('click', function() {
			document.getElementById('equipment-id').value = item.id;
		});
		equipment_list.appendChild(book_link);
	} else {
		let waitlist_note = document.createElement('p');
		waitlist_note.innerText = "This item is currently booked.";
		equipment_list.appendChild(waitlist_note);
	}
	let hr = document.createElement('hr');
	equipment_list.appendChild(hr);
}
function addEquipmentOption(item) {
	let option = document.createElement('option');
	option.value = item.id;
	option.innerText = item.name + " - " + item.lab;
	equipment_select.appendChild(option);
}
equipment.forEach(addEquipmentItem);
equipment.forEach(addEquipmentOption);

function showEquipment(list) {
	equipment_list.innerHTML = "";
	if (list.length === 0) {
		let msg = document.createElement('p');
		msg.innerText = "No equipment found.";
		equipment_list.appendChild(msg);
		return;
	}
	list.forEach(addEquipmentItem);
}

function filterEquipment() {
	let labValue = document.getElementById('lab-id').value;
	let categoryValue = document.getElementById('category').value;
	let searchValue = document.getElementById('search').value.trim().toLowerCase();

	let filtered = [];
	for (let i = 0; i < equipment.length; i++) {
		let item = equipment[i];
		let ok = true;

		if (labValue === "1" && item.lab !== "IEC Lab") { ok = false; }
		if (labValue === "2" && item.lab !== "Electronic Device Lab") { ok = false; }
		if (labValue === "3" && item.lab !== "Digital Logic and Circuits Lab") { ok = false; }
		if (labValue === "4" && item.lab !== "Microprocessor Lab") { ok = false; }

		if (categoryValue !== "") {
			let cat = item.category.toLowerCase().replace(/ /g, "_");
			if (cat !== categoryValue) { ok = false; }
		}

		if (searchValue !== "") {
			let text = (item.name + " " + item.lab + " " + item.category).toLowerCase();
			if (text.indexOf(searchValue) === -1) { ok = false; }
		}

		if (ok) {
			filtered.push(item);
		}
	}
	showEquipment(filtered);
}

let filterForm = document.getElementById('filter-form');
filterForm.addEventListener('submit', function(event) {
	event.preventDefault();
	filterEquipment();
});

let filterReset = document.getElementById('filter-reset');
filterReset.addEventListener('click', function() {
	showEquipment(equipment);
});

function validateBooking() {
	clearErrors();
	let equipmentId = document.getElementById('equipment-id').value;
	let bookingDate = document.getElementById('booking-date').value;
	let startTime = document.getElementById('start-time').value;
	let endTime = document.getElementById('end-time').value;
	let purpose = document.getElementById('purpose').value;
	let agreeRules = document.getElementById('agree-rules').checked;
	let valid = true;

	if (isEmpty(equipmentId)) {
		showError('equipment-id', "Please select an equipment.");
		valid = false;
	}

	if (isEmpty(bookingDate)) {
		showError('booking-date', "Please select a date.");
		valid = false;
	} else if (isPastDate(bookingDate)) {
		showError('booking-date', "Booking date cannot be in the past.");
		valid = false;
	}

	if (isEmpty(startTime)) {
		showError('start-time', "Please select a start time.");
		valid = false;
	} else if (startTime < LAB_OPEN || startTime > LAB_CLOSE) {
		showError('start-time', "Start time must be within lab hours (09:00 - 17:00).");
		valid = false;
	}

	if (isEmpty(endTime)) {
		showError('end-time', "Please select an end time.");
		valid = false;
	} else if (endTime < LAB_OPEN || endTime > LAB_CLOSE) {
		showError('end-time', "End time must be within lab hours (09:00 - 17:00).");
		valid = false;
	}

	if (!isEmpty(startTime) && !isEmpty(endTime)) {
		if (!isEndAfterStart(startTime, endTime)) {
			showError('end-time', "End time must be after start time.");
			valid = false;
		} else if (hoursBetween(startTime, endTime) > MAX_BOOKING_HOURS) {
			showError('end-time', "Booking cannot be more than 2 hours.");
			valid = false;
		}
	}

	if (isEmpty(purpose)) {
		showError('purpose', "Please enter the purpose.");
		valid = false;
	} else if (purpose.trim().length < 10) {
		showError('purpose', "Purpose must be at least 10 characters.");
		valid = false;
	}

	if (!agreeRules) {
		showError('agree-rules', "You must agree to the lab rules.");
		valid = false;
	}

	let message = document.getElementById('booking-message');
	if (valid) {
		message.innerText = "Booking request submitted successfully!";
	} else {
		message.innerText = "";
	}
	return false;
}

let bookingForm = document.getElementById('booking-form');
bookingForm.addEventListener('submit', function(event) {
	event.preventDefault();
	validateBooking();
});

