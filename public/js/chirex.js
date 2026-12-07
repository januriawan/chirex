const diagnosis = document.getElementById('diagnosis-form');
if (diagnosis) {
    const options = diagnosis.querySelectorAll('select');
    const count = document.getElementById('symptom-count');
    if (window.bootstrap?.Dropdown) {
        options.forEach(enhanceConditionPicker);
    }
    function updateCount() {
        let selected = 0;
        options.forEach((option) => {
            const level = option.selectedOptions[0].dataset.conditionLevel ?? '';
            option.dataset.conditionLevel = level;
            selected += Number(option.value !== '0');
        });
        count.textContent = selected ? `${selected} gejala dipilih` : 'Belum ada gejala dipilih';
    }
    diagnosis.addEventListener('change', updateCount);
    window.addEventListener('pageshow', updateCount);
    updateCount();
}

function enhanceConditionPicker(select) {
    const picker = document.createElement('div');
    picker.className = 'dropdown condition-picker';
    picker.innerHTML = `
        <button type="button" class="btn condition-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-haspopup="menu">
            <span></span><i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="dropdown-menu condition-menu" role="menu"></div>
    `;
    const toggle = picker.querySelector('button');
    const value = toggle.querySelector('span');
    const menu = picker.querySelector('.dropdown-menu');
    const label = select.labels[0];
    toggle.id = `${select.id}-toggle`;
    value.id = `${select.id}-value`;
    menu.id = `${select.id}-menu`;
    toggle.setAttribute('aria-labelledby', `${label.id} ${value.id}`);
    toggle.setAttribute('aria-controls', menu.id);
    menu.setAttribute('aria-labelledby', label.id);

    function addOption(container, option, text = option.textContent.trim()) {
        const item = document.createElement('button');
        item.type = 'button';
        item.tabIndex = -1;
        item.className = 'dropdown-item condition-option';
        item.setAttribute('role', 'menuitemradio');
        item.dataset.value = option.value;
        item.dataset.conditionLevel = option.dataset.conditionLevel ?? '';
        const itemText = document.createElement('span');
        itemText.textContent = text;
        const check = document.createElement('i');
        check.className = 'fa-solid fa-check';
        check.setAttribute('aria-hidden', 'true');
        item.append(itemText, check);
        container.append(item);
    }

    addOption(menu, select.options[0], 'Kosongkan pilihan');
    select.querySelectorAll('optgroup').forEach((options) => {
        const group = document.createElement('div');
        group.className = 'condition-group';
        group.setAttribute('role', 'group');
        group.setAttribute('aria-label', options.label);
        if (options.children.length > 1) {
            const heading = document.createElement('span');
            heading.className = 'condition-group-title';
            heading.textContent = options.label;
            heading.setAttribute('aria-hidden', 'true');
            group.append(heading);
        }
        Array.from(options.children).forEach((option) => addOption(group, option));
        menu.append(group);
    });

    function updatePicker() {
        const selected = select.selectedOptions[0];
        value.textContent = selected.textContent.trim();
        toggle.dataset.conditionLevel = selected.dataset.conditionLevel ?? '';
        menu.querySelectorAll('.condition-option').forEach((item) => {
            item.setAttribute('aria-checked', String(item.dataset.value === select.value));
        });
    }

    menu.addEventListener('click', (event) => {
        const item = event.target.closest('.condition-option');
        if (!item) return;
        select.value = item.dataset.value;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        toggle.focus();
    });
    toggle.addEventListener('shown.bs.dropdown', () => {
        menu.querySelector('[aria-checked="true"]')?.focus();
    });
    select.addEventListener('change', updatePicker);
    window.addEventListener('pageshow', updatePicker);

    select.after(picker);
    select.hidden = true;
    label.htmlFor = toggle.id;
    updatePicker();
}

document.querySelectorAll('form[data-pending]').forEach((form) => {
    const button = form.querySelector('button[type="submit"]');
    const label = button.querySelector('[data-submit-label]') ?? button;
    const initialText = label.textContent;
    form.addEventListener('submit', () => {
        button.disabled = true;
        label.textContent = form.dataset.pending;
    });
    window.addEventListener('pageshow', () => {
        button.disabled = false;
        label.textContent = initialText;
    });
});

document.querySelectorAll('[data-password-toggle]').forEach((passwordToggle) => {
    const password = document.getElementById(passwordToggle.getAttribute('aria-controls'));
    const icon = passwordToggle.querySelector('i');
    const label = passwordToggle.dataset.passwordToggle || 'kata sandi';
    function setPasswordVisibility(visible) {
        password.type = visible ? 'text' : 'password';
        passwordToggle.setAttribute('aria-label', `${visible ? 'Sembunyikan' : 'Tampilkan'} ${label}`);
        icon.classList.toggle('fa-eye', !visible);
        icon.classList.toggle('fa-eye-slash', visible);
    }
    passwordToggle.hidden = false;
    passwordToggle.addEventListener('click', () => setPasswordVisibility(password.type === 'password'));
    window.addEventListener('pageshow', () => setPasswordVisibility(false));
});

const contact = document.getElementById('contact-form');
contact?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = contact.querySelector('button[type="submit"]');
    const status = document.getElementById('contact-status');
    button.disabled = true;
    status.className = 'mb-0 mt-3';
    status.textContent = 'Mengirim pesan…';
    status.focus();

    try {
        const response = await fetch(contact.action, { method: 'POST', body: new FormData(contact) });
        if (!response.ok || (await response.text()) !== 'ok') {
            status.classList.add('text-danger');
            status.textContent = 'Pesan belum dapat dikirim. Silakan coba lagi.';
            return;
        }

        contact.reset();
        status.classList.add('text-success');
        status.textContent = 'Pesan sudah dikirim.';
    } catch {
        status.classList.add('text-danger');
        status.textContent = 'Koneksi terputus. Silakan coba lagi.';
    } finally {
        button.disabled = false;
    }
});
