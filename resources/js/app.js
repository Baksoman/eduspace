import './bootstrap';

document.querySelectorAll('[data-fill-email]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.querySelector('#email');
        if (input) {
            input.value = button.dataset.fillEmail;
            input.focus();
        }
    });
});

document.querySelectorAll('[data-open-panel]').forEach((button) => {
    button.addEventListener('click', () => {
        const panel = document.getElementById(button.dataset.openPanel);
        panel?.classList.toggle('hidden');
    });
});

document.querySelectorAll('[data-tab-target]').forEach((button) => {
    button.addEventListener('click', () => {
        const target = button.dataset.tabTarget;

        document.querySelectorAll('[data-tab-target]').forEach((tab) => {
            tab.classList.toggle('bg-stone-950', tab.dataset.tabTarget === target);
            tab.classList.toggle('text-white', tab.dataset.tabTarget === target);
            tab.classList.toggle('border', tab.dataset.tabTarget !== target);
            tab.classList.toggle('border-stone-200', tab.dataset.tabTarget !== target);
        });

        document.querySelectorAll('[data-tab-panel]').forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.tabPanel !== target);
        });
    });
});

document.querySelectorAll('[data-filter-course], [data-filter-week]').forEach((button) => {
    button.addEventListener('click', () => {
        const course = button.dataset.filterCourse;
        const week = button.dataset.filterWeek;

        document.querySelectorAll('[data-vault-file]').forEach((file) => {
            const matchCourse = !course || file.dataset.course === course;
            const matchWeek = !week || file.dataset.week === week;
            file.classList.toggle('hidden', !(matchCourse && matchWeek));
        });
    });
});

const toast = document.querySelector('[data-toast]');
if (toast) {
    let remaining = 10;
    const countdown = toast.querySelector('[data-countdown]');
    const timer = window.setInterval(() => {
        remaining -= 1;
        if (countdown) {
            countdown.textContent = String(Math.max(remaining, 0));
        }

        if (remaining <= 0) {
            window.clearInterval(timer);
            toast.remove();
        }
    }, 1000);

    toast.querySelector('[data-trigger-undo]')?.addEventListener('click', () => {
        document.querySelector('[data-undo-form]')?.requestSubmit();
    });
}

document.querySelector('[data-dismiss-ai]')?.addEventListener('click', (event) => {
    const alert = event.currentTarget.closest('.rounded-lg');
    const input = document.querySelector('[data-dismiss-ai-input]');

    if (input) {
        input.value = '1';
    }

    alert?.remove();
});
