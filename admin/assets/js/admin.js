/* Shared, dependency-free behavior. Domain scripts run after this file. */
(() => {
  'use strict';
  document.documentElement.classList.remove('no-js');
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const escape = (value = '') => String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  function toast(message) {
    let region = $('#toast-region');
    if (!region) { region = document.createElement('div'); region.className = 'toast-region'; region.id = 'toast-region'; region.setAttribute('role','status'); region.setAttribute('aria-live','polite'); document.body.append(region); }
    const item = document.createElement('div'); item.className = 'admin-toast';
    const mark = document.createElement('i'); mark.className = 'fa-solid fa-circle-check'; mark.setAttribute('aria-hidden','true');
    const text = document.createElement('span'); text.textContent = message;
    const close = document.createElement('button'); close.className = 'btn'; close.type = 'button'; close.setAttribute('aria-label','Dismiss notification'); close.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>'; close.addEventListener('click', () => item.remove());
    item.append(mark,text,close); region.append(item); setTimeout(() => item.remove(), 6500);
  }
  const storage = {
    get(key, fallback) { try { const raw = localStorage.getItem('sami.admin.v1.' + key); return raw === null ? fallback : JSON.parse(raw); } catch { return fallback; } },
    set(key, value) { try { localStorage.setItem('sami.admin.v1.' + key, JSON.stringify(value)); return true; } catch { toast('Your browser could not save this change. Check storage permissions and try again.'); return false; } },
    remove(key) { try { localStorage.removeItem('sami.admin.v1.' + key); return true; } catch { toast('Your browser could not reset this data.'); return false; } }
  };
  function download(filename, contents, mime = 'text/plain;charset=utf-8') {
    const blob = new Blob([contents], {type:mime}), url = URL.createObjectURL(blob), link = document.createElement('a');
    link.href = url; link.download = filename; document.body.append(link); link.click(); link.remove(); setTimeout(() => URL.revokeObjectURL(url), 1000);
  }
  function validationMessage(input) {
    const confirm = input.dataset.confirm && document.getElementById(input.dataset.confirm);
    input.setCustomValidity('');
    if (input.required && /^(text|search|tel|textarea)$/.test(input.type) && !input.value.trim()) return 'This field is required.';
    if (confirm && input.value && input.value !== confirm.value) input.setCustomValidity('Passwords must match.');
    if (input.validity.valid) return '';
    if (input.validity.customError) return input.validationMessage;
    if (input.validity.valueMissing) return input.type === 'checkbox' ? 'Please check this box to continue.' : input.tagName === 'SELECT' ? 'Choose an option.' : 'This field is required.';
    if (input.validity.typeMismatch) return input.type === 'email' ? 'Enter a valid email address, such as alex@example.com.' : 'Enter a valid URL, including https://.';
    if (input.validity.tooShort) return `Use at least ${input.minLength} characters.`;
    if (input.validity.patternMismatch) return input.dataset.patternMessage || input.title || 'Use the requested format.';
    if (input.validity.rangeUnderflow) return `Enter a value of at least ${input.min}.`;
    if (input.validity.rangeOverflow) return `Enter a value no greater than ${input.max}.`;
    if (input.validity.badInput) return 'Enter a valid number.';
    return input.validationMessage || 'Check this value.';
  }
  function validateField(input) {
    if (input.disabled || !input.willValidate) return true;
    const message = validationMessage(input), field = input.closest('.field') || input.parentElement;
    let feedback = field.querySelector('.field-error');
    if (!feedback) { feedback = document.createElement('span'); feedback.className = 'field-error'; field.append(feedback); }
    if (!input.id) input.id = 'field-' + Math.random().toString(36).slice(2,9);
    if (!feedback.id) feedback.id = input.id + '-error';
    const descriptions = (input.getAttribute('aria-describedby') || '').split(' ').filter(Boolean).filter(id => id !== feedback.id);
    feedback.textContent = message;
    if (message) { input.setAttribute('aria-invalid','true'); descriptions.push(feedback.id); } else { input.removeAttribute('aria-invalid'); }
    if (descriptions.length) input.setAttribute('aria-describedby',descriptions.join(' ')); else input.removeAttribute('aria-describedby');
    return !message;
  }
  function validate(form) {
    let first;
    $$('input,select,textarea',form).forEach(input => { if (!validateField(input) && !first) first = input; });
    if (first) {
      first.focus({preventScroll:true});
      first.scrollIntoView({block:'center',inline:'nearest'});
    }
    return !first;
  }
  function clearValidation(form) {
    $$('[aria-invalid]',form).forEach(input=>{
      input.removeAttribute('aria-invalid'); input.setCustomValidity?.('');
      const error=(input.closest('.field')||input.parentElement).querySelector('.field-error');
      const descriptions=(input.getAttribute('aria-describedby')||'').split(' ').filter(id=>id&&id!==error?.id);
      if (descriptions.length) input.setAttribute('aria-describedby',descriptions.join(' ')); else input.removeAttribute('aria-describedby');
    });
    $$('.field-error,.form-feedback',form).forEach(el=>el.textContent='');
  }
  window.Sami = { $, $$, escape, toast, storage, download, validate, validateField, clearValidation };
  const preferences = storage.get('workspace.settings.preferences',{});
  document.body.classList.toggle('ws-compact',!!preferences.compact);
  document.body.classList.toggle('ws-reduce-motion',!!preferences.reduceMotion);
  function refreshIdentity() {
    const workspace=storage.get('workspace.settings.workspace',{})||{};
    const profile=storage.get('workspace.settings.profile',{})||{};
    const workspaceName=$('.workspace-switch strong'), name=$('.sidebar-user strong');
    const first=profile['setting-first-name']||'Alex', last=profile['setting-last-name']||'Morgan';
    const fullName=`${first} ${last}`;
    const initials=`${first.charAt(0)}${last.charAt(0)}`.toUpperCase();
    if (workspaceName) workspaceName.textContent=workspace['setting-workspace-name']||'TDesk Support';
    if (name) name.textContent=fullName;
    $$('.sidebar-user>.avatar,.topbar-actions>.avatar').forEach(avatar=>avatar.textContent=initials);
    $('.topbar-actions>.avatar')?.setAttribute('aria-label',`${fullName} account settings`);
    if(document.body.dataset.page==='index') $('.page-heading h1').textContent=`Welcome back, ${first}`;
  }
  window.Sami.refreshIdentity=refreshIdentity;
  refreshIdentity();
  // All template forms are local demonstrations, never GET/POST submissions.
  $$('form').forEach(form=>form.addEventListener('submit',event=>event.preventDefault()));
  $$('form[data-validate]').forEach(form => {
    form.noValidate = true;
    form.addEventListener('submit', event => {
      event.preventDefault();
      if (!validate(form)) { const feedback = $('.form-feedback',form); if (feedback) feedback.textContent = ''; return; }
      form.dispatchEvent(new CustomEvent('sami:valid',{bubbles:true}));
      if (form.dataset.successMessage) { const feedback = $('.form-feedback',form); if (feedback) feedback.textContent = form.dataset.successMessage; else toast(form.dataset.successMessage); }
    });
    form.addEventListener('input', event => {
      if (event.target.hasAttribute('aria-invalid')) validateField(event.target);
      $$('[data-confirm]',form).forEach(input=>{if(input.dataset.confirm===event.target.id && input.value) validateField(input);});
    });
    form.addEventListener('change', event => { if (event.target.matches('input,select,textarea') && event.target.hasAttribute('aria-invalid')) validateField(event.target); });
    form.addEventListener('reset',()=>clearValidation(form));
    $$('[data-js-submit]',form).forEach(button=>button.disabled=false);
  });
  $$('[data-js-submit]').forEach(button=>button.disabled=false);
  const sidebar = $('.sidebar'), menu = $('#menu-toggle'), overlay = $('#sidebar-overlay'), frame = $('.app-frame');
  const menuClose = $('#sidebar-close'), navScroll = $('.sidebar-scroll');
  const mobileMenu = window.matchMedia('(max-width: 960px)');
  const navKey = 'sami.admin.navigation';
  let savedGroups=new Map();
  function saveNavigation() {
    if (!navScroll) return;
    try { sessionStorage.setItem(navKey,JSON.stringify({top:navScroll.scrollTop,groups:[...savedGroups]})); } catch { /* Navigation works without storage. */ }
  }
  function showCurrentLink() {
    const active = $('.sidebar-scroll [aria-current]');
    if (!active || sidebar.inert) return;
    const container=navScroll.getBoundingClientRect(), link=active.getBoundingClientRect();
    if (link.top<container.top+6) navScroll.scrollTop-=container.top+6-link.top;
    if (link.bottom>container.bottom-6) navScroll.scrollTop+=link.bottom-container.bottom+6;
  }
  if (navScroll) {
    let previous;
    try { previous=JSON.parse(sessionStorage.getItem(navKey)); } catch { /* Ignore unavailable or invalid preferences. */ }
    savedGroups=new Map(Array.isArray(previous?.groups)?previous.groups:[]);
    $$('[data-nav-group]',navScroll).forEach(group=>{
      if ($('[aria-current]',group)) group.open=true;
      else if (savedGroups.has(group.dataset.navGroup)) group.open=savedGroups.get(group.dataset.navGroup);
    });
    navScroll.scrollTop=previous?.top||0;
    sidebar.inert=mobileMenu.matches;
    showCurrentLink();
    window.addEventListener('pagehide',saveNavigation);
    $$('[data-nav-group]',navScroll).forEach(group=>{
      $('summary',group).addEventListener('click',()=>{
        savedGroups.set(group.dataset.navGroup,!group.open);
        if (group.open) return;
        requestAnimationFrame(()=>{
          if(!group.open||sidebar.inert)return;
          const firstLink=$('.nav-link',group), cutoff=navScroll.getBoundingClientRect().bottom-6;
          if(firstLink && firstLink.getBoundingClientRect().bottom>cutoff)navScroll.scrollTop+=firstLink.getBoundingClientRect().bottom-cutoff;
        });
      });
    });
  }
  const lockScroll = () => document.body.classList.toggle('dialog-open', !!$('dialog[open]') || !!$('.sidebar.is-open'));
  const dialogOpeners = new WeakMap();
  function openDialog(dialog, opener = document.activeElement) {
    if (!dialog || dialog.open) return;
    if (sidebar?.classList.contains('is-open')) { closeMenu(); opener=menu; }
    dialogOpeners.set(dialog,opener); dialog.showModal(); lockScroll();
  }
  window.Sami.openDialog = openDialog;
  $$('dialog').forEach(dialog => {
    dialog.addEventListener('close', () => { lockScroll(); const opener = dialogOpeners.get(dialog); if (opener && opener.isConnected) opener.focus({preventScroll:true}); });
    dialog.addEventListener('click', event => { if (event.target !== dialog) return; const rect = dialog.getBoundingClientRect(); if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close(); });
  });
  document.addEventListener('click', event => {
    const opener = event.target.closest('[data-dialog-open]');
    if (opener) openDialog(document.getElementById(opener.dataset.dialogOpen), opener);
    const closer = event.target.closest('[data-dialog-close]');
    if (closer) closer.closest('dialog')?.close();
    const action = event.target.closest('[data-toast]');
    if (action) toast(action.dataset.toast);
  });
  function closeMenu() {
    if (!sidebar) return;
    const wasOpen=sidebar.classList.contains('is-open');
    sidebar.classList.remove('is-open'); sidebar.inert=mobileMenu.matches;
    sidebar.removeAttribute('role'); sidebar.removeAttribute('aria-modal');
    overlay?.classList.remove('is-open'); menu?.setAttribute('aria-expanded','false');
    if (frame) frame.inert=false;
    lockScroll();
    if (wasOpen && mobileMenu.matches) menu?.focus({preventScroll:true});
  }
  menu?.addEventListener('click', () => {
    const open = !sidebar.classList.contains('is-open');
    if (!open) return closeMenu();
    sidebar.inert=false; sidebar.classList.add('is-open','has-toggled'); overlay?.classList.add('is-open');
    sidebar.setAttribute('role','dialog'); sidebar.setAttribute('aria-modal','true');
    menu.setAttribute('aria-expanded','true'); if (frame) frame.inert=true;
    lockScroll(); showCurrentLink(); menuClose?.focus({preventScroll:true});
  });
  overlay?.addEventListener('click',closeMenu);
  menuClose?.addEventListener('click',closeMenu);
  mobileMenu.addEventListener('change',()=>{closeMenu();showCurrentLink();});
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && sidebar?.classList.contains('is-open')) { event.preventDefault(); closeMenu(); }
    if (event.key === 'Tab' && sidebar?.classList.contains('is-open')) {
      const focusable = $$('a,button,summary',sidebar).filter(el => el.getClientRects().length), first = focusable[0], last = focusable.at(-1);
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); } else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    }
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k' && $('#command-dialog') && (!$('dialog[open]') || $('#command-dialog').open)) { event.preventDefault(); openDialog($('#command-dialog')); $('#command-search')?.focus(); }
  });
  const search = $('#command-search'), results = $('#command-results'), count = $('#command-count');
  const shortcut=$('.global-search kbd');
  if (shortcut && /Mac|iPhone|iPad/.test(navigator.platform)) shortcut.textContent='⌘ K';
  search?.addEventListener('input', () => {
    const query = search.value.trim().toLowerCase(); let visible = 0;
    $$('.search-result',results).forEach(result => { result.hidden = !result.textContent.toLowerCase().includes(query); if (!result.hidden) visible++; });
    results.scrollTop=0;
    if (count) count.textContent = visible ? `${visible} ${visible===1?'page':'pages'} found.` : 'No pages found. Try “tickets”, “forms”, or “settings”.';
  });
  search?.addEventListener('keydown',event=>{
    const first=$('.search-result:not([hidden])',results);
    if (event.key==='ArrowDown' && first) {event.preventDefault();first.focus();}
    if (event.key==='Enter' && search.value.trim() && first) {event.preventDefault();first.click();}
  });
  function showReadState() {
    $('.notification-button')?.classList.add('is-read');
    const state=$('#notification-state'), mark=$('#mark-notifications-read');
    if (state) state.textContent='You’re all caught up. Here are the previous updates.';
    if (mark) {mark.setAttribute('aria-disabled','true');mark.lastChild.textContent='All read';}
  }
  $('#mark-notifications-read')?.addEventListener('click', event=>{
    if (event.currentTarget.getAttribute('aria-disabled')!=='true' && storage.set('notifications.read',true)) showReadState();
  });
  if (storage.get('notifications.read',false)) showReadState();

  // Keep wide tables usable without forcing the whole page sideways.
  $$('.table-wrap').forEach((region,index)=>{
    const table=$('table',region);
    if (!table) return;
    const hint=document.createElement('p');
    hint.className='table-scroll-hint'; hint.id=`table-scroll-hint-${index}`;
    hint.textContent='Scroll sideways to see all columns.';
    region.before(hint);
    const descriptions=(region.getAttribute('aria-describedby')||'').split(' ').filter(Boolean);
    const update=()=>{
      const clipped=region.clientWidth>0 && region.scrollWidth>region.clientWidth+2;
      hint.hidden=!clipped;
      const ids=clipped?[...descriptions,hint.id]:descriptions;
      if (ids.length) region.setAttribute('aria-describedby',ids.join(' ')); else region.removeAttribute('aria-describedby');
    };
    const observer=new ResizeObserver(update);
    observer.observe(region); observer.observe(table); update();
  });
})();
