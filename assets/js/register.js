let menu_ul = document.getElementById('menu');
let department_select = document.getElementById('department');
let role_select = document.getElementById('role');

function addMenuItem(link){
	let menu_li = document.createElement('li');

	let menu_a = document.createElement('a');
	menu_a.innerText = link.text;
	menu_a.href = link.href;

	menu_li.appendChild(menu_a);
	menu_ul.appendChild(menu_li);
}

function addDepartmentOption(department){
	let option = document.createElement('option');
	option.value = department.value;
	option.innerText = department.name;
	department_select.appendChild(option);
}

function addRoleOption(role){
	let option = document.createElement('option');
	option.value = role.value;
	option.innerText = role.name;
	role_select.appendChild(option);
}
menu_links.forEach(addMenuItem);
departments.forEach(addDepartmentOption);
roles.forEach(addRoleOption);

function validateRegister() {
	clearErrors();
	let fullName = document.getElementById('full-name').value;
	let studentId = document.getElementById('student-id').value;
	let email = document.getElementById('email').value;
	let phone = document.getElementById('phone').value;
	let department = document.getElementById('department').value;
	let role = document.getElementById('role').value;
	let password = document.getElementById('password').value;
	let confirmPassword = document.getElementById('confirm-password').value;
	let profilePicture = document.getElementById('profile-picture');
	let agreeTerms = document.getElementById('agree-terms').checked;
	let valid = true;

	if (isEmpty(fullName)) {
		showError('full-name', "Please enter your full name.");
		valid = false;
	} else if (fullName.trim().length < 3) {
		showError('full-name', "Name must be at least 3 characters.");
		valid = false;
	}

	if (isEmpty(studentId)) {
		showError('student-id', "Please enter your ID.");
		valid = false;
	} else if (!isStudentId(studentId)) {
		showError('student-id', "ID format should be like 24-57561-2.");
		valid = false;
	}

	if (isEmpty(email)) {
		showError('email', "Please enter your email.");
		valid = false;
	} else if (!isEmail(email)) {
		showError('email', "Please enter a valid email address.");
		valid = false;
	}

	if (!isEmpty(phone) && !isPhone(phone)) {
		showError('phone', "Phone must be 11 digits starting with 01.");
		valid = false;
	}

	if (isEmpty(department)) {
		showError('department', "Please select a department.");
		valid = false;
	}

	if (isEmpty(role)) {
		showError('role', "Please select a role.");
		valid = false;
	}

	if (isEmpty(password)) {
		showError('password', "Please enter a password.");
		valid = false;
	} else if (!isStrongPassword(password)) {
		showError('password', "Password must be at least 8 characters with a letter and a number.");
		valid = false;
	}

	if (isEmpty(confirmPassword)) {
		showError('confirm-password', "Please confirm your password.");
		valid = false;
	} else if (password !== confirmPassword) {
		showError('confirm-password', "Passwords do not match.");
		valid = false;
	}

	if (profilePicture.files && profilePicture.files.length > 0) {
		if (!isImageFile(profilePicture)) {
			showError('profile-picture', "Please select a valid image file.");
			valid = false;
		} else if (isTooBig(profilePicture, MAX_FILE_MB)) {
			showError('profile-picture', "Image must be 2MB or smaller.");
			valid = false;
		}
	}

	if (!agreeTerms) {
		showError('agree-terms', "You must agree to the terms.");
		valid = false;
	}

	let message = document.getElementById('register-message');
	if (valid) {
		message.innerText = "Account created successfully (demo).";
	} else {
		message.innerText = "";
	}
	return false;
}

let registerForm = document.getElementById('register-form');
registerForm.addEventListener('submit', function(event) {
	event.preventDefault();
	validateRegister();
});
