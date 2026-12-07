<script>
function confirmIt(message, action) {
    if (!window.confirm(message)) {
        return;
    }

    const form = document.createElement('form');
    form.method = 'post';
    form.action = action;
    form.innerHTML = <?= Illuminate\Support\Js::from($csrfField) ?>;
    document.body.appendChild(form);
    form.submit();
}
</script>
