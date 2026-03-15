
// --- START: Toast Notification Function ---
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(() => {
        toast.remove();
    }, 5000);
}
// --- END: Toast Notification Function ---

document.addEventListener('DOMContentLoaded', () => {
    const step1Container = document.getElementById('step1-container');
    const step2Container = document.getElementById('step2-container');
    const sendOtpForm = document.getElementById('send-otp-form');
    const resetPasswordForm = document.getElementById('reset-password-form');
    const userEmailInput = document.getElementById('user-email');
    const step1Error = document.getElementById('step1-error');
    const step2Error = document.getElementById('step2-error');

    sendOtpForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        step1Error.classList.add('hidden');
        const formData = new FormData(sendOtpForm);
        const data = {
            username: formData.get('username')
        };
        let response;

        try {
            response = await fetch('php_actions/forgot_password.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok && result.status === 'success') {
                showToast('OTP sent successfully!', 'success');
                userEmailInput.value = result.email;
                step1Container.classList.add('opacity-0');
                setTimeout(() => {
                    step1Container.classList.add('hidden');
                    step2Container.classList.remove('hidden');
                    setTimeout(() => step2Container.classList.remove('opacity-0'), 50);
                }, 500);
            } else {
                step1Error.textContent = result.message || 'An error occurred.';
                step1Error.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Fetch Error:', error);
            if (response) {
                const errorText = await response.text();
                step1Error.innerHTML = `<strong>Server Error:</strong><br>${errorText}`;
            } else {
                step1Error.textContent = 'Could not connect to the server. Please try again later.';
            }
            step1Error.classList.remove('hidden');
        }
    });

    resetPasswordForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        step2Error.classList.add('hidden');
        const formData = new FormData(resetPasswordForm);
        const newPassword = formData.get('new_password');
        const confirmPassword = formData.get('confirm_password');

        if (newPassword !== confirmPassword) {
            step2Error.textContent = 'Passwords do not match.';
            step2Error.classList.remove('hidden');
            return;
        }

        const data = {
            email: userEmailInput.value,
            otp_code: formData.get('otp_code'),
            new_password: newPassword
        };

        try {
            const response = await fetch('php_actions/reset_password.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok && result.status === 'success') {
                showToast('Password reset successfully!', 'success');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1500);
            } else {
                step2Error.textContent = result.message || 'An error occurred.';
                step2Error.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Fetch Error:', error);
            step2Error.textContent = 'Could not connect to the server. Please try again later.';
            step2Error.classList.remove('hidden');
        }
    });
});
