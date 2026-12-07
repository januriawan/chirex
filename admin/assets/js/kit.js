/* Frontend demonstrations only. Passwords and verification entries never persist. */
(() => {
  'use strict';
  const { toast, storage, escape: escapeText, download } = window.Sami;
  const $ = (selector, scope = document) => scope.querySelector(selector);
  const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];
  const passwordLabel = input => document.querySelector(`label[for="${input.id}"]`)?.textContent.replace('*', '').trim().toLowerCase() || 'password';
  function resetPasswordVisibility(form) {
    $$('[data-password]', form).forEach(button => {
      const input = document.getElementById(button.dataset.password);
      input.type = 'password';
      button.setAttribute('aria-pressed', 'false');
      button.setAttribute('aria-label', `Show ${passwordLabel(input)}`);
      button.innerHTML = '<i class="fa-solid fa-eye" aria-hidden="true"></i>';
    });
  }

  $$('[data-password]').forEach(button => {
    button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.password);
      const showing = input.type === 'password';
      input.type = showing ? 'text' : 'password';
      button.setAttribute('aria-pressed', String(showing));
      const label = passwordLabel(input);
      button.setAttribute('aria-label', `${showing ? 'Hide' : 'Show'} ${label}`);
      button.innerHTML = `<i class="fa-solid fa-${showing ? 'eye-slash' : 'eye'}" aria-hidden="true"></i>`;
    });
  });

  $('[data-kit-bookmark]')?.addEventListener('click', event => {
    const button = event.currentTarget;
    const active = button.getAttribute('aria-pressed') !== 'true';
    button.setAttribute('aria-pressed', String(active));
    button.style.color = active ? 'var(--td-blue)' : '';
    button.style.background = active ? 'var(--td-mist)' : '';
    toast(active ? 'Bookmark selected in this component preview.' : 'Bookmark removed from this component preview.');
  });

  $$('[data-dismiss-alert]').forEach(button => button.addEventListener('click', () => {
    const panel = button.closest('.kit-panel');
    button.closest('.kit-alert').remove();
    $('[data-toast]', panel)?.focus();
  }));

  const tabs = $$('[data-kit-tab]');
  const activateTab = button => {
    tabs.forEach(tab => {
      const selected = tab === button;
      tab.setAttribute('aria-selected', String(selected));
      tab.tabIndex = selected ? 0 : -1;
      document.getElementById(tab.getAttribute('aria-controls')).hidden = !selected;
    });
  };
  tabs.forEach((button, index) => {
    button.addEventListener('click', () => activateTab(button));
    button.addEventListener('keydown', event => {
      let next = index;
      if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
      else if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
      else if (event.key === 'Home') next = 0;
      else if (event.key === 'End') next = tabs.length - 1;
      else return;
      event.preventDefault();
      activateTab(tabs[next]);
      tabs[next].focus();
    });
  });

  $('#kit-owner-form')?.addEventListener('submit', event => {
    event.preventDefault();
    const owner = $('#kit-owner').value;
    $('#kit-assigned-owner').textContent = owner;
    $('#kit-assign-dialog').close();
    toast(`Preview owner changed to ${owner}.`);
  });

  let copyOpener;
  async function copyPreview(text, message) {
    copyOpener = document.activeElement;
    try {
      if (!navigator.clipboard?.writeText) throw new Error('Clipboard unavailable');
      await navigator.clipboard.writeText(text);
      toast(message);
    } catch {
      let dialog = $('#kit-copy-dialog');
      if (!dialog) {
        dialog = document.createElement('dialog');
        dialog.id = 'kit-copy-dialog';
        dialog.className = 'admin-dialog';
        dialog.setAttribute('aria-labelledby', 'kit-copy-title');
        dialog.innerHTML = '<button class="btn icon-button dialog-close" type="button" data-dialog-close aria-label="Close copy preview"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button><h2 id="kit-copy-title">Copy this value</h2><p class="muted">Clipboard access is unavailable. Select and copy the value below.</p><textarea class="form-control" id="kit-copy-code" readonly rows="3" aria-label="Value to copy"></textarea>';
        document.body.append(dialog);
        dialog.addEventListener('close', () => {
          document.body.classList.toggle('dialog-open', !!$('dialog[open]'));
          if (copyOpener?.isConnected) copyOpener.focus();
        });
        dialog.addEventListener('click', event => {
          if (event.target !== dialog) return;
          const rect = dialog.getBoundingClientRect();
          if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
        });
      }
      $('#kit-copy-code').value = text;
      window.Sami.openDialog(dialog);
      $('#kit-copy-code').focus();
      $('#kit-copy-code').select();
    }
  }
  $$('[data-copy-color]').forEach(button => button.addEventListener('click', () => copyPreview(button.dataset.copyColor, `${button.dataset.copyColor} copied.`)));

  $('#elements-capacity')?.addEventListener('input', event => {
    $('#elements-capacity-value').value = event.currentTarget.value;
  });
  $('#elements-focus')?.addEventListener('change', event => {
    $('#elements-focus-state').textContent = `Focus mode is ${event.currentTarget.checked ? 'on' : 'off'} in this component preview.`;
  });
  $('#elements-file')?.addEventListener('change', event => {
    const file = event.currentTarget.files[0];
    const info = $('#elements-file-info');
    if (!file) { info.textContent = 'No file selected.'; return; }
    const permitted = file.type.startsWith('image/') || file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
    if (!permitted || file.size > 5 * 1024 * 1024) {
      info.textContent = !permitted ? 'Choose a PDF or image file.' : 'This file is larger than 5 MB. Choose a smaller file.';
      event.currentTarget.value = '';
      return;
    }
    info.textContent = `${file.name} · ${Math.max(1, Math.round(file.size / 1024))} KB selected. Nothing has been uploaded.`;
  });

  $('#kit-elements-form')?.addEventListener('sami:valid', event => {
    const form = event.currentTarget;
    $('.form-feedback', form).textContent = `Preview ready: ${$('#elements-name').value.trim()}, ${$('#elements-email').value.trim()} — ${$('#elements-department').value}. Nothing has been sent or saved.`;
  });
  $('#kit-validation-form')?.addEventListener('sami:valid', event => {
    const form = event.currentTarget;
    const name = `${$('#validate-first').value.trim()} ${$('#validate-last').value.trim()}`;
    const role = $('#validate-role').value;
    $('.form-feedback', form).textContent = `Everything looks good. ${name} is ready for the ${role.toLowerCase()} role in this preview. No invitation was sent and no password was stored.`;
    toast('All fields passed validation.');
  });
  $$('form').forEach(form => form.addEventListener('reset', () => {
    $$('.field-error', form).forEach(error => { error.textContent = ''; });
    $$('[aria-invalid]', form).forEach(input => input.removeAttribute('aria-invalid'));
    $$('.form-feedback', form).forEach(node => { node.textContent = ''; });
    $$('input', form).forEach(input => input.setCustomValidity(''));
    resetPasswordVisibility(form);
  }));
  $$('form').forEach(form => form.addEventListener('input', () => {
    const result = $('.form-feedback', form);
    if (result) result.textContent = '';
  }));

  const table = $('#kit-table-body');
  if (table) {
    const rows = $$('[data-kit-row]', table);
    const search = $('#kit-table-search');
    const status = $('#kit-table-status');
    let page = 1;
    let sortColumn = -1;
    let ascending = true;
    let filtered = rows;
    const size = 6;
    function render() {
      const term = search.value.trim().toLowerCase();
      filtered = rows.filter(row => (!term || row.dataset.search.includes(term)) && (!status.value || row.dataset.status === status.value));
      if (sortColumn >= 0) filtered.sort((a,b) => {
        const left = a.cells[sortColumn].textContent.trim().replace(/^#/, '');
        const right = b.cells[sortColumn].textContent.trim().replace(/^#/, '');
        let comparison;
        if (sortColumn === 0) comparison = Number(left) - Number(right);
        else if (sortColumn === 7) comparison = new Date(left).getTime() - new Date(right).getTime();
        else comparison = left.localeCompare(right, 'en', {numeric:true});
        return ascending ? comparison : -comparison;
      });
      const pages = Math.max(1, Math.ceil(filtered.length / size));
      page = Math.min(page, pages);
      rows.forEach(row => { row.hidden = true; });
      filtered.forEach((row,index) => {
        table.append(row);
        row.hidden = !(index >= (page-1)*size && index < page*size);
      });
      $('#kit-table-empty').hidden = filtered.length > 0;
      $('#kit-table-count').textContent = filtered.length ? `Showing ${(page-1)*size+1}–${Math.min(page*size,filtered.length)} of ${filtered.length} requests` : '0 matching requests';
      $('#kit-table-page').textContent = `${page} / ${pages}`;
      $('#kit-table-prev').disabled = page === 1;
      $('#kit-table-next').disabled = page >= pages;
    }
    search.addEventListener('input', () => { page=1; render(); });
    status.addEventListener('change', () => { page=1; render(); });
    $('#kit-table-clear').addEventListener('click', () => { search.value=''; status.value=''; page=1; render(); search.focus(); });
    $('#kit-table-prev').addEventListener('click', () => { if (page>1) { page--; render(); } });
    $('#kit-table-next').addEventListener('click', () => { if (page<Math.ceil(filtered.length/size)) { page++; render(); } });
    $$('[data-kit-sort]').forEach(button => button.addEventListener('click', () => {
      const column = Number(button.dataset.kitSort);
      ascending = column === sortColumn ? !ascending : true;
      sortColumn = column;
      $$('.kit-data-table th').forEach(th => th.setAttribute('aria-sort', 'none'));
      button.closest('th').setAttribute('aria-sort', ascending ? 'ascending' : 'descending');
      page=1;
      render();
    }));
    $('#kit-table-export').addEventListener('click', () => {
      const quote = value => `"${String(value).replace(/"/g,'""')}"`;
      const header = ['Ticket','Subject','Customer','Category','Status','Priority','Owner','Created'];
      const csv = [header.map(quote).join(','), ...filtered.map(row => [...row.cells].map(cell => quote(cell.textContent.trim())).join(','))].join('\r\n');
      download('tdesk-sample-requests.csv',csv,'text/csv;charset=utf-8');
      toast(`${filtered.length} matching sample requests exported.`);
    });
    render();
  }

  const iconSearch = $('#kit-icon-search');
  if (iconSearch) {
    const icons = $$('[data-icon-name]');
    iconSearch.addEventListener('input', () => {
      const term = iconSearch.value.trim().toLowerCase();
      let matches=0;
      icons.forEach(button => { button.hidden = !button.dataset.iconSearch.includes(term); if (!button.hidden) matches++; });
      $('#kit-icon-count').textContent = `${matches} ${matches===1?'icon':'icons'}`;
      $('#kit-icon-count').setAttribute('role','status');
      $('#kit-icon-empty').hidden = matches > 0;
    });
    icons.forEach(button => button.addEventListener('click', () => copyPreview(`<i class="fa-solid fa-${button.dataset.iconName}" aria-hidden="true"></i>`,`${button.dataset.iconName} HTML copied.`)));
  }

  const remember = $('#login-remember');
  if (remember) remember.checked = storage.get('auth-preview-preference', false) === true;
  $('#auth-resend-code')?.addEventListener('click', () => {
    $('#auth-resend-message').textContent = 'Your local demo code is 123456. No email has been sent.';
    $('#verify-code').focus();
  });

  $$('[data-auth]').forEach(form => form.addEventListener('sami:valid', () => {
    const mode = form.dataset.auth;
    const result = $('.form-feedback', form);
    if (mode === 'login' || mode === 'unlock') {
      if (remember) storage.set('auth-preview-preference', remember.checked);
      $$('input[autocomplete="current-password"], input[autocomplete="new-password"]', form).forEach(input => { input.value=''; });
      // No session or authorization state is created; this is ordinary navigation.
      window.location.href = 'index.html';
      return;
    }
    if (mode === 'signup') {
      const workspace = escapeText($('#signup-workspace').value.trim());
      result.innerHTML = `The setup form for <strong>${workspace}</strong> passed validation. No account was created. <a href="verify-email.html">Continue to the verification preview</a>.`;
    } else if (mode === 'forgot') {
      result.innerHTML = 'Recovery details passed validation. No email was sent. <a href="reset-password.html">Open the password reset preview</a> to continue.';
    } else if (mode === 'reset') {
      result.innerHTML = 'Your new password passed validation. No password was changed or stored. <a href="login.html">Return to the sign-in preview</a>.';
    } else if (mode === 'verify') {
      result.innerHTML = 'The demo code is correct. No real email address was verified. <a href="index.html">Open the demo workspace</a>.';
    }
    $$('input[autocomplete="current-password"], input[autocomplete="new-password"]', form).forEach(input => { input.value=''; });
    resetPasswordVisibility(form);
    result.scrollIntoView({behavior:'auto',block:'nearest'});
  }));
  // Keep auth submissions inert unless both shared validation and these handlers loaded.
  $$('[data-kit-submit]').forEach(button => { button.disabled = false; });
})();
