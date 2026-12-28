<!DOCTYPE html>
<html lang="en">
<head>
<!-- Google Tag Manager -->
@if(config('services.tracking'))
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-M9GHXBDG');</script>
@else
<meta name="robots" content="noindex,nofollow">
@endif
<!-- End Google Tag Manager -->
<meta charset="utf-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Limelight Studio</title>
<link rel="icon" href="images/favicon.png">
<meta name="description" content="Wedding photography & cinematography studio in Baridhara DOHS, Dhaka. Timeless bridal, holud and wedding photos and cinematic films. Packages from 7,999 Tk, plus Lightroom presets.">
<link rel="canonical" href="https://limelightstudio.studio/">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Limelight Studio">
<meta property="og:title" content="Limelight Studio — Wedding Photography &amp; Cinematography, Dhaka">
<meta property="og:description" content="Wedding photography & cinematography studio in Baridhara DOHS, Dhaka. Timeless bridal, holud and wedding photos and cinematic films. Packages from 7,999 Tk, plus Lightroom presets.">
<meta property="og:url" content="https://limelightstudio.studio/">
<meta property="og:image" content="https://limelightstudio.studio/images/og-cover.jpg">
<meta property="og:image:secure_url" content="https://limelightstudio.studio/images/og-cover.jpg">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Limelight Studio — Stories of Love, captured beautifully: a couple at sunset beside a mosque dome">
<meta property="og:locale" content="en_US">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Limelight Studio — Wedding Photography &amp; Cinematography, Dhaka">
<meta name="twitter:description" content="Wedding photography & cinematography studio in Baridhara DOHS, Dhaka. Timeless bridal, holud and wedding photos and cinematic films. Packages from 7,999 Tk, plus Lightroom presets.">
<meta name="twitter:image" content="https://limelightstudio.studio/images/og-cover.jpg">
<meta name="theme-color" content="#24070f">
<link rel="apple-touch-icon" href="images/favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Jost:wght@300;400;500&family=Hind+Siliguri:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{color-scheme:dark;--bg:#24070f;--bg2:#3a0d19;--deep:#160409;--gold:#d4ae5c;--gold2:#f0d69a;--ink:#f6ecdf;--mute:#cdb9a8;--line:rgba(212,174,92,.28)}
*{box-sizing:border-box;min-width:0}
html{scroll-behavior:smooth;scroll-padding-top:72px}
body{margin:0;background:var(--bg);color:var(--ink);font:300 16.5px/1.65 Jost,system-ui,sans-serif;overflow-x:clip}
h1,h2,h3{font-family:"Cormorant Garamond",Georgia,serif;font-weight:600;line-height:1.05;margin:0;color:var(--ink)}
h2{font-size:clamp(34px,4.6vw,52px)}
a{color:var(--gold2)}img{display:block;max-width:100%}
.wrap{max-width:1240px;margin:0 auto;padding:0 clamp(16px,4vw,40px)}
section{padding:clamp(64px,9vw,120px) 0}
.kick{font:italic 500 21px "Cormorant Garamond",serif;color:var(--gold);margin:0 0 10px}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 26px;border:1px solid var(--gold);background:var(--gold);color:#2a0810;font:500 15px Jost,sans-serif;text-decoration:none;border-radius:2px;cursor:pointer;transition:.25s}
.btn:hover{background:var(--gold2);border-color:var(--gold2)}.btn.ghost{background:transparent;color:var(--gold2)}.btn.ghost:hover{background:rgba(212,174,92,.12)}
:focus-visible{outline:2px solid var(--gold2);outline-offset:3px}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}html{scroll-behavior:auto}}
</style>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
@if(config('services.tracking'))<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M9GHXBDG" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
<!-- End Google Tag Manager (noscript) -->

