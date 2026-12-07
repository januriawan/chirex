(() => {
  'use strict';
  const queue = document.getElementById('overview-ticket-rows');
  if (queue && window.SamiHelpdesk) {
    const escape = window.Sami.escape;
    const tickets = window.SamiHelpdesk.getTickets().filter(ticket=>ticket.status!=='Resolved').slice(0,4);
    queue.innerHTML=tickets.map(t=>`<tr><td><a class="priority-subject" href="ticket-detail.html?id=${Number(t.id)}">${escape(t.subject)}</a><div class="priority-meta"><span>#${Number(t.id)}</span>${escape(t.company)}</div></td><td><span class="row-start"><span class="avatar avatar--lavender avatar--small" aria-hidden="true">${escape(t.initials)}</span><span class="small">${escape(t.customer.split(' ')[0])}</span></span></td><td><span class="priority-label ${t.priority==='Urgent'?'urgent':''}"><i class="fa-solid fa-circle" aria-hidden="true"></i>${escape(t.priority)}</span></td><td><span class="status status--${t.status==='Pending'?'amber':'blue'}">${escape(t.status)}</span></td><td><span class="due-time"><i class="fa-solid fa-clock" aria-hidden="true"></i>${escape(t.sla.replace('Due in ',''))}</span></td></tr>`).join('') || '<tr><td colspan="5">All caught up. No open conversations in this browser.</td></tr>';
    document.getElementById('overview-ticket-count').textContent=`${tickets.length} conversations from your local queue`;
    const all = window.SamiHelpdesk.getTickets();
    document.querySelectorAll('#overview-workload li').forEach(row=>{
      const name=row.querySelector('.workload-person strong').textContent;
      const count=all.filter(t=>t.assignee===name&&t.status!=='Resolved').length;
      row.querySelector('.workload-meter span').textContent=count+(count===1?' ticket':' tickets');
      row.querySelector('.progress-fill').style.setProperty('--progress',Math.min(100,count/12*100)+'%');
    });
  }
  const periods = {
    week:{label:'November 4–10, 2026',dates:['Nov 4','Nov 5','Nov 6','Nov 7','Nov 8','Nov 9','Nov 10'],received:[42,54,49,61,44,58,54],resolved:[38,48,46,54,42,59,51],response:24,resolution:'3h 12m',sla:'94.6%',surveys:126,csat:96},
    previous:{label:'October 28–November 3, 2026',dates:['Oct 28','Oct 29','Oct 30','Oct 31','Nov 1','Nov 2','Nov 3'],received:[40,48,46,52,43,55,50],resolved:[35,44,40,47,39,52,44],response:30,resolution:'3h 48m',sla:'91.2%',surveys:114,csat:93.9}
  };
  const select = document.getElementById('report-period');
  if (!select) return;
  const sum = values => values.reduce((total,value)=>total+value,0);
  function render() {
    const data = periods[select.value], received = sum(data.received), resolved = sum(data.resolved);
    const values = {received,resolved,response:`${data.response}<span class="muted" style="font-size:17px"> min</span>`,csat:`${data.csat}<span class="muted" style="font-size:20px">%</span>`};
    Object.entries(values).forEach(([key,value])=>{ document.querySelector(`[data-report-value="${key}"]`).innerHTML=value; });
    document.querySelectorAll('.metric-trend').forEach((el,i)=>{ el.textContent = select.value === 'previous' ? ['Previous period received','Previous period resolved','Median first response',`From ${data.surveys} responses`][i] : ['8.4% more than previous period','12.3% more than previous period','6 minutes faster this period',`From ${data.surveys} responses`][i]; });
    const chart = document.getElementById('report-bars');
    chart.setAttribute('aria-label',`${data.label}. Received ${received}, resolved ${resolved}. Exact daily totals appear in the table below.`);
    chart.closest('.panel').querySelector('.panel-heading p').textContent=data.label;
    [...chart.children].forEach((pair,i)=>{ pair.children[0].style.setProperty('--height',data.received[i]/80*100+'%'); pair.children[0].title=data.received[i]+' received'; pair.children[1].style.setProperty('--height',data.resolved[i]/80*100+'%'); pair.children[1].title=data.resolved[i]+' resolved'; });
    document.getElementById('resolution-rate').textContent=(resolved/received*100).toFixed(1)+'%';
    document.getElementById('daily-average').textContent=Math.round(received/7);
    document.getElementById('report-response').textContent=data.response+' min';
    document.getElementById('report-resolution').textContent=data.resolution;
    document.getElementById('report-sla').textContent=data.sla;
    document.getElementById('report-surveys').textContent=data.surveys;
    document.getElementById('report-data').innerHTML=data.dates.map((date,i)=>`<tr><td>${date}, 2026</td><td>${data.received[i]}</td><td>${data.resolved[i]}</td><td>${data.received[i]-data.resolved[i]}</td></tr>`).join('');
  }
  select.addEventListener('change',render);
  document.getElementById('export-report').addEventListener('click',()=>{
    const data=periods[select.value];
    const csv=['Date,Received,Resolved,Difference',...data.dates.map((date,i)=>`${date} 2026,${data.received[i]},${data.resolved[i]},${data.received[i]-data.resolved[i]}`),'',`Total,${sum(data.received)},${sum(data.resolved)},${sum(data.received)-sum(data.resolved)}`].join('\r\n');
    window.Sami.download(`tdesk-support-${select.value}.csv`,csv,'text/csv;charset=utf-8');
    window.Sami.toast('Sample report downloaded as CSV.');
  });
})();
