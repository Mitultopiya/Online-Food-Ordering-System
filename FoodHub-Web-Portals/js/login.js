
lucide.createIcons();

document.addEventListener('DOMContentLoaded', () => {
    // Floating label logic
    document.querySelectorAll('.input-group input').forEach(input => {
        const label = input.nextElementSibling;
        if (input.value) {
            label.classList.add('!top-0', '!scale-75', '!text-orange-600');
        }
        input.addEventListener('focus', () => label.classList.add('!top-0', '!scale-75', '!text-orange-600'));
        input.addEventListener('blur', () => {
            if (!input.value) {
                label.classList.remove('!top-0', '!scale-75', '!text-orange-600');
            }
        });
    });

    // Password toggle
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i data-lucide="eye"></i>' : '<i data-lucide="eye-off"></i>';
            lucide.createIcons();
        });
    }

    // Hide error message on input
    const usernameInput = document.getElementById('username');
    const errorMessage = document.getElementById('error-message');
    if (usernameInput && passwordInput && errorMessage) {
        const hideError = () => {
            if (errorMessage.style.display !== 'none') {
                errorMessage.style.display = 'none';
            }
        };
        usernameInput.addEventListener('input', hideError);
        passwordInput.addEventListener('input', hideError);
    }
});