<style>
nav{position:sticky;top:0;z-index:20;background:rgba(36,7,15,.86);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
nav .wrap{display:flex;align-items:center;gap:24px;height:68px}
.logo{display:flex;align-items:center;gap:10px;text-decoration:none;color:var(--ink)}
.logo img{height:44px;width:auto}
.logo b{font:600 22px/1 "Cormorant Garamond",serif;letter-spacing:.06em}
.logo small{display:block;font:400 10px Jost,sans-serif;letter-spacing:.42em;color:var(--gold);margin-top:3px}
.links{display:flex;gap:26px;margin-left:auto}
.links a{color:var(--mute);text-decoration:none;font-size:15px}.links a:hover{color:var(--gold2)}
nav .btn{min-height:42px;padding:0 18px}
#menu{display:none;margin-left:auto;background:none;border:1px solid var(--line);color:var(--ink);width:44px;height:44px;border-radius:2px;font-size:20px;cursor:pointer}
@media(max-width:880px){.links{display:none;position:absolute;top:68px;left:0;right:0;flex-direction:column;gap:0;background:var(--deep);border-bottom:1px solid var(--line)}.links.open{display:flex}.links a{padding:14px 24px;border-top:1px solid var(--line)}#menu{display:block}nav .btn{display:none}}
</style>
<nav>
 <div class="wrap">
  <a class="logo" href="#top" aria-label="Limelight Studio home">
   <img src="images/logo-mark.png" alt="" width="34" height="44">
   <span><b>LIMELIGHT</b><small>STUDIO</small></span>
  </a>
  <div class="links" id="links">
   <a href="#work">Portfolio</a><a href="#services">Services</a><a href="#packages">Packages</a><a href="presets.html">Presets</a><a href="#about">Studio</a><a href="#contact">Contact</a>
  </div>
  <a class="btn" href="#contact">Book a date</a>
  <button id="menu" aria-label="Open menu" aria-expanded="false">☰</button>
 </div>
</nav>

<style>
.hero{position:relative;padding:clamp(40px,6vw,80px) 0 clamp(56px,7vw,96px);background:radial-gradient(ellipse at 75% 30%,#5a1424 0,transparent 60%),var(--bg)}
.hero .wrap{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:clamp(28px,5vw,72px);align-items:center}
.hero h1{font-size:clamp(44px,6.4vw,84px);font-weight:500}
.hero h1 em{color:var(--gold2)}
.hero p.lead{font-size:18px;color:var(--mute);max-width:30em;margin:22px 0 32px}
.cta{display:flex;flex-wrap:wrap;gap:12px}
.facts{display:flex;flex-wrap:wrap;gap:clamp(20px,4vw,44px);margin-top:44px;padding-top:26px;border-top:1px solid var(--line)}
.facts b{display:block;font:600 34px/1 "Cormorant Garamond",serif;color:var(--gold2)}
.facts span{font-size:14px;color:var(--mute)}
.stack{display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:start}
.stack figure{margin:0;position:relative;overflow:hidden;border:1px solid var(--line)}
.stack img{width:100%;aspect-ratio:2/3;object-fit:cover;animation:zoom 14s ease-out both}
.stack figure:nth-child(2){margin-top:72px}
.stack figure::after{content:"";position:absolute;inset:10px;border:1px solid rgba(240,214,154,.45);pointer-events:none}
@keyframes zoom{from{transform:scale(1.08)}to{transform:scale(1)}}
@media(max-width:820px){.hero .wrap{grid-template-columns:1fr}.stack{order:-1}.stack figure:nth-child(2){margin-top:40px}}
</style>
<header class="hero" id="top">
 <div class="wrap">
  <div>
   <p class="kick">Wedding photography &amp; cinematography · Dhaka</p>
   <h1>We don’t just capture weddings. We <em>immortalize</em> them.</h1>
   <p class="lead">Timeless, elegant images and cinematic films of your holud, wedding and reception — crafted by Limelight Studio for couples who understand the art of leaving an impression.</p>
   <div class="cta"><a class="btn" href="#packages">View packages</a><a class="btn ghost" href="#work">See our work</a></div>
   <div class="facts">
    <div><b>14K+</b><span>Facebook followers</span></div>
    <div><b>88%</b><span>recommend us (18 reviews)</span></div>
    <div><b>7,999 Tk</b><span>packages from</span></div>
   </div>
  </div>
  <div class="stack">
   <figure><img src="images/g8.jpg" alt="Bride in an orange lehenga under a lit floral arch" fetchpriority="high"></figure>
   <figure><img src="images/g10.jpg" alt="Bride in red framed by swirling light, a creative long-exposure portrait"></figure>
  </div>
 </div>
</header>

<style>
.quote{background:var(--deep);text-align:center;border-block:1px solid var(--line)}
.quote blockquote{margin:0 auto;max-width:900px;font:italic 500 clamp(24px,3.2vw,38px)/1.3 "Cormorant Garamond",serif;color:var(--ink)}
.quote cite{display:block;margin-top:20px;font:400 14px Jost,sans-serif;color:var(--gold);font-style:normal}
</style>
<section class="quote">
 <div class="wrap">
  <blockquote>“Our work isn’t for everyone. It’s for those who understand the art of leaving an impression.”</blockquote>
  <cite>— Limelight Studio</cite>
 </div>
</section>

<style>
.head{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:20px;margin-bottom:36px}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chips button{min-height:44px;padding:0 18px;background:transparent;border:1px solid var(--line);color:var(--mute);font:400 15px Jost,sans-serif;border-radius:40px;cursor:pointer}
.chips button[aria-pressed=true]{background:var(--gold);border-color:var(--gold);color:#2a0810}
.grid{columns:3 280px;column-gap:16px}
.grid button{display:block;width:100%;margin:0 0 16px;padding:0;border:0;background:none;cursor:zoom-in;position:relative;overflow:hidden;break-inside:avoid}
.grid img{width:100%;transition:transform .6s}
.grid button:hover img{transform:scale(1.04)}
.grid span{position:absolute;left:0;right:0;bottom:0;padding:28px 16px 14px;background:linear-gradient(transparent,rgba(22,4,9,.85));color:var(--ink);font:italic 500 20px "Cormorant Garamond",serif;text-align:left;opacity:0;transition:.3s}
.grid button:hover span,.grid button:focus-visible span{opacity:1}
.more{margin-top:28px;color:var(--mute)}
#box{border:0;padding:0;background:transparent;max-width:min(94vw,1100px);max-height:94vh}
#box::backdrop{background:rgba(10,2,5,.92)}
#box img{max-height:86vh;width:auto;margin:auto}
#box p{display:flex;justify-content:space-between;align-items:center;gap:12px;margin:10px 0 0;color:var(--ink);font:italic 500 20px "Cormorant Garamond",serif}
#box .nav{display:flex;gap:8px}
#box .nav button{width:44px;height:44px;border:1px solid var(--line);background:rgba(36,7,15,.8);color:var(--gold2);font-size:18px;cursor:pointer;border-radius:2px}
</style>
<section id="work">
 <div class="wrap">
  <div class="head">
   <div><p class="kick">Portfolio</p><h2>Moments, made timeless</h2></div>
   <div class="chips" id="chips"></div>
  </div>
  <div class="grid" id="grid"></div>
  <p class="more">More stories, reels and full films on our <a href="https://www.facebook.com/limelightsk">Facebook page</a>.</p>
 </div>
 <dialog id="box" aria-label="Photo viewer">
  <img id="boxImg" alt="">
  <p><span id="boxCap"></span><span class="nav"><button id="prev" aria-label="Previous photo">‹</button><button id="next" aria-label="Next photo">›</button><button id="close" aria-label="Close">✕</button></span></p>
 </dialog>
</section>

<style>
#services{background:var(--bg2)}
.svc{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:1px;background:var(--line);border:1px solid var(--line);margin-top:40px}
.svc div{background:var(--bg2);padding:32px 28px}
.svc svg{width:38px;height:38px;stroke:var(--gold);fill:none;stroke-width:1.4;margin-bottom:18px}
.svc h3{font-size:27px;margin-bottom:10px}
.svc p{margin:0;color:var(--mute);font-size:15.5px}
</style>
<section id="services">
 <div class="wrap">
  <p class="kick">What we do</p>
  <h2>Every ritual, beautifully told</h2>
  <div class="svc" id="svc"></div>
 </div>
</section>

<style>
.pk{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px;margin-top:40px}
.card{position:relative;display:flex;flex-direction:column;padding:34px 28px 28px;background:linear-gradient(180deg,#3d0e1b,#2a0912);border:1px solid var(--line)}
.card.star{border-color:var(--gold);box-shadow:0 0 0 1px var(--gold) inset}
.card .tag{position:absolute;top:-13px;left:28px;background:var(--gold);color:#2a0810;font:500 12.5px Jost,sans-serif;padding:4px 12px;border-radius:30px}
.card h3{font-size:30px}
.price{font:600 40px/1 "Cormorant Garamond",serif;color:var(--gold2);margin:16px 0 6px}
.price small{font:400 15px Jost,sans-serif;color:var(--mute)}
.team{color:var(--mute);font-size:15px;margin:0 0 18px;padding-bottom:18px;border-bottom:1px solid var(--line)}
.card ul{list-style:none;margin:0 0 26px;padding:0;flex:1}
.card li{padding:6px 0 6px 26px;position:relative;font-size:15.5px}
.card li::before{content:"";position:absolute;left:2px;top:15px;width:10px;height:6px;border-left:1.5px solid var(--gold);border-bottom:1.5px solid var(--gold);transform:rotate(-45deg)}
.card .btn{width:100%}
.note{margin-top:22px;color:var(--mute);font-size:14.5px}
</style>
<section id="packages">
 <div class="wrap">
  <p class="kick">Packages</p>
  <h2>Choose your coverage</h2>
  <div class="pk" id="pk"></div>
  <p class="note">Prices as listed on our page. Need something different — multiple events, extra hours or destination coverage? Ask us for a custom quote.</p>
 </div>
</section>

<style>
.tz{background:linear-gradient(90deg,#3a0d19,#24070f);border-block:1px solid var(--line);padding:clamp(48px,6vw,72px) 0;font-family:"Hind Siliguri",Jost,sans-serif}
.tz .wrap{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:24px}
.tz h2{font-family:"Hind Siliguri",serif;font-size:clamp(26px,3.2vw,38px);line-height:1.25}
.tz p{margin:8px 0 0;color:var(--mute);max-width:40em}
</style>
<section class="tz" lang="bn">
 <div class="wrap">
  <div><p class="kick">Lightroom Presets</p><h2>আমাদের ওয়েডিং কালার, এখন আপনার ছবিতে</h2><p>Limelight Studio-র নিজস্ব কালার গ্রেডিং প্রিসেট — Lightroom Mobile ও Desktop-এর জন্য।</p></div>
  <a class="btn" href="presets.html">প্রিসেট দেখুন</a>
 </div>
</section>
<style>
#about{background:var(--deep);border-block:1px solid var(--line)}
.ab{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:clamp(28px,5vw,72px);align-items:center}
.ab img{width:100%;aspect-ratio:3/2;object-fit:cover;border:1px solid var(--line)}
.ab p{color:var(--mute);margin:18px 0 0}
.steps{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;margin-top:clamp(48px,6vw,80px)}
.steps div{border-top:1px solid var(--gold);padding-top:18px}
.steps b{font:600 24px "Cormorant Garamond",serif;color:var(--gold2)}
.steps p{margin:6px 0 0;color:var(--mute);font-size:15px}
@media(max-width:820px){.ab{grid-template-columns:1fr}}
</style>
<section id="about">
 <div class="wrap">
  <div class="ab">
   <img src="images/w3.jpg" alt="Couple at their holud, the bride seated and the groom beside her" loading="lazy">
   <div>
    <p class="kick">The studio</p>
    <h2>Elegance in every frame</h2>
    <p>Limelight Studio is a wedding photography and cinematography team based in Baridhara DOHS, Dhaka. From the colour of a gaye holud to the quiet moment before the bride walks in, we photograph and film the day as it truly felt — then finish every image with care.</p>
    <p>Our core photographers and cinematographers work together on the day, so your photos and your film tell one story.</p>
   </div>
  </div>
  <div class="steps" id="steps"></div>
 </div>
</section>

<style>
.ct{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(28px,5vw,64px)}
.info{list-style:none;margin:28px 0 0;padding:0}
.info li{display:grid;grid-template-columns:110px minmax(0,1fr);gap:12px;padding:14px 0;border-bottom:1px solid var(--line)}
.info span{color:var(--gold);font-size:14px}
.info a,.info div{color:var(--ink);text-decoration:none;overflow-wrap:anywhere}
.info a:hover{color:var(--gold2)}
form{background:var(--bg2);border:1px solid var(--line);padding:clamp(22px,3vw,36px);display:grid;grid-template-columns:1fr 1fr;gap:16px}
form label{display:grid;gap:6px;font-size:14px;color:var(--mute)}
form .full{grid-column:1/-1}
input,select,textarea{font:400 16px Jost,sans-serif;color:var(--ink);background:var(--deep);border:1px solid var(--line);border-radius:2px;padding:12px 14px;min-height:48px;width:100%}
textarea{min-height:110px;resize:vertical}
input:focus,select:focus,textarea:focus{outline:2px solid var(--gold);outline-offset:0}
.berr{margin:0;color:#ffb4a8;font-size:14.5px}.berr:empty{display:none}
.okbox{width:min(92vw,480px);max-height:90vh;overflow:auto;border:1px solid var(--gold);background:var(--bg);color:var(--ink);padding:30px 26px 24px;border-radius:6px;text-align:center}
.okbox::backdrop{background:rgba(10,2,5,.8)}
.okic{width:60px;height:60px;margin:0 auto 14px;border-radius:50%;background:rgba(212,174,92,.16);border:1px solid var(--gold);display:grid;place-items:center}
.okic svg{width:30px;height:30px;fill:none;stroke:var(--gold2);stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round}
.okbox h3{font-size:30px;margin:0 0 8px;color:var(--gold2)}
.oksub{color:var(--mute);margin:0 0 18px;font-size:15.5px}
.okbox dl{margin:0 0 16px;text-align:left;border:1px solid var(--line);background:var(--deep)}
.okbox dl div{display:flex;justify-content:space-between;gap:14px;padding:10px 14px;border-top:1px solid var(--line)}
.okbox dl div:first-child{border-top:0}
.okbox dt{color:var(--mute);font-size:14px;flex:none}
.okbox dd{margin:0;font-weight:500;text-align:right;overflow-wrap:anywhere}
.okbox dd.id{color:var(--gold2);font-weight:600;letter-spacing:.03em}
.oknote{font-size:14px;color:var(--mute);margin:0 0 18px;text-align:left}
.okbtns .btn{width:100%}
@media(max-width:820px){.ct{grid-template-columns:1fr}}
@media(max-width:520px){form{grid-template-columns:1fr}.info li{grid-template-columns:1fr;gap:2px}}
</style>
<section id="contact">
 <div class="wrap ct">
  <div>
   <p class="kick">Book your date</p>
   <h2>Let’s talk about your wedding</h2>
   <ul class="info">
    <li><span>Studio</span><div>Habiba Bhaban, House 510, Road 09, Baridhara DOHS, Dhaka</div></li>
    <li><span>Phone</span><div><a href="tel:+8801835951645">+880 1835-951645</a><br><a href="tel:+8801841250957">+880 1841-250957</a></div></li>
    <li><span>Email</span><a href="mailto:limelightstudioofficial@gmail.com">limelightstudioofficial@gmail.com</a></li>
    <li><span>Facebook</span><a href="https://www.facebook.com/limelightsk">facebook.com/limelightsk</a></li>
    <li><span>Instagram</span><a href="https://www.instagram.com/limelightstudioofficial">@limelightstudioofficial</a></li>
   </ul>
  </div>
  <form id="book">
   <label>Your name<input id="fName" required autocomplete="name"></label>
   <label>Phone<input id="fPhone" type="tel" required autocomplete="tel"></label>
   <label class="full">Email <span style="opacity:.7">(optional)</span><input id="fEmail" type="email" autocomplete="email"></label>
   <label>Event date<input id="fDate" type="date"></label>
   <label>Package<select id="fPkg"></select></label>
   <label class="full">Venue &amp; events (holud, wedding, reception…)<textarea id="fMsg"></textarea></label>
   <input id="fWeb" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px">
   <p class="berr full" id="bErr" role="alert"></p>
   <button class="btn full" type="submit" id="bSubmit">Send booking request</button>
  </form>
  <dialog class="okbox" id="bOk" aria-labelledby="bOkT">
   <div class="okic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
   <h3 id="bOkT">Booking request sent!</h3>
   <p class="oksub">Thank you! Our team will call you soon to talk about your day and confirm the date.</p>
   <dl id="bOkList"></dl>
   <p class="oknote">Need to talk sooner? Call <a href="tel:+8801835951645">01835-951645</a> or message us on <a href="https://www.facebook.com/limelightsk">Facebook</a>.</p>
   <div class="okbtns"><button type="button" class="btn" id="bOkClose">Done</button></div>
  </dialog>
 </div>
</section>

<style>
footer{background:var(--deep);border-top:1px solid var(--line);padding:36px 0;color:var(--mute);font-size:14px}
footer .wrap{display:flex;flex-wrap:wrap;justify-content:space-between;gap:16px;align-items:center}
</style>
<footer>
 <div class="wrap">
  <a href="#top" aria-label="Limelight Studio home"><img src="images/logo.png" alt="Limelight Studio" width="105" height="125" style="height:125px;width:auto"></a>
  <span>© <span id="yr"></span> Limelight Studio · Baridhara DOHS, Dhaka</span>
 </div>
</footer>

<script>
{
const photos=[
 {s:'g0',t:'Bridal',c:'The bride, in bloom'},
 {s:'w1',t:'Celebrations',c:'Holud night energy'},
 {s:'g2',t:'Couples',c:'Playful at the holud'},
 {s:'g6',t:'Bridal',c:'Laughter, in black & white'},
 {s:'g9',t:'Bridal',c:'A quiet, golden moment'},
 {s:'w3',t:'Couples',c:'A glance that says everything'},
 {s:'g4',t:'Bridal',c:'Flowers in her hair'},
 {s:'g10',t:'Bridal',c:'Painted with light'},
 {s:'g8',t:'Bridal',c:'Under the arch'}
];
const cats=['All','Bridal','Couples','Celebrations'];
let cur='All',shown=[],idx=0;
const $=id=>document.getElementById(id);
$('chips').innerHTML=cats.map(c=>`<button type="button" aria-pressed="${c===cur}" data-c="${c}">${c}</button>`).join('');
function draw(){
 shown=photos.filter(p=>cur==='All'||p.t===cur);
 $('grid').innerHTML=shown.map((p,i)=>`<button type="button" data-i="${i}" aria-label="Open photo: ${p.c}"><img src="images/${p.s}.jpg" alt="${p.c}" loading="lazy"><span>${p.c}</span></button>`).join('');
}
draw();
$('chips').addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;cur=b.dataset.c;[...$('chips').children].forEach(x=>x.setAttribute('aria-pressed',x===b));draw();});
const box=$('box');
function open(i){idx=(i+shown.length)%shown.length;const p=shown[idx];$('boxImg').src=`images/${p.s}.jpg`;$('boxImg').alt=p.c;$('boxCap').textContent=p.c;if(!box.open)box.showModal();}
$('grid').addEventListener('click',e=>{const b=e.target.closest('button');if(b)open(+b.dataset.i);});
$('prev').onclick=()=>open(idx-1);$('next').onclick=()=>open(idx+1);$('close').onclick=()=>box.close();
box.addEventListener('click',e=>{if(e.target===box)box.close();});
box.addEventListener('keydown',e=>{if(e.key==='ArrowLeft')open(idx-1);if(e.key==='ArrowRight')open(idx+1);});

const ic={
 cam:'<svg viewBox="0 0 40 40"><rect x="4" y="11" width="32" height="22" rx="2"/><circle cx="20" cy="22" r="7"/><path d="M14 11l3-5h6l3 5"/></svg>',
 film:'<svg viewBox="0 0 40 40"><rect x="4" y="10" width="24" height="20" rx="2"/><path d="M28 17l8-5v16l-8-5"/></svg>',
 ring:'<svg viewBox="0 0 40 40"><circle cx="20" cy="25" r="10"/><path d="M15 9l5-5 5 5-5 6z"/></svg>',
 book:'<svg viewBox="0 0 40 40"><path d="M6 8h12a4 4 0 0 1 4 4v22a3 3 0 0 0-3-3H6zM34 8H24v26a3 3 0 0 1 3-3h7z"/></svg>'
};
const svc=[
 [ic.cam,'Wedding photography','Candid and portrait coverage of your wedding day, with every chosen frame professionally edited.'],
 [ic.film,'Cinematography','A cinematic trailer and a full-length movie of your day, shot by our core cinematographers.'],
 [ic.ring,'Holud & bridal portraits','Colourful gaye holud stories and styled bridal portraits that show every detail of your look.'],
 [ic.book,'Prints & albums','Premium albums, 4R and large 10L prints, and a pendrive of your final images.']
];
$('svc').innerHTML=svc.map(s=>`<div>${s[0]}<h3>${s[1]}</h3><p>${s[2]}</p></div>`).join('');

const pk=[
 {n:'Core Photography',p:'7,999',team:'1 core photographer',f:['5 hour photoshoot','All raw photos delivered','Maximum edited photos']},
 {n:'Core 1',p:'17,999',team:'1 core photographer · 1 core cinematographer',f:['Maximum edited photos','Cinematic trailer video','Full-length movie video']},
 {n:'Core 2',p:'27,999',team:'2 core photographers · 1 core cinematographer',f:['Maximum edited photos','Cinematic trailer video','Full-length movie video'],star:1},
 {n:'Core 3',p:'33,000',team:'2 core photographers · 2 core cinematographers',f:['Unlimited edited photos','200 printed photos (4R)','2 big photos (10L)','1 big premium album','Cinematic trailer video','Full-length movie video','1 pendrive']}
];
$('pk').innerHTML=pk.map(k=>`<div class="card${k.star?' star':''}">${k.star?'<span class="tag">Most chosen</span>':''}<h3>${k.n}</h3><div class="price">${k.p} <small>Tk</small></div><p class="team">${k.team}</p><ul>${k.f.map(x=>`<li>${x}</li>`).join('')}</ul><a class="btn${k.star?'':' ghost'}" href="#contact" data-pk="${k.n}">Book ${k.n}</a></div>`).join('');
$('fPkg').innerHTML=['Not sure yet',...pk.map(k=>`${k.n} — ${k.p} Tk`),'Custom quote'].map(x=>`<option>${x}</option>`).join('');
$('pk').addEventListener('click',e=>{const a=e.target.closest('[data-pk]');if(!a)return;const o=[...$('fPkg').options].find(o=>o.text.startsWith(a.dataset.pk+' '));if(o)$('fPkg').value=o.value;});
const st=[['Enquire','Tell us your date, venue and events.'],['Plan','We confirm the package and the team for your day.'],['Capture','Photographers and cinematographers cover every moment.'],['Deliver','Edited photos, trailer, full film and prints arrive.']];
$('steps').innerHTML=st.map(s=>`<div><b>${s[0]}</b><p>${s[1]}</p></div>`).join('');

const CSRF=document.querySelector('meta[name=csrf-token]').content;
$('book').addEventListener('submit',async e=>{
 e.preventDefault();
 const val=id=>$(id).value.trim(),err=m=>{$('bErr').innerHTML=m;};
 const phn=val('fPhone').replace(/[\s-]/g,'').replace(/^\+?880/,'0');
 if(val('fName').length<2)return err('Please enter your name.');
 if(!/^01\d{9}$/.test(phn))return err('Please enter a valid Bangladeshi mobile number (01XXXXXXXXX).');
 if(val('fEmail')&&!/^\S+@\S+\.\S+$/.test(val('fEmail')))return err('Please enter a valid email, or leave it empty.');
 const btn=$('bSubmit');btn.disabled=true;btn.textContent='Sending…';err('');
 const data={type:'booking',name:val('fName'),phone:phn,email:val('fEmail'),date:$('fDate').value,pkg:$('fPkg').value,msg:val('fMsg'),website:$('fWeb').value};
 try{
  const r=await fetch('{{ route('booking.store') }}',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify(data)});
  if(r.status===419)throw new Error('Please refresh the page and try again.');
  if(r.status===429)throw new Error('Too many tries — please wait a minute and try again.');
  const j=await r.json();if(!j.ok)throw new Error(j.error||'');
  const nm=data.name.split(/\s+/);
  const ud={phone_number:'+880'+phn.slice(1),address:{first_name:nm[0]||'',last_name:nm.slice(1).join(' ')}};
  if(data.email)ud.email=data.email.toLowerCase();
  (window.dataLayer=window.dataLayer||[]).push({event:'Lead',form_name:'book_a_date',lead_id:j.bookingId,booking_date:data.date||'',booking_package:data.pkg,booking_details:data.msg,user_data:ud});
  $('bOkList').innerHTML='';
  [['Booking ID',j.bookingId,'id'],['Name',data.name],['Phone',phn],['Event date',data.date||'Not fixed yet'],['Package',data.pkg]].concat(data.email?[['Email',data.email]]:[]).forEach(([k,v,c])=>{const d=document.createElement('div'),t=document.createElement('dt'),dd=document.createElement('dd');t.textContent=k;dd.textContent=v;if(c)dd.className=c;d.append(t,dd);$('bOkList').append(d);});
  $('bOk').showModal();$('book').reset();
 }catch(x){
  const wa='https://wa.me/8801835951645?text='+encodeURIComponent(`Hello Limelight Studio,\nName: ${data.name}\nPhone: ${phn}\nEvent date: ${data.date||'Not fixed yet'}\nPackage: ${data.pkg}\nDetails: ${data.msg||'—'}`);
  err((x.message?x.message.replace(/[<>&]/g,''):'Could not send right now.')+` You can also <a href="${wa}">send it on WhatsApp</a>.`);
 }
 btn.disabled=false;btn.textContent='Send booking request';
});
$('bOkClose').addEventListener('click',()=>$('bOk').close());
$('bOk').addEventListener('click',e=>{if(e.target===$('bOk'))$('bOk').close();});
$('menu').addEventListener('click',()=>{const o=$('links').classList.toggle('open');$('menu').setAttribute('aria-expanded',o);});
$('links').addEventListener('click',()=>{$('links').classList.remove('open');$('menu').setAttribute('aria-expanded','false');});


$('yr').textContent=new Date().getFullYear();
}
</script>
</body>
</html>
