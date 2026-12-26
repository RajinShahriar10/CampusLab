let menu_ul = document.getElementById('menu');

function addMenuItem(link){

	let menu_li = document.createElement('li');
	let menu_a = document.createElement('a');
	menu_a.innerText = link.text;
	menu_a.href = link.href;
	menu_li.appendChild(menu_a);
	menu_ul.appendChild(menu_li);
}

menu_links.forEach(addMenuItem);

function validateLogin() {
	clearErrors();
	let loginId = document.getElementById('login-id').value;
	let password = document.getElementById('password').value;
	let valid = true;

	if (isEmpty(loginId)) {
		showError('login-id', "Please enter your email or student ID.");
		valid = false;
	} else {
		if (loginId.indexOf('@') !== -1) {
			if (!isEmail(loginId)) {
				showError('login-id', "Please enter a valid email address.");
				valid = false;
			}
		} else {
			if (!isStudentId(loginId)) {
				showError('login-id', "Please enter a valid ID (e.g. 24-57561-2).");
				valid = false;
			}
		}
	}

	if (isEmpty(password)) {
		showError('password', "Please enter your password.");
		valid = false;
	} else if (password.length < 8) {
		showError('password', "Password must be at least 8 characters.");
		valid = false;
	}

	let message = document.getElementById('login-message');
	if (valid) {
		message.innerText = "Login successful (demo).";
	} else {
		message.innerText = "";
	}
	return false;
}

let loginForm = document.getElementById('login-form');
loginForm.addEventListener('submit', function(event) {
	event.preventDefault();
	validateLogin();
});
