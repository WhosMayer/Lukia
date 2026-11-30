document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => { if (!window.confirm(form.dataset.confirm)) event.preventDefault(); }));

document.querySelectorAll('[data-notice]').forEach(notice => {
    let timer;

    const close = () => {
        notice.classList.add('is-hiding');
        window.setTimeout(() => notice.remove(), 200);
    };

    const startTimer = () => {
        timer = window.setTimeout(close, notice.classList.contains('lukia-notice-error') ? 8000 : 5000);
    };

    notice.querySelector('[data-notice-close]')?.addEventListener('click', close);
    notice.addEventListener('mouseenter', () => window.clearTimeout(timer));
    notice.addEventListener('mouseleave', startTimer);
    startTimer();
});

const sidebar = document.querySelector('[data-sidebar]');
const menuButton = document.querySelector('[data-sidebar-open]');

const setSidebar = open => {
    document.body.classList.toggle('sidebar-open', open);
    menuButton?.setAttribute('aria-expanded', open ? 'true' : 'false');
};

menuButton?.addEventListener('click', () => setSidebar(true));
document.querySelectorAll('[data-sidebar-close]').forEach(button => button.addEventListener('click', () => setSidebar(false)));
sidebar?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setSidebar(false)));
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') setSidebar(false);
});

document.querySelector('[data-print-report]')?.addEventListener('click', () => window.print());

const assistantInput = document.querySelector('#assistant_message');
document.querySelectorAll('[data-assistant-suggestion]').forEach(button => {
    button.addEventListener('click', () => {
        if (!assistantInput || assistantInput.disabled) return;
        assistantInput.value = button.dataset.assistantSuggestion || '';
        assistantInput.focus();
    });
});

const assistantMessages = document.querySelector('.assistant-messages');
if (assistantMessages) assistantMessages.scrollTop = assistantMessages.scrollHeight;

document.querySelector('.month-picker input')?.addEventListener('change', event => {
    event.currentTarget.form?.requestSubmit();
});

const movementPreview = document.querySelector('[data-movement-preview]');

if (movementPreview) {
    const amountInput = document.querySelector('#amount');
    const categoryInput = document.querySelector('#category_id');
    const dateInput = document.querySelector('#date');
    const descriptionInput = document.querySelector('#description');
    const typeInputs = document.querySelectorAll('input[name="type"]');
    const moneyFormat = new Intl.NumberFormat('es-CO', { maximumFractionDigits: 2 });

    const updateMovementPreview = () => {
        const type = document.querySelector('input[name="type"]:checked')?.value || 'expense';
        const isIncome = type === 'income';
        const amount = Number.parseFloat(amountInput?.value || '0');
        const description = descriptionInput?.value.trim() || (isIncome ? 'Nuevo ingreso' : 'Nuevo gasto');
        const dateParts = (dateInput?.value || '').split('-');
        const formattedDate = dateParts.length === 3
            ? `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`
            : 'Sin fecha';

        movementPreview.classList.toggle('is-income', isIncome);
        movementPreview.querySelector('[data-preview-badge]').textContent = isIncome ? 'Ingreso' : 'Gasto';
        const icon = movementPreview.querySelector('[data-preview-icon]');
        icon.textContent = isIncome ? '↗' : '↘';
        icon.className = `preview-main-icon ${isIncome ? 'income' : 'expense'}`;
        movementPreview.querySelector('[data-preview-amount]').textContent = `${isIncome ? '+' : '−'} $ ${moneyFormat.format(Number.isFinite(amount) ? amount : 0)}`;
        movementPreview.querySelector('[data-preview-description]').textContent = description;
        movementPreview.querySelector('[data-preview-category]').textContent = categoryInput?.selectedOptions[0]?.textContent || 'Sin categoría';
        movementPreview.querySelector('[data-preview-date]').textContent = formattedDate;
        const impact = movementPreview.querySelector('[data-preview-impact]');
        impact.className = `balance-impact ${isIncome ? 'income' : 'expense'}`;
        movementPreview.querySelector('[data-preview-impact-text]').textContent = isIncome ? 'Este valor se sumará' : 'Este valor se restará';
    };

    [amountInput, categoryInput, dateInput, descriptionInput, ...typeInputs].forEach(input => {
        input?.addEventListener('input', updateMovementPreview);
        input?.addEventListener('change', updateMovementPreview);
    });
    updateMovementPreview();
}
