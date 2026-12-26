function fetchEquipmentAvailability() {
	// loading animation start
	let lab = document.getElementById("ajax-lab").value;
	let category = document.getElementById("ajax-category").value;
	let search = document.getElementById("ajax-search").value;
	let URL = "../../api/equipment.php?lab=" + encodeURIComponent(lab) + "&category=" + encodeURIComponent(category) + "&search=" + encodeURIComponent(search);
	let xhr = new XMLHttpRequest(); // XHR
	xhr.open("GET", URL, true); // true = Asynchronous

	xhr.onreadystatechange = function() {
		if (xhr.readyState === 4) { // readyState == 4 means response received
			// loading animation stop
			if (xhr.status === 200) { // status == 200 means OK (data received)
				let table = document.getElementById("availability_table");
				while (table.rows.length > 1) {
					table.deleteRow(1);
				}
				loadEquipmentData(JSON.parse(xhr.responseText));
			} else if (xhr.status === 500) {
				alert("Internal Server Error");
			} else if (xhr.status === 404) {
				alert("API not found");
			} else if (xhr.status === 401) {
				alert("Please login as student to load live availability");
			} else {
				alert("Data could not be loaded. Please try again");
			}
		}
	};

	xhr.send();
}

function loadEquipmentData(equipmentList) {
	let table = document.getElementById("availability_table");

	if (equipmentList.length === 0) {
		let row = document.createElement("tr");
		let message_cell = document.createElement("td");
		message_cell.colSpan = 5;
		message_cell.innerText = "No available equipment found.";
		row.appendChild(message_cell);
		table.appendChild(row);
		return;
	}

	for (let i = 0; i < equipmentList.length; i++) {
		let row = document.createElement("tr");

		let name_cell = document.createElement("td");
		let lab_cell = document.createElement("td");
		let category_cell = document.createElement("td");
		let status_cell = document.createElement("td");
		let action_cell = document.createElement("td");

		name_cell.innerText = equipmentList[i].name;
		lab_cell.innerText = equipmentList[i].lab;
		category_cell.innerText = equipmentList[i].category;
		status_cell.innerText = equipmentList[i].status;

		let link = document.createElement("a");
		link.href = "equipment-catalogue.php?equipment_id=" + equipmentList[i].id + "#booking-request";
		link.innerText = "Book";
		action_cell.appendChild(link);

		row.appendChild(name_cell);
		row.appendChild(lab_cell);
		row.appendChild(category_cell);
		row.appendChild(status_cell);
		row.appendChild(action_cell);

		table.appendChild(row);
	}
}
