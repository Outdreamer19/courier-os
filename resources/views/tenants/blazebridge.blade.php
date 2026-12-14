<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blazebridge Shipping Company | Shop the US, delivered to Jamaica</title>
<meta name="description" content="Blazebridge Shipping, Wakefield, Jamaica. Get a US address, shop your favourite US stores, and we bring your parcels to Jamaica.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
/* ============================================================
   Blazebridge Shipping: tenant-only landing page
   Light, warm theme. Full-bleed dark hero replaced with a two
   column hero: copy + quote bar on the left, a licensed photo
   card on the right. Scroll reveals, hover motion, marquee,
   reduced-motion support kept from the house style.
   ============================================================ */
:root{
  --ink:      #0B1A3A;
  --ink-soft: #5A6684;
  --paper:    #F6F3EE;
  --cream:    #FFF8F0;
  --white:    #FFFFFF;
  --sea:      #1B3F7A;   /* navy */
  --sea-deep: #0B2358;
  --sun:      #FF7A1A;   /* orange */
  --sun-deep: #E5640A;
  --sun-tint: #FFE7D3;
  --flag:     #F7C400;   /* brand yellow, from the Blazebridge logo */
  --line:     rgba(11,26,58,.10);
  --ease:     cubic-bezier(.22,.61,.36,1);
  --shadow:   0 30px 60px -28px rgba(11,35,88,.35);
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;overflow-x:hidden}
body{font-family:Inter,system-ui,sans-serif;background:var(--paper);color:var(--ink);overflow-x:hidden;-webkit-font-smoothing:antialiased}
h1,h2,h3,.display{font-family:"Plus Jakarta Sans",Inter,sans-serif;letter-spacing:-.025em;line-height:1.02}
a{color:inherit;text-decoration:none}
img{display:block;max-width:100%}
.wrap{width:min(1200px,92%);margin:0 auto}

/* ---------- Reveal on scroll ---------- */
.reveal{opacity:0;transform:translateY(40px);transition:opacity .9s var(--ease),transform .9s var(--ease)}
.reveal.in{opacity:1;transform:none}
.d1{transition-delay:.1s!important}.d2{transition-delay:.2s!important}.d3{transition-delay:.3s!important}

/* ---------- Floating pill nav (always light: the hero is light too) ---------- */
.nav{position:fixed;top:18px;left:0;right:0;z-index:70;display:flex;justify-content:center;pointer-events:none}
.nav-inner{pointer-events:auto;display:flex;align-items:center;gap:6px;background:rgba(255,255,255,.88);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border:1px solid var(--line);border-radius:999px;padding:8px 8px 8px 22px;width:min(1040px,92%);justify-content:space-between;box-shadow:0 10px 30px -18px rgba(11,35,88,.25)}
.brand{font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;color:var(--sea-deep);font-size:1.05rem;white-space:nowrap;display:inline-flex;align-items:center}
.brand img{display:block;height:34px;width:auto}
footer .logo{display:block;height:40px;width:auto;margin-bottom:18px}
.nav-links{display:flex;gap:4px;align-items:center}
.nav-links a{color:var(--ink);font-weight:500;font-size:.92rem;padding:10px 16px;border-radius:999px;transition:background .3s var(--ease),color .3s}
.nav-links a:hover{background:var(--paper)}

