<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title', 'Admin') · Limelight Studio</title>
<link rel="icon" href="/images/favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#1a050b;--side:#14040a;--panel:#24070f;--panel2:#2f0a15;--line:rgba(212,174,92,.22);--gold:#d4ae5c;--gold2:#f0d69a;--ink:#f6ecdf;--mute:#bfa99a;--ok:#5fbf7a;--warn:#e7b549;--bad:#e2715f;--sw:236px}
*{box-sizing:border-box;min-width:0}
body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.55 Jost,"Hind Siliguri",system-ui,sans-serif}
a{color:var(--gold2)}
/* Sidebar */
.side{position:fixed;inset:0 auto 0 0;width:var(--sw);background:var(--side);border-right:1px solid var(--line);display:flex;flex-direction:column;z-index:30;transition:transform .2s ease}
.side .brand{display:flex;align-items:center;gap:10px;padding:18px 18px 16px;text-decoration:none;color:var(--ink);font-weight:600;letter-spacing:.06em;font-size:14px;border-bottom:1px solid var(--line)}
.side .brand img{height:34px}
.side .brand small{display:block;color:var(--mute);font-weight:400;letter-spacing:.02em;font-size:12px}
.side nav{display:grid;gap:2px;padding:14px 10px;flex:1;align-content:start}
.side .sec{color:var(--mute);font-size:11px;letter-spacing:.12em;text-transform:uppercase;padding:12px 12px 6px}
.side nav a{display:flex;align-items:center;gap:11px;padding:10px 12px;border-radius:7px;color:var(--mute);text-decoration:none;font-weight:500}
.side nav a svg{width:18px;height:18px;flex:none;stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.side nav a:hover{background:var(--panel);color:var(--ink)}
.side nav a.on{background:var(--panel2);color:var(--gold2);box-shadow:inset 3px 0 0 var(--gold)}
.side nav a .count{margin-left:auto;background:var(--warn);color:#2a0810;font-size:11.5px;font-weight:700;border-radius:20px;padding:1px 8px}
.side .foot{padding:12px 10px 16px;border-top:1px solid var(--line);display:grid;gap:8px}
.side .who{font-size:12.5px;color:var(--mute);padding:0 4px;overflow-wrap:anywhere}
.mtop{display:none}
.shade{display:none}
.wrap{margin-left:var(--sw)}
main{max-width:1240px;margin:0 auto;padding:28px 28px 60px}
.head{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:12px;margin-bottom:20px}
.head p{margin:4px 0 0;color:var(--mute);font-size:14px}
h1{font-size:26px;margin:0;font-weight:600}
h2{font-size:17px;margin:0 0 12px;font-weight:600}
.card{background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:20px}
.card-h{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:12px}.card-h h2{margin:0}
.grid{display:grid;gap:16px}
.stats{grid-template-columns:repeat(auto-fit,minmax(190px,1fr))}
.stats.six{grid-template-columns:repeat(3,minmax(0,1fr))}
.stat{display:block;text-decoration:none;color:inherit}
.stat span{color:var(--mute);font-size:13px;display:block}
.stat b{display:block;font-size:28px;color:var(--gold2);font-weight:600;line-height:1.25;margin:4px 0 2px}
.stat em{font-style:normal;font-size:12.5px;color:var(--mute)}
.stat.alert{border-color:var(--warn);background:linear-gradient(180deg,rgba(231,181,73,.08),var(--panel))}
.two{grid-template-columns:minmax(0,1.6fr) minmax(0,1fr)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:42px;padding:0 18px;border:1px solid var(--gold);background:var(--gold);color:#2a0810;font:600 14.5px Jost,sans-serif;border-radius:6px;text-decoration:none;cursor:pointer}
.btn.ghost{background:transparent;color:var(--gold2)}
.btn.ok{background:var(--ok);border-color:var(--ok);color:#06210f}
.btn.bad{background:transparent;border-color:var(--bad);color:var(--bad)}
.btn.sm{min-height:34px;padding:0 12px;font-size:13.5px}
.btn:disabled{opacity:.5;cursor:wait}
input,select,textarea{width:100%;font:15px Jost,"Hind Siliguri",sans-serif;color:var(--ink);background:#14040a;border:1px solid var(--line);border-radius:6px;padding:10px 12px;min-height:42px}
textarea{min-height:90px;resize:vertical}
input:focus,select:focus,textarea:focus{outline:2px solid var(--gold);outline-offset:0}
label{display:grid;gap:6px;font-size:13.5px;color:var(--mute)}
.form{display:grid;gap:14px;grid-template-columns:repeat(2,minmax(0,1fr))}
.form .full{grid-column:1/-1}
.check{display:flex;align-items:center;gap:8px;color:var(--ink)}.check input{width:18px;min-height:18px;accent-color:var(--gold)}
table{width:100%;border-collapse:collapse}
th{text-align:left;font-weight:500;color:var(--mute);font-size:13px;padding:10px 12px;border-bottom:1px solid var(--line)}
td{padding:12px;border-bottom:1px solid var(--line);vertical-align:top}
tr:last-child td{border-bottom:0}
tr:hover td{background:rgba(255,255,255,.02)}
.scroll{overflow-x:auto}
.num{text-align:right;font-variant-numeric:tabular-nums}
.badge{display:inline-block;padding:3px 10px;border-radius:30px;font-size:12.5px;font-weight:600;white-space:nowrap}
.b-pending{background:rgba(231,181,73,.16);color:var(--warn)}
.b-approved{background:rgba(95,191,122,.16);color:var(--ok)}
.b-rejected{background:rgba(226,113,95,.16);color:var(--bad)}
.b-unpaid{background:rgba(255,255,255,.07);color:var(--mute)}
.e-new{background:rgba(231,181,73,.16);color:var(--warn)}.e-contacted{background:rgba(120,170,230,.16);color:#9cc3f0}.e-booked{background:rgba(95,191,122,.16);color:var(--ok)}.e-closed{background:rgba(255,255,255,.07);color:var(--mute)}
.seg{display:flex;flex-wrap:wrap;gap:8px}.seg label{display:block;cursor:pointer}.seg input{position:absolute;opacity:0;width:1px;height:1px}
.seg span{display:block;padding:8px 16px;border:1px solid var(--line);border-radius:30px;color:var(--mute);font-size:14px}
.seg input:checked+span{background:var(--gold);border-color:var(--gold);color:#2a0810;font-weight:600}.seg input:focus-visible+span{outline:2px solid var(--gold2);outline-offset:2px}
.muted{color:var(--mute)}.small{font-size:13px}
.flash{padding:12px 16px;border-radius:8px;margin-bottom:16px;border:1px solid}
.flash.ok{background:rgba(95,191,122,.1);border-color:rgba(95,191,122,.4)}
.flash.error{background:rgba(226,113,95,.1);border-color:rgba(226,113,95,.4)}
.tabs{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:14px}
.tabs a{padding:7px 14px;border:1px solid var(--line);border-radius:30px;color:var(--mute);text-decoration:none;font-size:14px}
.tabs a.on{background:var(--gold);border-color:var(--gold);color:#2a0810}
.toolbar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}.toolbar input{flex:1;min-width:200px}.toolbar select{width:auto}
dl.kv{display:grid;grid-template-columns:150px minmax(0,1fr);gap:0;margin:0}
dl.kv dt,dl.kv dd{padding:9px 0;border-bottom:1px solid var(--line);margin:0}
dl.kv dt{color:var(--mute);font-size:13.5px}dl.kv dd{font-weight:500;overflow-wrap:anywhere}
.pager{display:flex;gap:8px;justify-content:center;margin-top:18px}
.bar{height:8px;border-radius:8px;background:rgba(255,255,255,.06);overflow:hidden}.bar i{display:block;height:100%;background:var(--gold);border-radius:8px}
.list{display:grid;gap:14px}.list .row{display:grid;gap:6px}.list .row .top{display:flex;justify-content:space-between;gap:10px;font-size:14px}
.empty{color:var(--mute);padding:6px 0}
/* Confirm modal */
.modal{position:fixed;inset:0;z-index:100;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(8,1,4,.72);backdrop-filter:blur(3px)}
.modal.open{display:flex;animation:mfade .15s ease}
.modal .box{width:min(460px,100%);background:var(--panel);border:1px solid var(--line);border-radius:14px;padding:24px;box-shadow:0 24px 60px rgba(0,0,0,.5);animation:mpop .18s ease}
.modal .ico{width:46px;height:46px;border-radius:50%;display:grid;place-items:center;margin-bottom:14px;background:rgba(212,174,92,.14);color:var(--gold2)}
.modal .ico svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.modal.ok .ico{background:rgba(95,191,122,.15);color:var(--ok)}.modal.bad .ico{background:rgba(226,113,95,.15);color:var(--bad)}
.modal h3{margin:0 0 8px;font-size:19px;font-weight:600}
.modal p{margin:0 0 22px;color:var(--mute);font-size:14.5px;overflow-wrap:anywhere}
.modal .acts{display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap}
.modal.bad .go{background:var(--bad);border-color:var(--bad);color:#2a0810}
.modal.ok .go{background:var(--ok);border-color:var(--ok);color:#06210f}
@keyframes mfade{from{opacity:0}}@keyframes mpop{from{opacity:0;transform:translateY(8px) scale(.98)}}
@media(max-width:560px){.modal .acts .btn{flex:1}}
@media(max-width:1000px){.two{grid-template-columns:1fr}.stats.six{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.stats{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px}.stat{padding:14px}.stat b{font-size:22px}.stat em{font-size:12px}}
@media(max-width:860px){
 .side{transform:translateX(-100%)}body.nav-open .side{transform:none}
 body.nav-open .shade{display:block;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:20}
 .wrap{margin-left:0}
 .mtop{display:flex;align-items:center;gap:12px;position:sticky;top:0;z-index:15;height:58px;padding:0 14px;background:rgba(20,4,10,.95);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
 .mtop button{background:none;border:1px solid var(--line);color:var(--ink);border-radius:6px;width:40px;height:40px;display:grid;place-items:center;cursor:pointer}
 .mtop img{height:30px}.mtop b{font-size:14px;letter-spacing:.06em}
 main{padding:20px 14px 50px}
}
@media(max-width:760px){.form{grid-template-columns:1fr}dl.kv{grid-template-columns:1fr}dl.kv dt{border:0;padding-bottom:0}
 .stack thead{display:none}.stack tr{display:block;border-bottom:1px solid var(--line);padding:12px 0}.stack tr:last-child{border-bottom:0}.stack td{display:grid;grid-template-columns:84px minmax(0,1fr);gap:0 12px;border:0;padding:4px 0}.stack td::before{content:attr(data-l);color:var(--mute);font-size:13px;grid-row:1/span 3;padding-top:2px}.stack td>*{grid-column:2}.stack td.num{text-align:left}}
</style>
</head>
<body>
@auth
@php($pendingCount = \App\Models\Order::where('status', 'pending')->count())
@php($newEnquiries = \App\Models\Enquiry::where('status', 'new')->count())
<aside class="side" id="side">
 <a class="brand" href="{{ route('admin.dashboard') }}"><img src="/images/logo-mark.png" alt=""><span>LIMELIGHT<small>Admin panel</small></span></a>
 <nav>
  <div class="sec">Main</div>
  <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>Overview</a>
  <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'on' : '' }}"><svg viewBox="0 0 24 24"><path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>Orders @if($pendingCount)<span class="count" title="Pending orders">{{ $pendingCount }}</span>@endif</a>
  <a href="{{ route('admin.enquiries.index') }}" class="{{ request()->routeIs('admin.enquiries.*') ? 'on' : '' }}"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4M8 14h3M8 17h6"/></svg>Enquiries @if($newEnquiries)<span class="count" title="New enquiries">{{ $newEnquiries }}</span>@endif</a>
  <div class="sec">Store</div>
  <a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'on' : '' }}"><svg viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8M12 13v8"/></svg>Packages</a>
  <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'on' : '' }}"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg>Settings</a>
  <div class="sec">Website</div>
  <a href="{{ route('presets') }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24"><path d="M14 3h7v7M10 14L21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/></svg>View presets page</a>
 </nav>
 <div class="foot">
  <div class="who">Signed in as<br>{{ auth()->user()->email }}</div>
  <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn ghost sm" style="width:100%">Log out</button></form>
 </div>
</aside>
<div class="shade" onclick="document.body.classList.remove('nav-open')"></div>
@endauth
<div class="@auth wrap @endauth">
 @auth
 <div class="mtop">
  <button type="button" aria-label="Open menu" onclick="document.body.classList.toggle('nav-open')"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
  <img src="/images/logo-mark.png" alt=""><b>LIMELIGHT ADMIN</b>
 </div>
 @endauth
 <main>
  @if(session('ok'))<div class="flash ok">{{ session('ok') }}</div>@endif
  @if(session('error'))<div class="flash error">{{ session('error') }}</div>@endif
  @if($errors->any())<div class="flash error">{{ $errors->first() }}</div>@endif
  @yield('content')
 </main>
</div>
<div class="modal" id="cm" role="dialog" aria-modal="true" aria-labelledby="cm-t" aria-describedby="cm-m">
 <div class="box">
  <div class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg></div>
  <h3 id="cm-t">Are you sure?</h3>
  <p id="cm-m"></p>
  <div class="acts"><button type="button" class="btn ghost" data-cm="no">Cancel</button><button type="button" class="btn go" data-cm="yes">Confirm</button></div>
 </div>
</div>
<script>
// Risky forms (data-confirm) ask in a modal first. Submit buttons are disabled once sent so an approve/reject can't go twice.
(()=>{const m=document.getElementById('cm'),t=document.getElementById('cm-t'),msg=document.getElementById('cm-m'),yes=m.querySelector('[data-cm=yes]'),no=m.querySelector('[data-cm=no]');let pending=null,last=null;
const close=()=>{m.classList.remove('open','ok','bad');pending=null;last&&last.focus();};
const lock=f=>f.querySelectorAll('button[type=submit],button:not([type])').forEach(b=>{b.disabled=true;});
document.addEventListener('submit',e=>{const f=e.target;if(f.dataset.confirm&&f.dataset.confirmed!=='1'){e.preventDefault();pending=f;last=document.activeElement;
 t.textContent=f.dataset.confirmTitle||'Are you sure?';msg.textContent=f.dataset.confirm;yes.textContent=f.dataset.confirmOk||'Confirm';
 if(f.dataset.confirmTone)m.classList.add(f.dataset.confirmTone);m.classList.add('open');setTimeout(()=>no.focus(),30);return;}
 lock(f);});
yes.addEventListener('click',()=>{const f=pending;if(!f)return;f.dataset.confirmed='1';yes.disabled=true;yes.textContent='Working…';
 if(f.reportValidity&&!f.reportValidity()){f.dataset.confirmed='';yes.disabled=false;close();return;}lock(f);f.submit();});
no.addEventListener('click',close);m.addEventListener('click',e=>{if(e.target===m)close();});
document.addEventListener('keydown',e=>{if(!m.classList.contains('open'))return;if(e.key==='Escape')close();
 if(e.key==='Tab'){const a=[no,yes];const i=a.indexOf(document.activeElement);e.preventDefault();a[(i+(e.shiftKey?-1:1)+2)%2].focus();}});})();
</script>
</body>
</html>
