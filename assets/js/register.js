// assets/js/register.js
document.addEventListener('DOMContentLoaded', () => {
    const registerForm = document.getElementById('registerForm');
    const registerMessage = document.getElementById('registerMessage');

    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            // Basic Frontend Validation
            if (password !== confirmPassword) {
                registerMessage.className = 'message-banner error';
                registerMessage.textContent = 'Konfirmasi password tidak cocok';
                return;
            }

            if (password.length < 8) {
                registerMessage.className = 'message-banner error';
                registerMessage.textContent = 'Password minimal 8 karakter';
                return;
            }

            // Show loading state
            const submitBtn = registerForm.querySelector('.submit-btn');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Mendaftarkan...</span> <i class="fas fa-spinner fa-spin"></i>';

            // Clear message
            registerMessage.className = 'message-banner';
            registerMessage.textContent = '';

            const formData = new FormData(registerForm);

            try {
                const response = await fetch('api/register.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'success') {
                    registerMessage.classList.add('success');
                    registerMessage.textContent = result.message;

                    // Redirect to login after delay
                    setTimeout(() => {
                        window.location.href = 'login.html';
                    }, 2000);
                } else {
                    registerMessage.classList.add('error');
                    registerMessage.textContent = result.message || 'Registrasi gagal.';
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            } catch (error) {
                console.error('Error during registration:', error);
                registerMessage.classList.add('error');
                registerMessage.textContent = 'Terjadi kesalahan sistem. Silakan coba lagi.';
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        });
    }
});
