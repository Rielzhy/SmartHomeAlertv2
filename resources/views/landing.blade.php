<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Smart Home Alert - Deteksi dini kebakaran di rumah Anda</title>
<meta name="description" content="Smart Home Alert memantau suhu dan sensor rumah, lalu memberi peringatan kebakaran dalam hitungan detik.">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#f4f6f5; --card:#fff; --ink:#16211e; --mute:#5d6b67; --line:#d9e0de;
  --brand:#1f4d43; --brand-soft:#e4f2ea; --bad:#c0262d; --bad-soft:#fdeeee; --wa:#1fa855;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;background:var(--bg);color:var(--ink);font:400 16px/1.6 "Plus Jakarta Sans",system-ui,sans-serif}
a{color:inherit}
:focus-visible{outline:2px solid var(--brand);outline-offset:3px}
.wrap{max-width:1040px;margin:0 auto;padding:0 20px}
section{padding:72px 0}
h1,h2,h3{line-height:1.2;margin:0}
h2{font-size:clamp(26px,4vw,36px);letter-spacing:-.02em}
.lead{color:var(--mute);max-width:56ch;margin:12px 0 0}

header{position:sticky;top:0;z-index:10;background:rgba(244,246,245,.92);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
header .wrap{display:flex;align-items:center;justify-content:space-between;height:64px}
.brand{display:flex;align-items:center;gap:10px;font-weight:700;text-decoration:none;color:var(--brand)}
.brand svg{width:28px;height:28px}
nav a{margin-left:16px;font-size:14px;font-weight:500;text-decoration:none;color:var(--mute)}
nav a:hover{color:var(--ink)}
@media(max-width:640px){nav a:not(.btn){display:none}.brand{font-size:15px}}

.btn{display:inline-block;padding:12px 22px;border-radius:10px;background:var(--ink);color:#fff;font-weight:700;font-size:15px;text-decoration:none;border:0;cursor:pointer;font-family:inherit}
.btn.alt{background:transparent;color:var(--ink);border:1px solid var(--line)}
.btn.wa{background:var(--wa)}
nav .btn{padding:8px 16px;font-size:14px;color:#fff;margin-left:22px}

.hero{padding:72px 0 56px}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:48px;align-items:center}
.hero h1{font-size:clamp(34px,6vw,58px);font-weight:800;letter-spacing:-.03em}
.hero p{font-size:18px;color:var(--mute);max-width:48ch;margin:18px 0 28px}
.cta{display:flex;gap:12px;flex-wrap:wrap}
@media(max-width:820px){.hero .wrap{grid-template-columns:1fr}}

.mock{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:20px;box-shadow:0 20px 50px -24px rgba(22,33,30,.35)}
.mock .bar{display:flex;justify-content:space-between;font-size:13px;color:var(--mute);margin-bottom:14px}
.mock .safe{background:var(--brand-soft);color:var(--brand);border-radius:12px;padding:14px 16px;font-weight:700}
.mock .fire{margin-top:12px;border:1px solid var(--bad);background:var(--bad-soft);border-radius:12px;padding:14px 16px;color:var(--bad)}
.mock .fire small{font-weight:700;font-size:12px}
.mock .fire p{margin:2px 0 0;font-weight:700}
.mock .fire span{font-size:13px}
.mock .call{margin-top:12px;background:var(--bad);color:#fff;text-align:center;border-radius:10px;padding:11px;font-weight:700;font-size:14px}
@media(prefers-reduced-motion:no-preference){.mock .fire{animation:pulse 2s ease-in-out 2}@keyframes pulse{50%{box-shadow:0 0 0 7px var(--bad-soft)}}}

.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;margin-top:36px}
.feat{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:24px}
.feat .ic{width:42px;height:42px;border-radius:10px;background:var(--brand-soft);color:var(--brand);display:grid;place-items:center;margin-bottom:14px}
.feat.hot .ic{background:var(--bad-soft);color:var(--bad)}
.feat svg{width:22px;height:22px}
.feat h3{font-size:18px;margin-bottom:6px}
.feat p{margin:0;color:var(--mute);font-size:15px}

.steps{counter-reset:s;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-top:36px;padding:0;list-style:none}
.steps li{counter-increment:s;padding:20px;border-left:3px solid var(--brand);background:var(--card);border-radius:0 12px 12px 0}
.steps li::before{content:counter(s);display:block;font-weight:800;font-size:28px;color:var(--brand)}
.steps b{display:block;margin:4px 0}
.steps span{color:var(--mute);font-size:14px}

.contact{background:var(--brand);color:#fff;border-radius:24px;padding:48px;display:grid;grid-template-columns:1fr 1fr;gap:40px}
.contact .lead{color:#cfe3da}
.contact form{display:grid;gap:12px}
.contact label{font-size:13px;font-weight:500}
.contact input,.contact textarea{width:100%;padding:12px 14px;border-radius:10px;border:1px solid transparent;font:inherit;background:#fff;color:var(--ink);margin-top:4px}
.contact textarea{min-height:110px;resize:vertical}
.contact .btn{width:100%}
.contact .status{font-size:13px;margin:0;color:#ffd9d9}
@media(max-width:760px){.contact{grid-template-columns:1fr;padding:28px}}

footer{padding:32px 0;color:var(--mute);font-size:14px;border-top:1px solid var(--line)}
.fab{position:fixed;right:18px;bottom:18px;width:54px;height:54px;border-radius:50%;background:var(--wa);display:grid;place-items:center;box-shadow:0 8px 24px -8px rgba(0,0,0,.4)}
.fab svg{width:28px;height:28px;fill:#fff}
</style>
</head>
<body>

<header>
  <div class="wrap">
    <a class="brand" href="#atas">
      <svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 4l13 5v10c0 9-6 15-13 17C13 34 7 28 7 19V9z"/><path d="M14 20l6-5 6 5v6h-12z"/></svg>
      Smart Home Alert
    </a>
    <nav>
      <a href="#fitur">Fitur</a>
      <a href="#cara-kerja">Cara kerja</a>
      @auth
        <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
      @else
        <a href="{{ route('register') }}">Daftar</a>
        <a href="{{ route('login') }}" class="btn">Masuk</a>
      @endauth
    </nav>
  </div>
</header>

<main id="atas">
  <section class="hero">
    <div class="wrap">
      <div>
        <h1>Tahu ada api sebelum terlambat.</h1>
        <p>Smart Home Alert memantau suhu dan sensor di rumah Anda, lalu mengirim peringatan kebakaran langsung ke tablet atau ponsel Anda.</p>
        <div class="cta">
          <a class="btn" href="#kontak">Minta demo gratis</a>
          <a class="btn alt" href="#fitur">Lihat fitur</a>
        </div>
      </div>
      <div class="mock" aria-hidden="true">
        <div class="bar"><span>Beranda</span><span>10:24</span></div>
        <div class="safe">Status rumah aman</div>
        <div class="fire"><small>Peringatan kebakaran</small><p>Api terdeteksi: Dapur, 10:24</p><span>Suhu 62°C (batas 45°C)</span></div>
        <div class="call">Hubungi pemadam</div>
      </div>
    </div>
  </section>

  <section id="fitur">
    <div class="wrap">
      <h2>Semua yang Anda butuhkan untuk rumah yang lebih aman</h2>
      <p class="lead">Satu aplikasi untuk memantau, menerima peringatan, dan bertindak cepat.</p>
      <div class="grid">
        <article class="feat hot">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3c1 4 5 5 5 10a5 5 0 01-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-4-1-6 1-9z"/></svg></div>
          <h3>Deteksi kebakaran</h3>
          <p>Sensor suhu mendeteksi api atau lonjakan panas di ruangan, misalnya dapur, dan langsung memicu peringatan.</p>
        </article>
        <article class="feat">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 17V11a6 6 0 0112 0v6l2 2H4zM10 21h4"/></svg></div>
          <h3>Notifikasi instan</h3>
          <p>Peringatan muncul di layar beserta lokasi, waktu, dan suhu terbaca, jadi Anda tahu apa yang terjadi dan di mana.</p>
        </article>
        <article class="feat hot">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg></div>
          <h3>Hubungi pemadam</h3>
          <p>Satu ketukan untuk menghubungi pemadam kebakaran saat peringatan benar-benar terjadi.</p>
        </article>
        <article class="feat">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg></div>
          <h3>Pemantauan real-time</h3>
          <p>Dashboard menampilkan suhu rata-rata, status sensor, deteksi gerakan, dan koneksi ke hub dalam satu layar.</p>
        </article>
        <article class="feat">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></div>
          <h3>Tandai aman &amp; riwayat</h3>
          <p>Alarm palsu? Tandai aman dengan sekali ketuk. Semua kejadian tersimpan di riwayat verifikasi.</p>
        </article>
        <article class="feat">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/></svg></div>
          <h3>Akun terverifikasi</h3>
          <p>Daftar dengan email dan verifikasi tautan, sehingga hanya Anda yang bisa mengakses data rumah.</p>
        </article>
      </div>
    </div>
  </section>

  <section id="cara-kerja">
    <div class="wrap">
      <h2>Cara kerjanya</h2>
      <ol class="steps">
        <li><b>Pasang sensor</b><span>Letakkan sensor di dapur dan ruangan penting lain.</span></li>
        <li><b>Daftar &amp; verifikasi</b><span>Buat akun, lalu verifikasi lewat email.</span></li>
        <li><b>Pantau dari beranda</b><span>Lihat status rumah dan suhu setiap saat.</span></li>
        <li><b>Bertindak cepat</b><span>Saat api terdeteksi, hubungi pemadam dari aplikasi.</span></li>
      </ol>
    </div>
  </section>

  <section id="kontak">
    <div class="wrap">
      <div class="contact">
        <div>
          <h2>Ingin mencoba di rumah Anda?</h2>
          <p class="lead">Tulis nama dan pertanyaan Anda. Pesan akan tersimpan dan terbuka di WhatsApp untuk dikirim ke tim kami.</p>
        </div>
        <form method="POST" action="{{ route('kontak.store') }}">
          @csrf
          <div>
            <label for="nama">Nama</label>
            <input id="nama" name="nama" value="{{ old('nama') }}" required maxlength="100" autocomplete="name" placeholder="Budi Santoso">
          </div>
          <div>
            <label for="pesan">Pesan</label>
            <textarea id="pesan" name="pesan" required maxlength="1000" placeholder="Saya ingin tahu lebih lanjut tentang Smart Home Alert.">{{ old('pesan') }}</textarea>
          </div>
          @if ($errors->any())
            <p class="status" role="alert">{{ $errors->first() }}</p>
          @endif
          <button class="btn wa" type="submit">Kirim lewat WhatsApp</button>
        </form>
      </div>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">© {{ date('Y') }} Smart Home Alert. Semua hak dilindungi.</div>
</footer>

<a class="fab" href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ rawurlencode('Halo Smart Home Alert, saya ingin bertanya.') }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
  <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 00-8.6 15L2 22l5.1-1.3A10 10 0 1012 2zm5.2 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.2-4.5-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.3 0 .5l-.3.5-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1.1c.2-.2.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.8-.1 1.4z"/></svg>
</a>

</body>
</html>