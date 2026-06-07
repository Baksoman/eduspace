import './bootstrap';
import Alpine from 'alpinejs';
import './loading-bar';
import './page-loader';

window.Alpine = Alpine;

Alpine.start();

// Demo credential filler on login page
document.querySelectorAll('[data-fill-email]').forEach((button) => {
    button.addEventListener('click', () => {
        const emailInput = document.querySelector('#email');
        const passwordInput = document.querySelector('#password');
        if (emailInput) {
            emailInput.value = button.dataset.fillEmail;
        }
        if (passwordInput) {
            passwordInput.value = 'password';
        }
    });
});

// File input display
document.querySelectorAll('input[type="file"]').forEach((input) => {
    input.addEventListener('change', () => {
        const label = input.closest('label');
        if (label && input.files.length > 0) {
            const names = Array.from(input.files).map(f => f.name).join(', ');
            const span = label.querySelector('span:last-child') || label;
            if (span.tagName === 'SPAN') {
                span.textContent = names;
            }
        }
    });
});
