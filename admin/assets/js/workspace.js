/* Browser-local workspace examples. Never sends messages or enforces access. */
(() => {
  'use strict';
  const S = window.Sami;
  if (!S) return;
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const esc = S.escape;
  const read = (key, fallback) => {
    const value = S.storage.get(`workspace.${key}`, fallback);
    return Array.isArray(fallback) ? (Array.isArray(value) ? value : fallback) : (value && typeof value === 'object' && !Array.isArray(value) ? value : fallback);
  };
  const write = (key, value) => S.storage.set(`workspace.${key}`, value);
  const initials = name => name.trim().split(/\s+/).map(p => p[0]).slice(0, 2).join('').toUpperCase();
  let ticketSeed = [];
  try { ticketSeed = JSON.parse($('#workspace-tickets-seed')?.textContent || '[]'); } catch { /* Keep other workspace tools usable. */ }
  const allTickets = S.storage.get('tickets', ticketSeed);
  const tickets = Array.isArray(allTickets) ? allTickets.filter(t => t && typeof t.email === 'string') : ticketSeed;
  const customerPlans = ['Enterprise','Business','Enterprise','Business','Enterprise','Starter','Enterprise','Starter','Business','Business','Starter','Starter'];
  const feedback = (form, message) => {
    const target = $('.form-feedback', form);
    if (target) target.textContent = message;
  };
  const csv = rows => rows.map(row => row.map(v => {
    let value = String(v ?? '');
    if (/^[=+@\-\t\r]/.test(value)) value = `'${value}`;
    return `"${value.replaceAll('"', '""')}"`;
  }).join(',')).join('\r\n');
  const prefs = read('settings.preferences', {});
  document.body.classList.toggle('ws-compact', !!prefs.compact);
  document.body.classList.toggle('ws-reduce-motion', !!prefs.reduceMotion);

  // Customer directory: filter all records, add a local record, export the visible set.
  const customerRows = $('#customer-rows');
  const savedCustomers = read('customers', []).filter(c => c && typeof c.name === 'string' && typeof c.email === 'string' && typeof c.id === 'string');
  if (customerRows) {
    function appendCustomer(customer) {
      const tr = document.createElement('tr');
      tr.dataset.customerRow = '';
      tr.dataset.search = `${customer.name} ${customer.email} ${customer.company}`;
      tr.dataset.plan = customer.plan;
      tr.dataset.customerEmail = customer.email;
      tr.innerHTML = `<td><a class="ws-person" href="customer-detail.html?id=${encodeURIComponent(customer.id)}"><span class="avatar avatar--mint" aria-hidden="true">${esc(initials(customer.name))}</span><span><strong>${esc(customer.name)}</strong><small>${esc(customer.email)}</small></span></a></td><td>${esc(customer.company)}</td><td><span class="status status--blue">${esc(customer.plan)}</span></td><td>0</td><td>Added locally</td><td><a href="customer-detail.html?id=${encodeURIComponent(customer.id)}" class="btn icon-button" aria-label="View ${esc(customer.name)}"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></td>`;
      customerRows.append(tr);
    }
    savedCustomers.forEach(appendCustomer);
    $$('[data-customer-row]', customerRows).forEach(row => {
      row.cells[3].textContent = tickets.filter(t => t.email.toLowerCase() === row.dataset.customerEmail.toLowerCase() && t.status !== 'Resolved').length;
    });
    function filterCustomers() {
      const q = $('#customer-search').value.trim().toLowerCase();
      const plan = $('#customer-plan').value;
      let count = 0;
      $$('[data-customer-row]', customerRows).forEach(row => {
        row.hidden = !(row.dataset.search.toLowerCase().includes(q) && (!plan || row.dataset.plan === plan));
        if (!row.hidden) count++;
      });
      $('#customer-count').textContent = `${count} customer${count === 1 ? '' : 's'}`;
      $('#customer-empty').hidden = count !== 0;
    }
    $('#customer-search').addEventListener('input', filterCustomers);
    $('#customer-plan').addEventListener('change', filterCustomers);
    $('#customer-form').addEventListener('sami:valid', event => {
      const form = event.currentTarget;
      const customer = { id: `local-${Date.now()}`, name: $('#customer-name').value.trim(), email: $('#customer-email').value.trim(), company: $('#customer-company').value.trim(), plan: $('#customer-new-plan').value };
      const existing = $$('[data-customer-row]').map(row => $('.ws-person small', row).textContent.trim().toLowerCase());
      if (existing.includes(customer.email.toLowerCase())) {
        feedback(form, 'A customer with this email is already in the directory.');
        $('#customer-email').focus();
        return;
      }
      const updated = [...savedCustomers, customer];
      if (!write('customers', updated)) return;
      savedCustomers.push(customer);
      appendCustomer(customer);
      form.reset();
      $('#customer-add').close();
      $('#customer-search').value = '';
      $('#customer-plan').value = '';
      filterCustomers();
      S.toast('Customer added to this browser.');
    });
    $('#customer-export').addEventListener('click', () => {
      const rows = $$('[data-customer-row]', customerRows).filter(row => !row.hidden).map(row => [$('.ws-person strong',row).textContent, $('.ws-person small',row).textContent, row.cells[1].textContent, row.cells[2].textContent, row.cells[3].textContent, row.cells[4].textContent]);
      S.download('customers.csv', csv([['Name','Email','Company','Plan','Open tickets','Last activity'], ...rows]), 'text/csv;charset=utf-8');
      S.toast(`${rows.length} customer records exported.`);
    });
    filterCustomers();
  }

  // Customer detail: real selected identity, editable notes isolated per record.
  if ($('#customer-notes-form')) {
    const seed = Object.fromEntries(ticketSeed.map((t,i) => [t.customer.split(' ')[0].toLowerCase(), {name:t.customer,email:t.email,company:t.company,plan:customerPlans[i]}]));
    const id = new URLSearchParams(location.search).get('id') || 'maya';
    const customer = seed[id] || savedCustomers.find(item => item.id === id);
    if (customer) {
      $('#profile-initials').textContent = initials(customer.name);
      $('#profile-name').textContent = customer.name;
      $('#profile-company').textContent = customer.company;
      $('#profile-email').textContent = customer.email;
      $('#profile-email').href = `mailto:${encodeURIComponent(customer.email)}`;
      $('#profile-plan').textContent = customer.plan;
      const customerTickets = tickets.filter(t => t.email.toLowerCase() === customer.email.toLowerCase());
      $('#profile-open-count').textContent = customerTickets.filter(t => t.status !== 'Resolved').length;
      $$('.ws-profile-stats strong')[0].textContent = customerTickets.length;
      $('.ws-conversation-list').innerHTML = customerTickets.length ? customerTickets.map(t => `<a href="ticket-detail.html?id=${Number(t.id)}"><span class="ws-conversation-symbol"><i class="fa-solid fa-ticket" aria-hidden="true"></i></span><div><strong>${esc(t.subject)}</strong><small>#${Number(t.id)} · ${esc(t.category)} · ${esc(t.updated)}</small></div><span class="status status--${t.status==='Resolved'?'green':t.status==='Pending'?'amber':'blue'}">${esc(t.status)}</span></a>`).join('') : '<div class="empty-state"><h3>No conversations yet</h3><p>Create a ticket when this customer needs a hand.</p><a href="ticket-create.html" class="btn td-button td-button--secondary">Create a ticket</a></div>';
      const saved = read(`notes.${id}`, {});
      if (typeof saved.text === 'string') $('#customer-notes').value = saved.text;
      else if (id !== 'maya') $('#customer-notes').value = '';
      if (id !== 'maya') {
        $('.ws-timeline').innerHTML = `<li><span class="ws-timeline-dot"></span><div><strong>Customer directory record</strong><p>${esc(customer.name)} at ${esc(customer.company)}.</p><time>Demo workspace</time></div></li>`;
        $$('.ws-profile-stats strong')[2].textContent = '—';
        $$('.ws-detail-list dd')[0].textContent = id.startsWith('local-') ? 'Added locally' : 'Demo record';
        $$('.ws-detail-list dd')[2].textContent = 'Not provided';
        $('.ws-tags').innerHTML = `<span>${esc(customer.plan)} customer</span><span>${id.startsWith('local-') ? 'Added locally' : 'Demo profile'}</span>`;
      }
      $('#customer-notes-form').addEventListener('submit', event => {
        event.preventDefault();
        if (!write(`notes.${id}`, { text: $('#customer-notes').value })) return;
        feedback(event.currentTarget, 'Note saved in this browser.');
        S.toast('Customer note saved.');
      });
    } else {
      $('.ws-profile-layout').innerHTML = '<section class="panel empty-state"><h2>Customer not found</h2><p>This record is not available in this browser.</p><a class="btn td-button td-button--primary" href="customers.html">Back to customers</a></section>';
    }
  }

  // Team directory and invitation drafts.
  if ($('#team-grid')) {
    $$('[data-team-card]').forEach(card => {
      const name = $('h2',card).textContent;
      const count = tickets.filter(t => t.assignee === name && t.status !== 'Resolved').length;
      const capacity = name === 'Alex Morgan' || name === 'Evan Wells' || name === 'John Brown' ? 12 : 8;
      $('.ws-capacity strong',card).innerHTML = `${count} <span>/ ${capacity}</span>`;
      $('.progress-fill',card).style.width = `${Math.min(count/capacity*100,100)}%`;
    });
    $('#team-search').addEventListener('input', () => {
      const q = $('#team-search').value.trim().toLowerCase();
      let count = 0;
      $$('[data-team-card]').forEach(card => { card.hidden = !card.dataset.search.toLowerCase().includes(q); if (!card.hidden) count++; });
      $('#team-empty').hidden = count !== 0;
    });
    let invites = read('invites', []).filter(i => i && typeof i.name === 'string' && typeof i.email === 'string');
    function renderInvites() {
      $('#team-invites-panel').hidden = invites.length === 0;
      $('#team-invites').innerHTML = invites.map(i => `<div class="ws-invite-row"><div><strong>${esc(i.name)}</strong><small>${esc(i.email)} · ${esc(i.group)}</small></div><span class="status status--amber">${esc(i.role)} · Draft</span></div>`).join('');
    }
    renderInvites();
    $('#invite-form').addEventListener('sami:valid', event => {
      const email = $('#invite-email').value.trim();
      if (invites.some(i => i.email.toLowerCase() === email.toLowerCase())) {
        feedback(event.currentTarget, 'An invitation draft already exists for this email.');
        $('#invite-email').focus(); return;
      }
      const updated = [...invites, {name:$('#invite-name').value.trim(),email,role:$('#invite-role').value,group:$('#invite-group').value}];
      if (!write('invites',updated)) return;
      invites = updated; renderInvites(); event.currentTarget.reset(); $('#invite-team').close();
      S.toast('Invitation draft saved. No email was sent.');
    });
  }

  // Permissions are a client-side design preview, never authorization.
  if ($('#roles-form')) {
    const form = $('#roles-form');
    const inputs = $$('input[type=checkbox]:not(:disabled)',form);
    const defaults = Object.fromEntries(inputs.map(input => [input.name,input.checked]));
    const saved = read('permissions', {});
    inputs.forEach(input => { if (typeof saved[input.name] === 'boolean') input.checked = saved[input.name]; });
    form.addEventListener('submit', event => {
      event.preventDefault();
      if (!write('permissions',Object.fromEntries(inputs.map(input=>[input.name,input.checked])))) return;
      feedback(form,'Permission preview saved in this browser. Server-side authorization is still required.');
      S.toast('Permission preview saved.');
    });
    $('#roles-reset').addEventListener('click', () => {
      inputs.forEach(input=>{input.checked=defaults[input.name];});
      feedback(form,'Default permissions restored in the form. Save to keep these changes.');
    });
  }

  // SLA policy editing.
  if ($('#sla-policies')) {
    const schedule = read('settings.workspace',{});
    const displayTime = value => {
      const [hour, minute] = value.split(':').map(Number);
      return `${hour%12||12}:${String(minute).padStart(2,'0')} ${hour>=12?'PM':'AM'}`;
    };
    if(/^\d{2}:\d{2}$/.test(schedule['setting-start']||'') && /^\d{2}:\d{2}$/.test(schedule['setting-end']||'')) $('#sla-business-hours').textContent = `${displayTime(schedule['setting-start'])} – ${displayTime(schedule['setting-end'])}`;
    if(schedule['setting-timezone']) $('#sla-business-timezone').textContent = String(schedule['setting-timezone']).replaceAll('_',' ').replaceAll('/',' / ');
    const seed = [
      {name:'Priority support',audience:'Enterprise customers',response:15,resolution:4,hours:'Business hours'},
      {name:'Standard support',audience:'Business customers',response:60,resolution:8,hours:'Business hours'},
      {name:'General enquiries',audience:'Starter and guest requests',response:240,resolution:24,hours:'Calendar hours'},
    ];
    let policies = read('sla',seed);
    if (policies.length !== 3 || policies.some(p=>!p || typeof p.name!=='string')) policies=seed;
    function renderPolicies() {
      $$('[data-sla-card]').forEach((card,i)=>{
        const policy=policies[i];
        $('[data-sla-name]',card).textContent=policy.name;
        $('[data-sla-audience]',card).textContent=policy.audience;
        $('[data-sla-response]',card).textContent=policy.response>=60 && policy.response%60===0 ? `${policy.response/60} hour${policy.response===60?'':'s'}` : `${policy.response} minutes`;
        $('[data-sla-resolution]',card).textContent=`${policy.resolution} hour${policy.resolution===1?'':'s'}`;
        $('[data-sla-hours]',card).textContent=policy.hours;
      });
    }
    renderPolicies();
    $$('[data-edit-sla]').forEach(button=>button.addEventListener('click',()=>{
      const index=Number(button.dataset.editSla), policy=policies[index];
      $('#sla-index').value=index;
      $('#sla-name').value=policy.name; $('#sla-audience').value=policy.audience;
      $('#sla-response').value=policy.response; $('#sla-resolution').value=policy.resolution; $('#sla-hours').value=policy.hours;
      S.openDialog($('#sla-edit'),button);
    }));
    $('#sla-form').addEventListener('sami:valid',event=>{
      const index=Number($('#sla-index').value);
      if(Number($('#sla-resolution').value)*60<Number($('#sla-response').value)){
        $('#sla-resolution-error').textContent='Resolution must allow at least as much time as the first response.';
        $('#sla-resolution').setAttribute('aria-invalid','true');
        $('#sla-resolution').setAttribute('aria-describedby','sla-resolution-error');
        $('#sla-resolution').focus();return;
      }
      const updated=policies.map((p,i)=>i===index?{name:$('#sla-name').value.trim(),audience:$('#sla-audience').value,response:Number($('#sla-response').value),resolution:Number($('#sla-resolution').value),hours:$('#sla-hours').value}:p);
      if(!write('sla',updated))return;
      policies=updated;renderPolicies();$('#sla-edit').close();S.toast('SLA policy saved in this browser.');
    });
  }

  // Automation rules: persisted conditions and actions, no scheduler implied.
  if ($('#automation-rules')) {
    const seed=[
      {name:'Route billing questions',trigger:'When a new ticket arrives',condition:'Subject contains “invoice”',action:'Assign to Customer support',category:'Billing',enabled:true,icon:'code-branch'},
      {name:'Give urgent tickets a head start',trigger:'When priority changes',condition:'Priority is Urgent',action:'Assign to Technical support',category:'Priority',enabled:true,icon:'bolt'},
      {name:'Follow up on waiting customers',trigger:'When a ticket is updated',condition:'Status is Pending',action:'Add tag: follow-up',category:'Follow-up',enabled:false,icon:'clock-rotate-left'},
      {name:'Welcome new customers',trigger:'When a new ticket arrives',condition:'Customer plan is Starter',action:'Apply saved reply: Getting started',category:'Onboarding',enabled:false,icon:'handshake'},
    ];
    let rules=read('rules',seed).filter(r=>r&&typeof r.name==='string');
    function renderRules() {
      $('#automation-rules').innerHTML=rules.map((r,i)=>`<article class="panel ws-rule" data-rule="${i}"><div class="row-between"><div class="ws-rule-title"><span class="stat-icon"><i class="fa-solid fa-${esc(r.icon||'code-branch')}" aria-hidden="true"></i></span><div><h2>${esc(r.name)}</h2><span class="ws-rule-category">${esc(r.category||'Custom rule')}</span></div></div><label class="ws-switch"><input type="checkbox" data-rule-toggle="${i}" ${r.enabled?'checked':''} aria-label="Enable ${esc(r.name)}"><span></span></label></div><div class="ws-rule-flow"><div><span>When</span><strong>${esc(r.trigger)}</strong></div><div><span>If</span><strong>${esc(r.condition)}</strong></div><div><span>Then</span><strong>${esc(r.action)}</strong></div></div><div class="ws-rule-footer"><span class="ws-rule-state">${r.enabled?'Enabled in preview':'Disabled in preview'}</span><button type="button" class="btn td-button td-button--text" data-edit-rule="${i}"><i class="fa-solid fa-sliders" aria-hidden="true"></i>Edit rule</button></div></article>`).join('');
    }
    renderRules();
    function editRule(index,opener) {
      const r=rules[index];
      $('#rule-form').reset();
      $('#rule-index').value=r?index:'';
      $('#rule-name').value=r?r.name:'';
      if(r){$('#rule-trigger').value=r.trigger;$('#rule-condition').value=r.condition;$('#rule-action').value=r.action;$('#rule-enabled').checked=r.enabled;}
      S.openDialog($('#rule-edit'),opener);
    }
    $('#rule-create').addEventListener('click',event=>editRule(-1,event.currentTarget));
    $('#automation-rules').addEventListener('click',event=>{
      const button=event.target.closest('[data-edit-rule]');
      if(button)editRule(Number(button.dataset.editRule),button);
    });
    $('#automation-rules').addEventListener('change',event=>{
      const input=event.target.closest('[data-rule-toggle]');if(!input)return;
      const index=Number(input.dataset.ruleToggle);
      const updated=rules.map((r,i)=>i===index?{...r,enabled:input.checked}:r);
      if(!write('rules',updated)){input.checked=!input.checked;return;}
      rules=updated;
      $('.ws-rule-state',input.closest('.ws-rule')).textContent=input.checked?'Enabled in preview':'Disabled in preview';
      S.toast(input.checked?'Rule enabled in local preview.':'Rule disabled in local preview.');
    });
    $('#rule-form').addEventListener('sami:valid',()=>{
      const id=$('#rule-index').value,index=id===''?-1:Number(id);
      const rule={...(rules[index]||{category:'Custom rule',icon:'code-branch'}),name:$('#rule-name').value.trim(),trigger:$('#rule-trigger').value,condition:$('#rule-condition').value,action:$('#rule-action').value,enabled:$('#rule-enabled').checked};
      const updated=index<0?[...rules,rule]:rules.map((r,i)=>i===index?rule:r);
      if(!write('rules',updated))return;
      rules=updated;renderRules();$('#rule-edit').close();
      const nextFocus=$(`[data-edit-rule="${index<0?rules.length-1:index}"]`);if(nextFocus)nextFocus.focus();
      S.toast('Automation rule saved locally.');
    });
  }

  // Settings with addressable sections and independent form persistence.
  if ($('[data-settings-tab]')) {
    function selectSettings(tab) {
      const key=['profile','workspace','notifications','preferences'].includes(tab)?tab:'profile';
      $$('[data-settings-tab]').forEach(link=>{
        const active=link.dataset.settingsTab===key;
        link.classList.toggle('is-active',active);
        if(active)link.setAttribute('aria-current','page');else link.removeAttribute('aria-current');
      });
      $$('[data-settings-panel]').forEach(panel=>{panel.hidden=panel.dataset.settingsPanel!==key;});
    }
    selectSettings(location.hash.slice(1));
    window.addEventListener('hashchange',()=>selectSettings(location.hash.slice(1)));
    $$('[data-settings-form]').forEach(form=>{
      const key=form.dataset.settingsForm;
      const saved=read(`settings.${key}`,{});
      $$('input[name],select[name],textarea[name]',form).forEach(input=>{
        if(Object.prototype.hasOwnProperty.call(saved,input.name)){
          if(input.type==='checkbox')input.checked=!!saved[input.name];else input.value=saved[input.name];
        }
      });
      function saveForm() {
        if(key==='workspace'){
          if($('#setting-end').value<=$('#setting-start').value){
            $('#setting-end-error').textContent='End time must be later than the start time.';
            $('#setting-end').setAttribute('aria-invalid','true');
            $('#setting-end').setAttribute('aria-describedby','setting-end-error');
            $('#setting-end').focus();
            return;
          }
        }
        const values=Object.fromEntries($$('input[name],select[name],textarea[name]',form).map(input=>[input.name,input.type==='checkbox'?input.checked:input.value.trim()]));
        if(!write(`settings.${key}`,values))return;
        if(key==='profile'||key==='workspace') S.refreshIdentity();
        feedback(form,`${key[0].toUpperCase()+key.slice(1)} saved in this browser.`);
        if(key==='profile'){
          $('.ws-profile-form-avatar strong').textContent=`${values['setting-first-name']} ${values['setting-last-name']}`;
          $('.ws-profile-form-avatar .avatar').textContent=initials(`${values['setting-first-name']} ${values['setting-last-name']}`);
        }
        if(key==='preferences'){
          document.body.classList.toggle('ws-compact',!!values.compact);
          document.body.classList.toggle('ws-reduce-motion',!!values.reduceMotion);
        }
        S.toast('Settings saved locally.');
      }
      if(form.hasAttribute('data-validate'))form.addEventListener('sami:valid',saveForm);
      else form.addEventListener('submit',event=>{event.preventDefault();saveForm();});
    });
    const profile=read('settings.profile',{});
    if(profile['setting-first-name']){
      const name=`${profile['setting-first-name']} ${profile['setting-last-name']||''}`.trim();
      $('.ws-profile-form-avatar strong').textContent=name;
      $('.ws-profile-form-avatar .avatar').textContent=initials(name);
    }
    $('#setting-start').addEventListener('input',()=>{
      $('#setting-end-error').textContent='';
      $('#setting-end').removeAttribute('aria-invalid');
      $('#setting-end').removeAttribute('aria-describedby');
    });
  }

  // Audit log filters and CSV export of the visible records.
  if ($('#activity-rows')) {
    function filterActivity(){
      const q=$('#activity-search').value.trim().toLowerCase(),kind=$('#activity-kind').value;
      let count=0;
      $$('[data-activity-row]').forEach(row=>{row.hidden=!(row.dataset.search.toLowerCase().includes(q)&&(!kind||row.dataset.kind===kind));if(!row.hidden)count++;});
      $('#activity-empty').hidden=count!==0;
      $('#activity-count').textContent=`${count} event${count===1?'':'s'}`;
    }
    $('#activity-search').addEventListener('input',filterActivity);
    $('#activity-kind').addEventListener('change',filterActivity);
    $('#activity-export').addEventListener('click',()=>{
      const rows=$$('[data-activity-row]').filter(row=>!row.hidden).map(row=>[row.cells[0].innerText.replace(/\n/g,' '),$('.ws-person > span:last-child',row).textContent,row.cells[2].innerText.replace(/\n/g,' '),row.cells[3].textContent]);
      S.download('workspace-activity.csv',csv([['Time','Person','Activity','Type'],...rows]),'text/csv;charset=utf-8');
      S.toast(`${rows.length} activity records exported.`);
    });
  }
})();
