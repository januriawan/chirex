const diagnosis = document.getElementById('diagnosis-form');
if (diagnosis) {
    const options = diagnosis.querySelectorAll('select');
    const count = document.getElementById('symptom-count');
    function updateCount() {
        let selected = 0;
        options.forEach((option) => {
            const isSelected = option.value !== '0';
            option.classList.toggle('has-choice', isSelected);
            selected += Number(isSelected);
        });
        count.textContent = selected ? `${selected} gejala dipilih` : 'Belum ada gejala dipilih';
    }
    diagnosis.addEventListener('change', updateCount);
    window.addEventListener('pageshow', updateCount);
    updateCount();
}

document.querySelectorAll('form[data-pending]').forEach((form) => {
    const button = form.querySelector('button[type="submit"]');
    const label = button.textContent;
    form.addEventListener('submit', () => {
        button.disabled = true;
        button.textContent = form.dataset.pending;
    });
    window.addEventListener('pageshow', () => {
        button.disabled = false;
        button.textContent = label;
    });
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
