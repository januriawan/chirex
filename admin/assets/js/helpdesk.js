/* Sami Admin help desk. Local demo records only; never sends messages. */
(() => {
  'use strict';
  const S = window.Sami;
  if (!S) return;
  const seedNode = document.getElementById('helpdesk-seed');
  if (!seedNode) return;
  let seed;
  try { seed = JSON.parse(seedNode.textContent); } catch { return; }
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const esc = S.escape;
  const glyph = (name) => `<i class="fa-solid fa-${name}" aria-hidden="true"></i>`;
  const initials = (name) => String(name).split(/\s+/).filter(Boolean).slice(0,2).map(p=>p[0]).join('').toUpperCase();
  const avatar = (name, tone='lavender') => `<span class="avatar avatar--${tone}" aria-hidden="true">${esc(initials(name))}</span>`;
  const statusTone = (value) => ({Open:'blue',Pending:'amber',Resolved:'green',Urgent:'red',High:'amber',Normal:'blue',Low:'slate',Published:'green',Draft:'slate'}[value] || 'slate');
  const badge = (value) => `<span class="status status--${statusTone(value)}">${esc(value)}</span>`;
  const readArray = (key, fallback) => { const value=S.storage.get(key,fallback); return Array.isArray(value) ? value : fallback; };
  const getTickets = () => readArray('tickets', seed.tickets).map(t=>({...t,replies:Array.isArray(t.replies)?t.replies:[]}));
  const saveTickets = (tickets) => S.storage.set('tickets', tickets) !== false;
  const getArticles = () => readArray('articles', seed.articles);
  const getReplies = () => readArray('savedReplies', seed.replies);
  const feedback = (form, message) => { const node=$('.form-feedback',form); if(node) node.textContent=message; };
  const openDialog = (dialog) => S.openDialog(dialog);
  const csvCell = (value) => `"${String(value ?? '').replace(/^[=+@\-]/, "'$&").replaceAll('"','""')}"`;
  const paragraphHTML = (value) => String(value||'').split(/\n\s*\n/).map(p=>`<p>${esc(p).replaceAll('\n','<br>')}</p>`).join('');
  const niceDate = () => new Date().toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
  window.SamiHelpdesk = {getTickets,saveTickets,seedTickets:seed.tickets};

  function ticketRow(t) {
    return `<tr><td><input type="checkbox" class="form-check-input" data-ticket-select="${Number(t.id)}" aria-label="Select ticket ${Number(t.id)}"></td><td><a class="hd-ticket-subject" href="ticket-detail.html?id=${Number(t.id)}">${esc(t.subject)}</a><span class="hd-row-meta">#${Number(t.id)} <span>${glyph(t.channel==='Email'?'envelope':t.channel==='Chat'?'comment':'globe')} ${esc(t.channel)}</span></span></td><td><div class="hd-person">${avatar(t.customer)}<span>${esc(t.customer)}<small>${esc(t.company || 'Individual')}</small></span></div></td><td>${badge(t.status)}</td><td>${badge(t.priority)}</td><td><span class="hd-assignee">${esc(t.assignee)}</span><small class="hd-sla${String(t.sla).startsWith('Overdue')?' hd-sla--late':''}">${esc(t.status==='Resolved'?'SLA met':t.sla)}</small></td><td class="hd-updated">${esc(t.updated)}</td></tr>`;
  }

  if ($('#ticket-rows')) {
    let view = new URLSearchParams(location.search).get('status') || 'all';
    if(!['all','Open','Pending','Resolved'].includes(view)) view='all';
    let page=1;
    const pageSize=8;
    let visible=[];
    let filtered=[];
    const params=new URLSearchParams(location.search);
    const queryAgent=params.get('agent') || params.get('assignee');
    if(queryAgent && [...$('#ticket-owner').options].some(option=>option.value===queryAgent)) $('#ticket-owner').value=queryAgent;
    const queryPriority=params.get('priority');
    if(queryPriority && [...$('#ticket-priority').options].some(option=>option.value===queryPriority)) $('#ticket-priority').value=queryPriority;
    const selected=new Set();
    const bulkUpdate=()=>{
      $('#ticket-bulk').hidden=selected.size===0;
      $('#ticket-selected-count').textContent=`${selected.size} selected`;
      const boxes=$$('[data-ticket-select]');
      boxes.forEach(box=>{box.checked=selected.has(Number(box.dataset.ticketSelect));});
      const all=$('#ticket-select-all');
      all.checked=boxes.length>0 && boxes.every(b=>b.checked);
      all.indeterminate=boxes.some(b=>b.checked)&&!all.checked;
    };
    const render=()=>{
      const all=getTickets();
      const query=$('#ticket-search').value.trim().toLowerCase();
      const priority=$('#ticket-priority').value;
      const owner=$('#ticket-owner').value;
      filtered=all.filter(t=>(view==='all'||t.status===view)&&(priority==='all'||t.priority===priority)&&(owner==='all'||t.assignee===owner)&&[t.id,t.subject,t.customer,t.company,t.email].join(' ').toLowerCase().includes(query));
      const sort=$('#ticket-sort').value;
      const rank={Urgent:0,High:1,Normal:2,Low:3};
      filtered.sort((a,b)=>sort==='oldest'?a.id-b.id:sort==='priority'?(rank[a.priority]-rank[b.priority]||b.id-a.id):b.id-a.id);
      const max=Math.max(1,Math.ceil(filtered.length/pageSize));
      page=Math.min(page,max);
      visible=filtered.slice((page-1)*pageSize,page*pageSize);
      $('#ticket-rows').innerHTML=visible.map(ticketRow).join('');
      $('#ticket-empty').hidden=filtered.length!==0;
      $('#ticket-results').textContent=filtered.length?`Showing ${(page-1)*pageSize+1}–${Math.min(page*pageSize,filtered.length)} of ${filtered.length} tickets`:'No matching tickets';
      $('#ticket-page-label').textContent=`Page ${page} of ${max}`;
      $('#ticket-prev').disabled=page===1;
      $('#ticket-next').disabled=page===max;
      $$('[data-ticket-count]').forEach(node=>{node.textContent=node.dataset.ticketCount==='all'?all.length:all.filter(t=>t.status===node.dataset.ticketCount).length;});
      $$('[data-ticket-view]').forEach(btn=>{const active=btn.dataset.ticketView===view;btn.classList.toggle('is-active',active);btn.setAttribute('aria-pressed',String(active));});
      bulkUpdate();
    };
    $$('[data-ticket-view]').forEach(btn=>btn.addEventListener('click',()=>{view=btn.dataset.ticketView;page=1;selected.clear();render();}));
    ['ticket-search','ticket-priority','ticket-owner','ticket-sort'].forEach(id=>$('#'+id).addEventListener(id==='ticket-search'?'input':'change',()=>{page=1;selected.clear();render();}));
    $('#ticket-prev').addEventListener('click',()=>{if(page>1){page--;selected.clear();render();}});
    $('#ticket-next').addEventListener('click',()=>{if(page*pageSize<filtered.length){page++;selected.clear();render();}});
    $('#ticket-rows').addEventListener('change',(event)=>{const box=event.target.closest('[data-ticket-select]');if(!box)return;const id=Number(box.dataset.ticketSelect);box.checked?selected.add(id):selected.delete(id);bulkUpdate();});
    $('#ticket-select-all').addEventListener('change',event=>{visible.forEach(t=>event.target.checked?selected.add(t.id):selected.delete(t.id));bulkUpdate();});
    $('#ticket-clear-selection').addEventListener('click',()=>{selected.clear();bulkUpdate();});
    $('#ticket-bulk-resolve').addEventListener('click',()=>{
      const count=selected.size;
      if(!count)return;
      const updated=getTickets().map(t=>selected.has(t.id)?{...t,status:'Resolved',updated:'Just now'}:t);
      if(!saveTickets(updated))return;
      selected.clear();render();S.toast(`${count} ${count===1?'ticket':'tickets'} resolved in this demo.`);
    });
    $('#ticket-clear-filters').addEventListener('click',()=>{view='all';page=1;$('#ticket-search').value='';$('#ticket-priority').value='all';$('#ticket-owner').value='all';selected.clear();render();});
    $('#ticket-export').addEventListener('click',()=>{
      const rows=[['Ticket','Subject','Customer','Company','Status','Priority','Assignee','Channel'],...filtered.map(t=>[t.id,t.subject,t.customer,t.company,t.status,t.priority,t.assignee,t.channel])];
      S.download('sami-tickets.csv','\uFEFF'+rows.map(row=>row.map(csvCell).join(',')).join('\r\n'),'text/csv;charset=utf-8');
      S.toast(`Exported ${filtered.length} tickets from this view.`);
    });
    render();
  }

  function messagesHTML(ticket) {
    const original=`<article class="hd-message"><div class="hd-message-heading">${avatar(ticket.customer)}<div><h2>${esc(ticket.customer)}</h2><p>${esc(ticket.email)}</p></div><time>${esc(new Date(ticket.created).toLocaleDateString('en-US',{month:'short',day:'numeric'}))}</time></div><div class="hd-message-copy">${paragraphHTML(ticket.message)}</div>${ticket.attachment?`<div class="hd-message-file">${glyph('paperclip')} ${esc(ticket.attachment)} <small>File name only</small></div>`:''}</article>`;
    return original+ticket.replies.map(reply=>`<article class="hd-message ${reply.kind==='note'?'hd-message--note':'hd-message--agent'}"><div class="hd-message-heading">${avatar(reply.author,'mint')}<div><h2>${esc(reply.author)} <span class="status status--${reply.kind==='note'?'amber':'green'}">${reply.kind==='note'?'Internal note':'Agent'}</span></h2><p>${reply.kind==='note'?'Only visible in this local workspace':'Reply to '+esc(ticket.customer)}</p></div><time>${esc(reply.time)}</time></div><div class="hd-message-copy">${paragraphHTML(reply.body)}</div>${reply.attachment?`<div class="hd-message-file">${glyph('paperclip')} ${esc(reply.attachment)} <small>File name only</small></div>`:''}</article>`).join('');
  }

  if ($('#ticket-detail-root')) {
    const rawId=new URLSearchParams(location.search).get('id');
    const id=rawId===null?1042:Number(rawId);
    let ticket=getTickets().find(t=>t.id===id);
    let mode='reply';
    if(!ticket) {
      $('#ticket-detail-root').innerHTML=`<div class="panel empty-state">${glyph('ticket')}<h2>This ticket is not in your workspace</h2><p>It may have been cleared from this browser’s demo data.</p><a href="tickets.html" class="btn td-button td-button--primary">Back to tickets</a></div>`;
      const title=$('main h1'); if(title)title.textContent='Ticket not found';
      $('#resolve-ticket')?.remove();
    } else {
      const form=$('#ticket-reply-form');
      const properties=$('#ticket-properties-form');
      const refresh=()=>{
        ticket=getTickets().find(t=>t.id===id);
        const title=$('main h1');if(title)title.textContent=ticket.subject;
        const eyebrow=$('.page-eyebrow');if(eyebrow)eyebrow.textContent=`Ticket #${ticket.id}`;
        const description=$('.page-heading > div > p');if(description)description.textContent=`${ticket.customer} · ${ticket.company || 'Individual'} · Opened ${new Date(ticket.created).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'})}`;
        document.title=`Ticket #${ticket.id} · Sami Admin`;
        const summary=$('.hd-detail-summary');
        summary.innerHTML=`<div>${badge(ticket.status)} ${badge(ticket.priority)}<span>${glyph(ticket.channel==='Email'?'envelope':ticket.channel==='Chat'?'comment':'globe')} ${esc(ticket.channel)} conversation</span></div><p>${glyph('clock')} <strong>${esc(ticket.status==='Resolved'?'SLA met':ticket.sla)}</strong></p>`;
        $('#detail-messages').innerHTML=messagesHTML(ticket);
        const messageCount=ticket.replies.length+1;
        $('#detail-message-count').textContent=`${messageCount} ${messageCount===1?'message':'messages'}`;
        $('#detail-assigned-name').textContent=ticket.assignee;
        const timeline=$('.hd-event-line > span:last-child');
        if(timeline) timeline.textContent='Created '+new Date(ticket.created).toLocaleString('en-US',{month:'short',day:'numeric',hour:'numeric',minute:'2-digit'});
        $('#detail-status').value=ticket.status;
        $('#detail-priority').value=ticket.priority;
        $('#detail-assignee').value=ticket.assignee;
        $('#detail-category').value=ticket.category;
        $('#detail-customer-name').textContent=ticket.customer;
        $('#detail-customer-company').textContent=ticket.company||'Individual';
        $('#detail-customer-email').textContent=ticket.email;
        const customerIds={'Maya Chen':'maya','Oliver Grant':'oliver','Amara Okafor':'amara','Leo Martin':'leo','Sofia Reyes':'sofia','Noah Williams':'noah','Priya Shah':'priya','Lucas Bell':'lucas','Isla Brooks':'isla','Ethan Park':'ethan','Zoe Davis':'zoe','Finn Wilson':'finn'};
        $('#detail-customer-link').href=customerIds[ticket.customer]?`customer-detail.html?id=${customerIds[ticket.customer]}`:'customers.html';
        $('#detail-customer-link').innerHTML=(customerIds[ticket.customer]?'View customer profile':'View all customers')+' '+glyph('arrow-up-right-from-square');
        $('#detail-channel').textContent=ticket.channel;
        $('#detail-reference').textContent='#'+ticket.id;
        $('.hd-customer-card .avatar').textContent=initials(ticket.customer);
        $('#reply-recipient').textContent=mode==='note'?'Only visible in this local workspace':'To: '+ticket.email;
        $('#resolve-ticket').innerHTML=glyph(ticket.status==='Resolved'?'rotate-left':'check')+(ticket.status==='Resolved'?'Reopen ticket':'Resolve ticket');
        const saved=getReplies();
        $('#insert-saved-reply').innerHTML='<option value="">Insert saved reply</option>'+saved.map(r=>`<option value="${esc(r.id)}">${esc(r.title)}</option>`).join('');
      };
      const changeTicket=(change)=>{
        const all=getTickets().map(t=>t.id===id?{...t,...change,updated:'Just now'}:t);
        if(!saveTickets(all))return false;
        refresh();return true;
      };
      properties.addEventListener('submit',event=>{
        event.preventDefault();
        const change={status:$('#detail-status').value,priority:$('#detail-priority').value,assignee:$('#detail-assignee').value,category:$('#detail-category').value};
        if(changeTicket(change)){feedback(properties,'Ticket details saved in this browser.');S.toast('Ticket details saved.');}
      });
      $('#resolve-ticket').addEventListener('click',()=>{const status=ticket.status==='Resolved'?'Open':'Resolved';if(changeTicket({status}))S.toast(status==='Resolved'?'Ticket resolved in this demo.':'Ticket reopened in this demo.');});
      $$('[data-reply-mode]').forEach(btn=>btn.addEventListener('click',()=>{
        mode=btn.dataset.replyMode;
        $$('[data-reply-mode]').forEach(b=>{b.classList.toggle('is-active',b===btn);b.setAttribute('aria-pressed',String(b===btn));});
        form.classList.toggle('hd-reply-composer--note',mode==='note');
        $('#reply-recipient').textContent=mode==='note'?'Only visible in this local workspace':'To: '+ticket.email;
        $('#ticket-reply').placeholder=mode==='note'?'Leave helpful context for your team…':'Write a thoughtful reply…';
        $('button[type="submit"]',form).innerHTML=glyph(mode==='note'?'lock':'paper-plane')+(mode==='note'?'Save internal note':'Save reply locally');
      }));
      $('#insert-saved-reply').addEventListener('change',event=>{const reply=getReplies().find(r=>r.id===event.target.value);if(reply){const input=$('#ticket-reply');input.value=(input.value?input.value+'\n\n':'')+reply.body;input.focus();}event.target.value='';});
      $('#reply-attach-trigger').addEventListener('click',()=>$('#reply-attachment').click());
      $('#reply-attachment').addEventListener('change',event=>{$('#reply-attachment-label').textContent=event.target.files[0]?`${event.target.files[0].name} selected. Only the file name will be saved.`:'';});
      form.addEventListener('sami:valid',()=>{
        const body=$('#ticket-reply').value.trim();
        if(!body)return;
        const latest=getTickets().find(t=>t.id===id);
        const reply={author:'Alex Morgan',body,kind:mode,time:new Date().toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit'}),attachment:$('#reply-attachment').files[0]?.name||''};
        if(changeTicket({replies:[...latest.replies,reply]})){
          $('#ticket-reply').value='';$('#reply-attachment').value='';$('#reply-attachment-label').textContent='';
          feedback(form,mode==='note'?'Internal note saved in this browser.':'Reply saved locally. No message was sent.');
          S.toast(mode==='note'?'Internal note saved.':'Reply saved locally.');
        }
      });
      refresh();
    }
  }

  if ($('#ticket-create-form')) {
    const form=$('#ticket-create-form');
    const ids=['name','email','company','subject','description','priority','category','assignee','channel'];
    const draft=S.storage.get('ticketDraft',null);
    if(draft && typeof draft==='object') {ids.forEach(id=>{if(typeof draft[id]==='string')$('#create-'+id).value=draft[id];});feedback(form,'Your locally saved draft has been restored.');}
    const values=()=>Object.fromEntries(ids.map(id=>[id,$('#create-'+id).value.trim()]));
    $('#ticket-save-draft').addEventListener('click',()=>{if(S.storage.set('ticketDraft',values())!==false){feedback(form,'Draft saved in this browser.');S.toast('Ticket draft saved.');}});
    form.addEventListener('sami:valid',()=>{
      const data=values();
      const all=getTickets();
      const id=Math.max(1042,...all.map(t=>Number(t.id)||0))+1;
      const ticket={id,subject:data.subject,customer:data.name,email:data.email,company:data.company||'Individual',initials:initials(data.name),status:'Open',priority:data.priority,channel:data.channel,assignee:data.assignee,category:data.category,updated:'Just now',sla:'New · not scheduled',created:new Date().toISOString(),message:data.description,replies:[],attachment:$('#create-attachment').files[0]?.name||''};
      if(saveTickets([ticket,...all])){
        S.storage.set('ticketDraft',null);
        feedback(form,`Ticket #${id} created locally. Opening its conversation…`);
        location.href=`ticket-detail.html?id=${id}`;
      }
    });
  }

  if ($('#inbox-conversations')) {
    const inbox=$('.hd-inbox'), narrow=matchMedia('(max-width: 720px)');
    const reply=$('#inbox-reply'), form=$('#inbox-reply-form'), messages=$('#inbox-messages');
    const subject=$('#inbox-subject');
    const drafts=new Map();
    let activeId=1042;
    let filter='all';
    function selectConversation(id) {
      if (activeId!==null) drafts.set(activeId,reply.value);
      activeId=id;
      reply.value=drafts.get(id)||'';
      S.clearValidation(form);
    }
    const renderThread=(latest=!narrow.matches)=>{
      const t=getTickets().find(t=>t.id===activeId);
      subject.textContent=t?t.subject:'No conversation selected';
      $('#inbox-meta').textContent=t?`${t.customer} · #${t.id} · ${t.channel}`:'';
      $('#inbox-open-ticket').hidden=!t;
      if(t)$('#inbox-open-ticket').href=`ticket-detail.html?id=${t.id}`;
      form.hidden=!t;
      messages.innerHTML=t?messagesHTML(t):'<div class="empty-state"><p>Clear the search or choose another filter to see a conversation.</p></div>';
      messages.scrollTop=latest?messages.scrollHeight:0;
      $$('[data-inbox-id]').forEach(btn=>{const active=Number(btn.dataset.inboxId)===activeId;btn.classList.toggle('is-active',active);btn.setAttribute('aria-pressed',String(active));});
    };
    const renderList=()=>{
      const query=$('#inbox-search').value.trim().toLowerCase();
      const all=getTickets().filter(t=>(filter==='all'||t.status===filter)&&[t.customer,t.subject,t.company].join(' ').toLowerCase().includes(query));
      if(!all.some(t=>t.id===activeId)){selectConversation(all[0]?.id??null);renderThread();}
      $('#inbox-count').textContent=all.length;
      $('#inbox-conversations').innerHTML=all.length?all.map((t,i)=>`<button type="button" class="btn hd-inbox-item${t.id===activeId?' is-active':''}" data-inbox-id="${t.id}" aria-pressed="${t.id===activeId}"><span class="hd-inbox-person">${avatar(t.customer,i%2?'mint':'lavender')}<span><strong>${esc(t.customer)}</strong><small>${esc(t.company)}</small></span><time>${esc(t.updated)}</time></span><strong class="hd-inbox-subject">${esc(t.subject)}</strong><span class="hd-inbox-preview">${esc(t.replies.length?t.replies[t.replies.length-1].body:t.message)}</span><span class="hd-inbox-meta">${badge(t.status)}<span>#${t.id}</span></span></button>`).join(''):'<div class="empty-state"><h3>No conversations found</h3><p>Try another search or view.</p></div>';
    };
    $('#inbox-conversations').addEventListener('click',event=>{
      const btn=event.target.closest('[data-inbox-id]');if(!btn)return;
      selectConversation(Number(btn.dataset.inboxId));
      renderThread();
      if (narrow.matches) {
        inbox.classList.add('is-reading');
        subject.focus({preventScroll:true});
        inbox.scrollIntoView({block:'start'});
      }
    });
    $('#inbox-back').addEventListener('click',()=>{
      inbox.classList.remove('is-reading');
      const active=$(`[data-inbox-id="${activeId}"]`);
      (active||$('#inbox-search')).focus();
    });
    narrow.addEventListener('change',()=>{if(!narrow.matches)inbox.classList.remove('is-reading');});
    $('#inbox-search').addEventListener('input',renderList);
    $$('[data-inbox-filter]').forEach(btn=>btn.addEventListener('click',()=>{filter=btn.dataset.inboxFilter;$$('[data-inbox-filter]').forEach(b=>{b.classList.toggle('is-active',b===btn);b.setAttribute('aria-pressed',String(b===btn));});renderList();}));
    $('#inbox-reply-form').addEventListener('sami:valid',()=>{
      const body=$('#inbox-reply').value.trim();if(!body)return;
      const all=getTickets().map(t=>t.id===activeId?{...t,updated:'Just now',replies:[...t.replies,{author:'Alex Morgan',body,kind:'reply',time:new Date().toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit'})}]}:t);
      if(saveTickets(all)){reply.value='';drafts.delete(activeId);renderList();renderThread(true);feedback(form,'Reply saved in this browser. No message was sent.');}
    });
    renderList();renderThread();
  }

  if ($('#kb-article-list')) {
    let category='all';
    const render=()=>{
      const all=getArticles();
      const query=$('#kb-search').value.trim().toLowerCase();
      const status=$('#kb-status').value;
      const articles=all.filter(a=>(category==='all'||a.category===category)&&(status==='all'||a.status===status)&&[a.title,a.category,a.body].join(' ').toLowerCase().includes(query));
      $('#kb-published-count').textContent=all.filter(a=>a.status==='Published').length;
      $('#kb-draft-count').textContent=all.filter(a=>a.status==='Draft').length;
      $$('[data-kb-category]').forEach(btn=>{$('small',btn).textContent=btn.dataset.kbCategory==='all'?all.length:all.filter(a=>a.category===btn.dataset.kbCategory).length;});
      $('#kb-article-list').innerHTML=articles.map(a=>`<article class="hd-article-row"><span class="hd-article-icon">${glyph('file-lines')}</span><div class="hd-article-main"><button type="button" class="btn hd-article-title" data-article-open="${esc(a.id)}">${esc(a.title)}</button><p>${esc(a.category)} <span>Updated ${esc(a.updated)}</span></p></div>${badge(a.status)}<div class="hd-article-stat"><strong>${Number(a.views||0).toLocaleString()}</strong><span>views</span></div><div class="hd-article-stat"><strong>${a.helpful?Number(a.helpful)+'%':'—'}</strong><span>helpful</span></div><a href="article-editor.html?id=${encodeURIComponent(a.id)}" class="btn icon-button" aria-label="Edit ${esc(a.title)}">${glyph('pen')}</a></article>`).join('');
      $('#kb-empty').hidden=articles.length!==0;
      $('#kb-results').textContent=`${articles.length} ${articles.length===1?'article':'articles'} in this view`;
    };
    const collection=$('#kb-collection');
    function setCategory(value){category=value;collection.value=value;$$('[data-kb-category]').forEach(b=>{const active=b.dataset.kbCategory===value;b.classList.toggle('is-active',active);b.setAttribute('aria-pressed',String(active));});render();}
    $$('[data-kb-category]').forEach(btn=>btn.addEventListener('click',()=>setCategory(btn.dataset.kbCategory)));
    collection.addEventListener('change',()=>setCategory(collection.value));
    $('#kb-search').addEventListener('input',render);
    $('#kb-status').addEventListener('change',render);
    const showArticle=(id)=>{
      const article=getArticles().find(a=>a.id===id);if(!article)return;
      $('#kb-dialog-title').textContent=article.title;
      $('#kb-dialog-category').textContent=article.category+' · '+article.status;
      $('#kb-dialog-body').innerHTML=paragraphHTML(article.body);
      $('#kb-dialog-edit').href=`article-editor.html?id=${encodeURIComponent(article.id)}`;
      openDialog($('#kb-article-dialog'));
    };
    $('#kb-article-list').addEventListener('click',event=>{const btn=event.target.closest('[data-article-open]');if(btn)showArticle(btn.dataset.articleOpen);});
    render();
    const articleId=new URLSearchParams(location.search).get('article');if(articleId)showArticle(articleId);
  }

  if ($('#article-form')) {
    const form=$('#article-form');
    const requestedId=new URLSearchParams(location.search).get('id');
    let articleId=requestedId;
    const existing=getArticles().find(a=>a.id===articleId);
    let intent='draft';
    if(existing){$('#article-title').value=existing.title;$('#article-summary').value=existing.summary||'';$('#article-category').value=existing.category;$('#article-body').value=existing.body;$('#article-save-state').textContent=existing.status+' · Updated '+existing.updated;}
    else if(requestedId){feedback(form,'This article could not be found. You can write a new article below.');articleId=null;}
    const count=()=>{const words=$('#article-body').value.trim().split(/\s+/).filter(Boolean).length;$('#article-word-count').textContent=`${words} ${words===1?'word':'words'}`;};
    form.addEventListener('input',()=>{count();$('#article-save-state').textContent='Unsaved changes';});
    $$('button[name="intent"]',form).forEach(btn=>btn.addEventListener('click',()=>{intent=btn.value;}));
    // Capture runs before shared submit validation dispatches sami:valid. It also
    // covers keyboard submission and requestSubmit(), which may not click a button.
    form.addEventListener('submit',event=>{intent=event.submitter?.value==='publish'?'publish':'draft';},{capture:true});
    form.addEventListener('sami:valid',()=>{
      const articles=getArticles();
      const id=articleId||'article-'+Date.now().toString(36);
      const old=articles.find(a=>a.id===id);
      const article={id,title:$('#article-title').value.trim(),summary:$('#article-summary').value.trim(),category:$('#article-category').value,body:$('#article-body').value.trim(),status:intent==='publish'?'Published':'Draft',updated:niceDate(),views:old?.views||0,helpful:old?.helpful||0};
      const next=old?articles.map(a=>a.id===id?article:a):[article,...articles];
      if(S.storage.set('articles',next)!==false){articleId=id;$('#article-save-state').textContent=article.status+' · Saved just now';feedback(form,intent==='publish'?'Article published in this browser’s demo knowledge base.':'Draft saved in this browser.');S.toast(intent==='publish'?'Article published locally.':'Article draft saved.');if(location.protocol!=='file:')history.replaceState(null,'',`article-editor.html?id=${encodeURIComponent(id)}`);}
    });
    const insert=(text)=>{const area=$('#article-body');const start=area.selectionStart;area.setRangeText(text,start,area.selectionEnd,'end');area.focus();count();$('#article-save-state').textContent='Unsaved changes';};
    $('#article-add-step').addEventListener('click',()=>{const count=($('#article-body').value.match(/^\d+\. /gm)||[]).length;insert(`\n${count+1}. Describe the next step.\n`);});
    $('#article-add-heading').addEventListener('click',()=>insert('\n\nA clear section heading\n\n'));
    $('#article-preview').addEventListener('click',()=>{$('#article-preview-title').textContent=$('#article-title').value.trim()||'Untitled article';$('#article-preview-body').innerHTML=paragraphHTML($('#article-body').value||'Start writing to preview your article here.');openDialog($('#article-preview-dialog'));});
    count();
  }

  if ($('#saved-reply-list')) {
    let editingId=null;
    const form=$('#saved-reply-form');
    const dialog=$('#saved-reply-dialog');
    const render=()=>{
      const query=$('#saved-reply-search').value.trim().toLowerCase();
      const replies=getReplies().filter(r=>[r.title,r.body,r.category,r.shortcut].join(' ').toLowerCase().includes(query));
      $('#saved-reply-list').innerHTML=replies.map(r=>`<article class="panel hd-saved-reply"><div class="row-between"><span class="hd-reply-category">${glyph(r.category==='Technical'?'wrench':r.category==='Billing'?'file-invoice':'comment-dots')} ${esc(r.category)}</span><code>${esc(r.shortcut)}</code></div><h2>${esc(r.title)}</h2><p>${esc(r.body)}</p><div class="hd-saved-reply-actions"><button type="button" class="btn td-button td-button--secondary" data-reply-copy="${esc(r.id)}">${glyph('copy')} Copy reply</button><button type="button" class="btn icon-button" data-reply-edit="${esc(r.id)}" aria-label="Edit ${esc(r.title)}">${glyph('pen')}</button></div></article>`).join('');
      $('#saved-reply-count').textContent=`${replies.length} ${replies.length===1?'reply':'replies'} in this view`;
      $('#saved-reply-empty').hidden=replies.length!==0;
    };
    const resetForm=()=>{
      editingId=null;form.reset();feedback(form,'');$('#saved-reply-dialog-title').textContent='Create a saved reply';
      $$('[aria-invalid]',form).forEach(n=>{n.removeAttribute('aria-invalid');n.classList.remove('is-invalid');n.setCustomValidity('');});
      $$('.field-error',form).forEach(n=>n.textContent='');
    };
    $('#reply-new').addEventListener('click',resetForm);
    $('#saved-reply-search').addEventListener('input',render);
    $('#saved-reply-list').addEventListener('click',async event=>{
      const copy=event.target.closest('[data-reply-copy]');
      const edit=event.target.closest('[data-reply-edit]');
      if(copy){
        const reply=getReplies().find(r=>r.id===copy.dataset.replyCopy);if(!reply)return;
        try { await navigator.clipboard.writeText(reply.body); S.toast('Reply copied. Add your personal touch before sending.'); }
        catch {resetForm();editingId=reply.id;$('#saved-title').value=reply.title;$('#saved-category').value=reply.category;$('#saved-shortcut').value=reply.shortcut;$('#saved-body').value=reply.body;$('#saved-reply-dialog-title').textContent='Copy this saved reply';openDialog(dialog);$('#saved-body').focus();$('#saved-body').select();feedback(form,'Clipboard access is unavailable. The reply is selected; use Ctrl+C or your device’s Copy action.');}
      }
      if(edit){const reply=getReplies().find(r=>r.id===edit.dataset.replyEdit);if(!reply)return;resetForm();editingId=reply.id;$('#saved-title').value=reply.title;$('#saved-category').value=reply.category;$('#saved-shortcut').value=reply.shortcut;$('#saved-body').value=reply.body;$('#saved-reply-dialog-title').textContent='Edit saved reply';openDialog(dialog);}
    });
    form.addEventListener('sami:valid',()=>{
      const all=getReplies();
      const shortcut=$('#saved-shortcut').value.trim();
      if(all.some(r=>r.shortcut.toLowerCase()===shortcut.toLowerCase()&&r.id!==editingId)){const input=$('#saved-shortcut');input.setAttribute('aria-invalid','true');input.setAttribute('aria-describedby','saved-shortcut-hint saved-shortcut-error');$('#saved-shortcut-error').textContent='Choose a unique shortcut. This one is already in use.';input.focus();return;}
      const id=editingId||'reply-'+Date.now().toString(36);
      const reply={id,title:$('#saved-title').value.trim(),category:$('#saved-category').value,shortcut,body:$('#saved-body').value.trim()};
      if(S.storage.set('savedReplies',editingId?all.map(r=>r.id===editingId?reply:r):[reply,...all])!==false){dialog.close();render();S.toast('Saved reply updated in this browser.');}
    });
    render();
  }
})();