/* ---------- Buttons ---------- */
.btn{position:relative;overflow:hidden;display:inline-flex;align-items:center;gap:10px;padding:16px 28px;border-radius:999px;font-weight:700;font-size:.98rem;border:0;cursor:pointer;transition:transform .35s var(--ease),box-shadow .35s var(--ease),color .35s;isolation:isolate}
.btn::before{content:"";position:absolute;inset:0;background:var(--ink);transform:translateX(-101%);transition:transform .45s var(--ease);z-index:-1;border-radius:inherit}
.btn:hover::before{transform:translateX(0)}
.btn-sun{background:var(--sun);color:#fff;box-shadow:0 14px 30px -14px rgba(255,122,26,.65)}
.btn-sun:hover{transform:translateY(-3px);color:#fff}
.btn-outline{background:transparent;color:var(--ink);border:1.5px solid var(--line)}
.btn-outline:hover{transform:translateY(-3px);color:#fff;border-color:transparent}
.btn .arrow{transition:transform .35s var(--ease)}
.btn:hover .arrow{transform:translateX(4px)}

/* ---------- Hero (light, warm, two column) ---------- */
.hero{position:relative;padding:160px 0 90px;overflow:hidden;background:
  radial-gradient(900px 500px at 85% 10%,var(--sun-tint),transparent 60%),
  radial-gradient(500px 320px at 6% 92%,rgba(247,196,0,.16),transparent 70%),
  linear-gradient(180deg,var(--cream) 0%,var(--paper) 100%)}
.hero-inner{position:relative;width:min(1200px,92%);margin:0 auto;display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:center}
.eyebrow{display:inline-flex;align-items:center;gap:10px;background:#fff;border:1px solid var(--line);padding:8px 16px 8px 8px;border-radius:999px;font-size:.88rem;font-weight:600;color:var(--sea-deep);margin-bottom:26px}
.eyebrow .dot{width:24px;height:24px;border-radius:50%;background:var(--sun);display:grid;place-items:center;font-size:.7rem;color:#fff}
.hero h1{font-size:clamp(2.6rem,5.6vw,4.6rem);font-weight:800;max-width:11ch;margin-bottom:22px;color:var(--ink)}
.hero h1 em{font-style:normal;color:var(--sun-deep)}
.hero .lead{font-size:1.1rem;max-width:46ch;color:var(--ink-soft);margin-bottom:30px}
.hero .cta{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:38px}

/* Quote bar (light card) */
.quote-bar{display:grid;grid-template-columns:1.2fr 1fr 1fr auto;gap:0;background:#fff;border:1px solid var(--line);box-shadow:var(--shadow);border-radius:28px;padding:10px}
.field{display:flex;flex-direction:column;gap:4px;padding:12px 18px;border-radius:20px;transition:background .3s var(--ease)}
.field:hover,.field:focus-within{background:var(--paper)}
.field label{font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-soft);font-weight:600}
.field select,.field input{background:transparent;border:0;color:var(--ink);font:600 1rem Inter,sans-serif;outline:none;width:100%;appearance:none;-webkit-appearance:none}
.field input::placeholder{color:var(--ink-soft)}
.quote-bar .btn{margin:4px}

/* Hero photo card + floating stat card */
.hero-photo{position:relative}
.hero-photo .frame{border-radius:32px;overflow:hidden;box-shadow:var(--shadow);aspect-ratio:4/5}
.hero-photo .frame img{width:100%;height:100%;object-fit:cover;transform:scale(1.04);transition:transform 1s var(--ease)}
.hero-photo:hover .frame img{transform:scale(1)}
.glass{position:absolute;left:-28px;bottom:-28px;width:min(240px,70%);background:#fff;border:1px solid var(--line);box-shadow:var(--shadow);border-radius:24px;padding:20px;animation:bob 6s ease-in-out infinite;transition:transform .4s var(--ease)}
.glass:hover{transform:translateY(-6px) scale(1.02)}
.glass .label{font-size:.78rem;color:var(--ink-soft)}
.glass strong{display:block;font-family:"Plus Jakarta Sans",sans-serif;font-size:1.2rem;margin:4px 0 6px;color:var(--ink)}
.glass .bar{height:6px;border-radius:999px;background:var(--paper);overflow:hidden;margin-top:12px}
.glass .bar span{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--sun),var(--flag));animation:fill 3.5s 1s var(--ease) forwards}
@keyframes fill{to{width:78%}}
@keyframes bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}

/* ---------- Marquee strip ---------- */
.marquee{background:var(--sea-deep);color:#fff;overflow:hidden;white-space:nowrap;padding:18px 0}
.marquee-track{display:inline-flex;gap:48px;animation:marq 22s linear infinite;font-family:"Plus Jakarta Sans",sans-serif;font-weight:800;font-size:1.35rem;letter-spacing:-.01em}
.marquee-track span::after{content:"✦";margin-left:48px;color:var(--flag);opacity:.9}
@keyframes marq{to{transform:translateX(-50%)}}

/* ---------- Sections ---------- */
section.block{padding:120px 0}
.kicker{display:inline-block;font-size:.85rem;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--sun-deep);margin-bottom:16px}
.title{font-size:clamp(2.3rem,5vw,4.2rem);font-weight:800;color:var(--ink);max-width:16ch}
.title .accent{color:var(--sea)}
.head-row{display:flex;justify-content:space-between;align-items:flex-end;gap:32px;flex-wrap:wrap;margin-bottom:56px}
.head-row p{max-width:40ch;color:var(--ink-soft);font-size:1.05rem}

/* ---------- Steps (numbered big) ---------- */
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.step{position:relative;background:#fff;border-radius:28px;padding:34px 28px 36px;min-height:300px;display:flex;flex-direction:column;border:1px solid var(--line);overflow:hidden;transition:transform .45s var(--ease),box-shadow .45s var(--ease),background .45s}
.step::after{content:"";position:absolute;inset:auto -40% -40% auto;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(255,122,26,.35),transparent 70%);opacity:0;transition:opacity .5s,transform .6s var(--ease)}
.step:hover{transform:translateY(-10px);box-shadow:var(--shadow);background:var(--sea);color:#fff}
.step:hover::after{opacity:1;transform:scale(1.4)}
.step .n{font-family:"Plus Jakarta Sans",sans-serif;font-size:4.4rem;font-weight:800;line-height:1;color:var(--sea);opacity:.18;margin-bottom:auto;transition:color .45s,opacity .45s,transform .6s var(--ease)}
.step:hover .n{color:var(--sun);opacity:1;transform:translateX(6px)}
.step h3{font-size:1.45rem;font-weight:800;margin:40px 0 10px}
.step p{color:var(--ink-soft);font-size:.98rem;transition:color .45s}
.step:hover p{color:#D5DDF0}

/* ---------- Categories (image tiles) ---------- */
.cats{display:grid;grid-template-columns:1.4fr 1fr 1fr;grid-auto-rows:270px;gap:18px}
.tile{position:relative;border-radius:30px;overflow:hidden;background:linear-gradient(150deg,#D5DDF0,var(--sun-tint));color:var(--ink);isolation:isolate}
.tile.big{grid-row:span 2}
.tile .img{position:absolute;inset:0;z-index:-1;transition:transform .9s var(--ease);background:linear-gradient(160deg,rgba(0,0,0,0),rgba(8,22,56,.45))}
.tile:hover .img{transform:scale(1.08)}
.tile .info{position:absolute;left:0;right:0;bottom:0;padding:26px;display:flex;justify-content:space-between;align-items:flex-end;gap:12px;background:linear-gradient(0deg,rgba(8,22,56,.7),transparent)}
.tile .info h3{font-size:1.5rem;font-weight:800;color:#fff}
.tile .info small{display:block;color:rgba(255,255,255,.8);font-size:.9rem;margin-top:4px}
.tile .go{width:52px;height:52px;border-radius:50%;background:#fff;display:grid;place-items:center;flex:0 0 auto;transition:transform .45s var(--ease),background .3s}
.tile:hover .go{transform:rotate(-45deg);background:var(--sun)}
.tile .go svg{width:20px;height:20px}

/* ---------- Sea band: reasons ---------- */
.band{background:var(--sea-deep);color:#fff;border-radius:44px;margin:0 2%;position:relative;overflow:hidden}
.band::before{content:"";position:absolute;width:520px;height:520px;right:-160px;top:-180px;border-radius:50%;background:radial-gradient(circle,rgba(255,122,26,.28),transparent 65%);animation:pulse 8s ease-in-out infinite}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.15)}}
.band .wrap{position:relative}
.band .title{color:#fff}
.band .title .accent{color:var(--sun)}
.band .head-row p{color:#C5D0EA}
.reasons{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.reason{padding:34px 30px;border-radius:26px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);transition:background .4s,transform .45s var(--ease),border-color .4s}
.reason:hover{background:rgba(255,255,255,.12);transform:translateY(-8px);border-color:rgba(255,122,26,.6)}
.reason .ico{width:54px;height:54px;border-radius:18px;background:var(--sun);display:grid;place-items:center;margin-bottom:22px;transition:transform .5s var(--ease)}
.reason:hover .ico{transform:rotate(12deg) scale(1.1)}
.reason .ico svg{width:24px;height:24px;color:#0B1A3A}
.reason h3{font-size:1.4rem;font-weight:800;margin-bottom:10px}
.reason p{color:#C5D0EA}

/* ---------- Final CTA ---------- */
.final{position:relative;border-radius:44px;overflow:hidden;background:linear-gradient(120deg,var(--sun),var(--sun-deep) 65%,var(--flag) 100%);color:#fff;padding:90px 60px;display:flex;justify-content:space-between;align-items:center;gap:40px;flex-wrap:wrap}
.final h2{font-size:clamp(2.2rem,4.6vw,3.8rem);font-weight:800;max-width:14ch}
.final p{font-size:1.1rem;max-width:40ch;margin-top:14px;opacity:.92}
.final .cta-row{display:flex;gap:14px;flex-wrap:wrap;position:relative}
.final .btn-outline{color:#fff;border-color:rgba(255,255,255,.5)}
.final .btn-outline:hover{color:var(--sun-deep)}
.final .btn-outline::before{background:#fff}
.final .blob{position:absolute;width:340px;height:340px;border-radius:50%;background:rgba(255,255,255,.18);right:-80px;bottom:-120px;animation:float 9s ease-in-out infinite}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-24px)}}

/* ---------- Footer ---------- */
footer{background:var(--ink);color:#A9B6D3;padding:90px 0 36px;margin-top:120px}
footer .grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:40px}
footer h4{color:#fff;font-family:"Plus Jakarta Sans",sans-serif;font-size:1rem;margin-bottom:16px}
footer a{display:block;margin-bottom:10px;transition:color .3s,transform .3s var(--ease)}
footer a:hover{color:var(--sun);transform:translateX(4px)}
footer .big{font-family:"Plus Jakarta Sans",sans-serif;font-size:clamp(2.4rem,7vw,6rem);font-weight:800;color:#fff;letter-spacing:-.04em;line-height:.95;margin-top:70px;border-top:1px solid rgba(255,255,255,.1);padding-top:40px}
footer .big span{color:var(--sun)}
footer small{display:block;margin-top:24px;opacity:.6}

/* ---------- Floating WhatsApp ---------- */
.wa-fab{position:fixed;right:22px;bottom:22px;z-index:80;background:#25D366;color:#fff;padding:14px 22px;border-radius:999px;font-weight:700;box-shadow:0 16px 30px -12px rgba(37,211,102,.85);transition:transform .3s var(--ease)}
.wa-fab:hover{transform:translateY(-4px) scale(1.05)}

/* ---------- Responsive ---------- */
@media (max-width:1000px){
  .hero-inner{grid-template-columns:1fr;gap:48px}
  .hero-photo{order:-1;max-width:420px;margin:0 auto}
  .glass{display:none}
  .steps{grid-template-columns:1fr 1fr}
  .reasons{grid-template-columns:1fr}
  .cats{grid-template-columns:1fr 1fr;grid-auto-rows:240px}
  .tile.big{grid-row:auto;grid-column:span 2}
  .quote-bar{grid-template-columns:1fr 1fr}
  .quote-bar .btn{grid-column:span 2;justify-content:center}
  .nav-links a:not(.btn-sun):not(.btn-outline){display:none}
  .final{padding:60px 36px}
  footer .grid{grid-template-columns:1fr}
}
@media (max-width:560px){
  .steps,.cats{grid-template-columns:1fr}
  .tile.big{grid-column:auto}
  .band{margin:0;border-radius:0}
  .quote-bar{grid-template-columns:1fr}
  .quote-bar .btn{grid-column:auto}
  .hero{padding:140px 0 70px}
}

/* ---------- Reduced motion ---------- */
@media (prefers-reduced-motion: reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation:none!important;transition:none!important}
  .reveal{opacity:1;transform:none}
}
</style>
</head>
<body>

<nav class="nav" id="nav">
  <div class="nav-inner">
    <a href="/" class="brand"><img src="{{ asset('images/tenants/blazebridge/logo-light.svg') }}" alt="Blazebridge Shipping" height="34"></a>
    <div class="nav-links">
      <a href="#how">How it works</a>
      <a href="#shop">What you can shop</a>
      <a href="#why">Why us</a>
      <a href="{{ route('login') }}">Log in</a>
      <a class="btn btn-sun" href="{{ route('register') }}" style="padding:12px 22px">Sign up</a>
    </div>
  </div>
</nav>

<header class="hero">
  <div class="hero-inner">
    <div class="hero-copy">
      <span class="eyebrow reveal"><span class="dot">✦</span>Wakefield, Jamaica · Shop the US</span>
      <h1 class="reveal d1">Shop the US. <em>We bring it home.</em></h1>
      <p class="lead reveal d2">Get a US address, shop your favourite stores, and let us bring your parcels to Jamaica. Talk to us on WhatsApp or by phone any time.</p>
      <div class="cta reveal d3">
        <a class="btn btn-sun" href="https://wa.me/19432345877?text=Hi%20Blazebridge%2C%20I%27d%20like%20a%20quote" target="_blank" rel="noopener">Get a quote on WhatsApp <span class="arrow">→</span></a>
        <a class="btn btn-outline" href="tel:+18767746034">Call +1 876 774 6034</a>
      </div>

      <form class="quote-bar reveal d3" id="quoteBar" aria-label="Quick quote">
        <div class="field">
          <label for="q-item">What are you buying?</label>
          <input id="q-item" name="item" placeholder="e.g. Shoes from Macy's" autocomplete="off">
        </div>
        <div class="field">
          <label for="q-weight">Weight (lb)</label>
          <input id="q-weight" name="weight" inputmode="decimal" placeholder="e.g. 5">
        </div>
        <div class="field">
          <label for="q-store">Store</label>
          <select id="q-store" name="store">
            <option value="Any store">Any store</option>
            <option value="Amazon">Amazon</option>
            <option value="Walmart">Walmart</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <button class="btn btn-sun" type="submit">Send on WhatsApp <span class="arrow">→</span></button>
      </form>
    </div>

    <div class="hero-photo reveal d2">
      <div class="frame">
        <picture>
          <source srcset="{{ asset('images/tenants/blazebridge/hero-customer.webp') }}" type="image/webp">
          <img src="{{ asset('images/tenants/blazebridge/hero-customer.jpg') }}" alt="A woman shopping online with a laptop and credit card, surrounded by colourful shopping bags" loading="eager">
        </picture>
      </div>
      <div class="glass" aria-hidden="true">
        <div class="label">Your parcel</div>
        <strong>On its way to Jamaica</strong>
        <div class="label">Updates on WhatsApp at every step</div>
        <div class="bar"><span></span></div>
      </div>
    </div>
  </div>
</header>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <span>Shop any US store</span><span>Pre-alerts</span><span>Live tracking</span><span>WhatsApp updates</span><span>Billing in JMD</span><span>Shop any US store</span><span>Pre-alerts</span><span>Live tracking</span><span>WhatsApp updates</span><span>Billing in JMD</span>
  </div>
</div>

<section class="block" id="how">
  <div class="wrap">
    <div class="head-row">
      <div class="reveal">
        <span class="kicker">How it works</span>
        <h2 class="title">Four steps.<br><span class="accent">That is it.</span></h2>
      </div>
      <p class="reveal d2">No confusing forms. Sign up, shop as normal, and we take it from there to your door.</p>
    </div>
    <div class="steps">
      <div class="step reveal"><div class="n">01</div><h3>Get your US address</h3><p>Sign up and you get a personal address in the US. Use it at any store that ships there.</p></div>
      <div class="step reveal d1"><div class="n">02</div><h3>Shop your favourites</h3><p>Order online as normal. Send a quick pre-alert so we know what is coming.</p></div>
      <div class="step reveal d2"><div class="n">03</div><h3>We consolidate</h3><p>We gather your parcels and prepare them for the trip to Jamaica.</p></div>
      <div class="step reveal d3"><div class="n">04</div><h3>Delivered to you</h3><p>Track every stage and get updates on WhatsApp until it reaches your door.</p></div>
    </div>
  </div>
</section>

<section class="block" id="shop" style="padding-top:0">
  <div class="wrap">
    <div class="head-row">
      <div class="reveal">
        <span class="kicker">What you can shop</span>
        <h2 class="title">Anything the US<br><span class="accent">ships to us.</span> <span style="display:inline-block;background:var(--flag);color:var(--ink);font-weight:800;font-size:.62rem;letter-spacing:.08em;text-transform:uppercase;padding:6px 14px;border-radius:999px;vertical-align:middle">5 categories</span></h2>
      </div>
    </div>
    <div class="cats">
      <a class="tile big reveal" href="{{ route('register') }}">
        <div class="img" style="background:linear-gradient(160deg,rgba(0,0,0,0),rgba(8,22,56,.45)), url('{{ asset('images/tenants/blazebridge/shop/fashion.webp') }}') center/cover"></div>
        <div class="info"><div><h3>Fashion and shoes</h3><small>Clothes for the whole family</small></div><span class="go"><svg viewBox="0 0 24 24" fill="none" stroke="#0B1A3A" stroke-width="2.4"><path d="M7 17 17 7M9 7h8v8"/></svg></span></div>
      </a>
      <a class="tile reveal d1" href="{{ route('register') }}">
        <div class="img" style="background:linear-gradient(160deg,rgba(0,0,0,0),rgba(8,22,56,.45)), url('{{ asset('images/tenants/blazebridge/shop/beauty.webp') }}') center/cover"></div>
        <div class="info"><div><h3>Beauty</h3><small>Skincare and makeup</small></div><span class="go"><svg viewBox="0 0 24 24" fill="none" stroke="#0B1A3A" stroke-width="2.4"><path d="M7 17 17 7M9 7h8v8"/></svg></span></div>
      </a>
      <a class="tile reveal d2" href="{{ route('register') }}">
        <div class="img" style="background:linear-gradient(160deg,rgba(0,0,0,0),rgba(8,22,56,.45)), url('{{ asset('images/tenants/blazebridge/shop/electronics.webp') }}') center/cover"></div>
        <div class="info"><div><h3>Electronics</h3><small>Phones and gadgets</small></div><span class="go"><svg viewBox="0 0 24 24" fill="none" stroke="#0B1A3A" stroke-width="2.4"><path d="M7 17 17 7M9 7h8v8"/></svg></span></div>
      </a>
      <a class="tile reveal d1" href="{{ route('register') }}">
        <div class="img" style="background:linear-gradient(160deg,rgba(0,0,0,0),rgba(8,22,56,.45)), url('{{ asset('images/tenants/blazebridge/shop/home.webp') }}') center/cover"></div>
        <div class="info"><div><h3>Home</h3><small>Decor and kitchen</small></div><span class="go"><svg viewBox="0 0 24 24" fill="none" stroke="#0B1A3A" stroke-width="2.4"><path d="M7 17 17 7M9 7h8v8"/></svg></span></div>
      </a>
      <a class="tile reveal d2" href="{{ route('register') }}">
        <div class="img" style="background:linear-gradient(160deg,rgba(0,0,0,0),rgba(8,22,56,.45)), url('{{ asset('images/tenants/blazebridge/shop/kids.webp') }}') center/cover"></div>
        <div class="info"><div><h3>Kids and family</h3><small>For the little ones</small></div><span class="go"><svg viewBox="0 0 24 24" fill="none" stroke="#0B1A3A" stroke-width="2.4"><path d="M7 17 17 7M9 7h8v8"/></svg></span></div>
      </a>
    </div>
  </div>
</section>

<section class="block" id="why" style="padding-top:60px">
  <div class="band" style="padding:110px 0">
    <div class="wrap">
      <div class="head-row">
        <div class="reveal">
          <span class="kicker" style="color:var(--sun)">Why Blazebridge</span>
          <h2 class="title">Friendly people.<br><span class="accent">Simple shopping.</span></h2>
        </div>
        <p class="reveal d2">Speak to a real person on WhatsApp or by phone, and follow your parcel the whole way to your door.</p>
      </div>
      <div class="reasons">
        <div class="reason reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12Z"/></svg></div>
          <h3>Real people</h3>
          <p>Reach us on WhatsApp or by phone and talk to someone who knows your order.</p>
        </div>
        <div class="reason reveal d1">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
          <h3>Live tracking</h3>
          <p>Follow your parcel from pickup in the US all the way to your door in Jamaica.</p>
        </div>
        <div class="reason reveal d2">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2v20M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
          <h3>One address, every store</h3>
          <p>Use the same US address no matter which store you are shopping with.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="block" id="quote" style="padding-top:40px">
  <div class="wrap">
    <div class="final reveal">
      <div class="blob" aria-hidden="true"></div>
      <div style="position:relative">
        <h2>Ready when you are.</h2>
        <p>Tell us what you are buying and roughly how heavy it is. We reply on WhatsApp with your cost in Jamaican dollars.</p>
      </div>
      <div class="cta-row">
        <a class="btn btn-outline" href="https://wa.me/19432345877?text=Hi%20Blazebridge%2C%20I%27d%20like%20a%20quote" target="_blank" rel="noopener">Message us on WhatsApp <span class="arrow">→</span></a>
        <a class="btn btn-outline" href="tel:+18767746034">Call +1 876 774 6034</a>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="grid">
      <div>
        <img class="logo" src="{{ asset('images/tenants/blazebridge/logo-dark.svg') }}" alt="Blazebridge Shipping Company Limited">
        <p>Wakefield, Jamaica<br>WhatsApp: +1 943 234 5877<br>Call: +1 876 774 6034</p>
      </div>
      <div>
        <h4>Explore</h4>
        <a href="#how">How it works</a>
        <a href="#shop">What you can shop</a>
        <a href="{{ route('register') }}">Sign up</a>
        <a href="{{ route('login') }}">Log in</a>
      </div>
      <div>
        <h4>Legal</h4>
        <a href="/terms">Terms</a>
        <a href="/privacy">Privacy</a>
        <a href="/shipping-policy">Shipping policy</a>
        <a href="/restricted-items">Restricted items</a>
      </div>
    </div>
    <div class="big">Blaze<span>bridge</span>.</div>
    <small>Powered by CourierOS</small>
  </div>
</footer>

<a class="wa-fab" href="https://wa.me/19432345877" target="_blank" rel="noopener">WhatsApp us</a>

<script>
  // Reveal on scroll
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  // Quick quote bar: builds a WhatsApp message, nothing is stored or sent by the page
  document.getElementById('quoteBar').addEventListener('submit', (e) => {
    e.preventDefault();
    const f = new FormData(e.target);
    const item = (f.get('item') || '').trim() || 'a parcel';
    const weight = (f.get('weight') || '').trim() || 'unknown';
    const store = f.get('store') || 'Any store';
    const text = `Hi Blazebridge, I'd like a quote.\nItem: ${item}\nStore: ${store}\nWeight (lb): ${weight}`;
    window.open('https://wa.me/19432345877?text=' + encodeURIComponent(text), '_blank', 'noopener');
  });
</script>
</body>
</html>
