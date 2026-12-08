const form = document.getElementById('registerForm');
form.addEventListener('submit', function(event) {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;
    const password2 = document.getElementById('password_confirm').value;
    const email = document.getElementById('email').value.trim();
    const role = document.getElementById('role_id').value;
    const code = document.getElementById('reg_code').value.trim();
    let hasError = false;
    document.getElementById('username-error').textContent = '';
    document.getElementById('password-error').textContent = '';
    document.getElementById('password_confirm-error').textContent = '';
    document.getElementById('role_id-error').textContent = '';
    document.getElementById('reg_code-error').textContent = '';
    document.getElementById('email-error').textContent = '';

    if (username.length < 3) {
        document.getElementById('username-error').textContent = 'Το username δεν μπορει να  έχει λιγότερους από 3 χαρακτήρες';
        hasError = true;
    }
    if (!email.includes('@') || !email.includes('.')) {
        document.getElementById('email-error').textContent = 'Γράψε ένα σωστό email.';
        hasError = true;
    }
    if (password.length < 8) {
        document.getElementById('password-error').textContent = 'O κωδικός δεν μπορεί να έχει λιγότερους από 8 χαρακτήρες';
        hasError = true;
    }
    if (password !== password2) {
        document.getElementById('password_confirm-error').textContent = 'Oι κωδικοί δεν ταιριάζουν';
        hasError = true;
    }
    if (role === '') {
        document.getElementById('role_id-error').textContent = 'Η επιλογή ρόλου είναι υποχρεωτική';
        hasError = true;
    }
    if (code === '') {
        document.getElementById('reg_code-error').textContent = 'Ο κωδικός εγγραφής δεν γίνετε να  είναι κενός';
        hasError = true;
    }
    if (hasError) {
        event.preventDefault();
    }
});