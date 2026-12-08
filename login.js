// Έλεγχος της φόρμας σύνδεσης στον browser
const form = document.getElementById('loginForm');

form.addEventListener('submit', function(event) {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    let hasError = false;
    document.getElementById('email-error').textContent = '';
    document.getElementById('password-error').textContent = '';
    if (!email.includes('@') || !email.includes('.')) {
        document.getElementById('email-error').textContent = 'Γράψε σωστό email.';
        hasError = true;
    }

    if (password === '') {
        document.getElementById('password-error').textContent = 'Γράψε τον κωδικό σου.';
        hasError = true;
    }
    if (hasError === true) {
        event.preventDefault();
    }
});