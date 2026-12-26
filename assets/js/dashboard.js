let next_reservation_p = document.getElementById('next-reservation');
let pending_count_p = document.getElementById('pending-count');
let availability_list = document.getElementById('availability-list');

let first = reservations[0];
next_reservation_p.innerText = first.equipment + " - " + first.lab + " (" + first.time + ")";

let pending_count = 0;

function countPending(reservation){
	if (reservation.status === "Pending") {
		pending_count++;
	}
}

reservations.forEach(countPending);
pending_count_p.innerText = pending_count;

function addEquipmentCard(item) {
	let img = document.createElement('img');
	img.src = "../assets/images/" + item.image;
	img.alt = item.name;
	img.width = 80;
	img.height = 80;
	availability_list.appendChild(img);

	let name_h4 = document.createElement('h4');
	name_h4.innerText = item.name;
	availability_list.appendChild(name_h4);

	let info_p = document.createElement('p');
	info_p.innerText = item.lab + " | " + item.category;
	availability_list.appendChild(info_p);

	let status_p = document.createElement('p');
	status_p.innerText = "Status: " + item.status;
	availability_list.appendChild(status_p);

	let link = document.createElement('a');
	link.href = "equipment-catalogue.html";
	if (item.status === "Available") {
		link.innerText = "Book Now";
	} else {
		link.innerText = "Join Waitlist";
	}
	availability_list.appendChild(link);

	let hr = document.createElement('hr');
	availability_list.appendChild(hr);
}

function showEquipment(list) {
	availability_list.innerHTML = "";
	if (list.length === 0) {
		let msg = document.createElement('p');
		msg.innerText = "No equipment found.";
		availability_list.appendChild(msg);
		return;
	}
	list.forEach(addEquipmentCard);
}

showEquipment(equipment);

function filterEquipment() {
	let labValue = document.getElementById('lab-id').value;
	let categoryValue = document.getElementById('category').value;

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

		if (ok) {
			filtered.push(item);
		}
	}
	showEquipment(filtered);
}

function validateAvailability() {
	clearErrors();
	let searchDate = document.getElementById('search-date').value;
	let searchTime = document.getElementById('search-time').value;
	let valid = true;

	if (searchDate !== "" && isPastDate(searchDate)) {
		showError('search-date', "Date cannot be in the past.");
		valid = false;
	}

	if (searchTime !== "" && (searchTime < LAB_OPEN || searchTime > LAB_CLOSE)) {
		showError('search-time', "Time must be within lab hours (09:00 - 17:00).");
		valid = false;
	}

	let message = document.getElementById('availability-message');
	if (valid) {
		filterEquipment();
		message.innerText = "Showing available equipment.";
	} else {
		message.innerText = "";
	}
	return false;
}

let availabilityForm = document.getElementById('availability-form');
availabilityForm.addEventListener('submit', function(event) {
	event.preventDefault();
	validateAvailability();
});
