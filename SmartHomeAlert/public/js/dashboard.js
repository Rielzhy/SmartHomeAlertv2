(() => {
  const cfg = document.currentScript.dataset;
  const page = cfg.page;
  const csrf = document.querySelector('meta[name=csrf-token]').content;
  const $ = (id) => document.getElementById(id);
  const NS = 'http://www.w3.org/2000/svg';
  const seen = new Set();
  let audio = null;
  let timer = null;
  let filter = 'all';
  let last = null;

  const el = (tag, cls, text) => {
    const n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;
    return n;
  };
  const icon = (name) => {
    const s = document.createElementNS(NS, 'svg');
    s.setAttribute('class', 'i');
    s.setAttribute('aria-hidden', 'true');
    const u = document.createElementNS(NS, 'use');
    u.setAttribute('href', '#i-' + name);
    s.append(u);
    return s;
  };

  // ---- suara & notifikasi ----
  const enable = $('enable');
  if (enable) {
    enable.addEventListener('click', async () => {
      audio = audio || new (window.AudioContext || window.webkitAudioContext)();
      if (audio.state === 'suspended') await audio.resume();
      if ('Notification' in window && Notification.permission === 'default') await Notification.requestPermission();
      enable.textContent = 'Suara & notifikasi aktif';
      enable.disabled = true;
    });
  }
  const beep = () => {
    if (!audio) return;
    [0, 0.25, 0.5].forEach((t) => {
      const o = audio.createOscillator();
      const g = audio.createGain();
      o.frequency.value = 880;
      g.gain.value = 0.2;
      o.connect(g).connect(audio.destination);
      o.start(audio.currentTime + t);
      o.stop(audio.currentTime + t + 0.15);
    });
  };

  // ---- komponen ----
  const row = (tone, ico, title, sub, time) => {
    const n = el('div', 'item');
    const i = el('span', 'ico ' + tone);
    i.append(icon(ico));
    const t = el('div');
    t.append(el('b', '', title), el('small', '', sub));
    n.append(i, t, el('span', 'time', time || ''));
    return n;
  };

  const recentRow = (a) => {
    const active = a.status === 'active';
    const tone = active || a.type !== 'fire' ? 'bad' : 'ok';
    const ico = a.type === 'fire' && !active ? 'thermo' : 'warn';
    const sub = active ? a.detail : a.detail + ' · ' + a.note;
    return row(tone, ico, a.title + ' di ' + a.location, sub, a.time);
  };

  const systemRows = (devices, updated) => {
    if (!devices.length) return [];
    const rows = [];
    const off = devices.filter((d) => !d.online).length;
    rows.push(off
      ? row('warn', 'warn', off + ' alat offline', 'Periksa baterai atau koneksi Wi-Fi', updated)
      : row('ok', 'check', 'Semua sensor aktif', 'Pemeriksaan sistem selesai', updated));
    devices
      .filter((d) => d.online && d.temperature != null && d.temperature < d.temp_threshold)
      .slice(0, 2)
      .forEach((d) => rows.push(row('ok', 'thermo', 'Suhu ' + d.location.toLowerCase() + ' normal',
        d.temperature + '°C · di bawah ambang batas', d.updated || updated)));
    return rows;
  };

  const renderRecent = (box, data, limit) => {
    const list = data.recent.filter((a) => filter === 'all' || a.type === filter);
    const groups = [
      ['today', 'Hari ini', 'Belum ada aktivitas hari ini.'],
      ['yesterday', 'Kemarin', 'Tidak ada peringatan sebelumnya.'],
      ['earlier', 'Sebelumnya', ''],
    ];
    const out = [];
    let used = 0;
    groups.forEach(([key, label, empty]) => {
      let items = list.filter((a) => a.day === key);
      if (limit) items = items.slice(0, Math.max(0, limit - used));
      used += items.length;
      const rows = items.map(recentRow);
      if (key === 'today' && filter === 'all') rows.unshift(...systemRows(data.devices, data.updated));
      if (!rows.length && !empty) return;
      out.push(el('div', 'eyebrow', label));
      if (rows.length) out.push(...rows);
      else out.push(el('p', 'mute sm', empty));
    });
    box.replaceChildren(...out);
  };

  const spark = (history, limit) => {
    const s = document.createElementNS(NS, 'svg');
    s.setAttribute('class', 'spark');
    s.setAttribute('viewBox', '0 0 120 34');
    s.setAttribute('preserveAspectRatio', 'none');
    s.setAttribute('role', 'img');
    s.setAttribute('aria-label', 'Grafik suhu terbaru');
    if (history.length < 2) return s;
    const hi = Math.max(limit, ...history) + 5;
    const lo = Math.min(...history) - 5;
    const pts = history.map((v, i) => (i / (history.length - 1) * 120).toFixed(1) + ',' + (34 - (v - lo) / (hi - lo) * 34).toFixed(1));
    const p = document.createElementNS(NS, 'polyline');
    p.setAttribute('points', pts.join(' '));
    p.setAttribute('fill', 'none');
    p.setAttribute('stroke', '#3a6bb5');
    p.setAttribute('stroke-width', '2');
    s.append(p);
    return s;
  };

  const sendStatus = async (a, status) => {
    await fetch(cfg.resolve + '/' + a.id, {
      method: 'PATCH',
      headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ status }),
    });
    load();
  };

  const alertCard = (a) => {
    const c = el('div', 'alertcard');
    c.setAttribute('role', 'alert');
    c.append(el('h3', '', a.title + ' di ' + a.location), el('p', '', a.detail + ' · ' + a.time));

    const actions = el('div', 'actions');
    if (a.type === 'fire') {
      const call = el('a', 'btn danger', 'Hubungi pemadam (113)');
      call.href = 'tel:113';
      call.addEventListener('click', async (e) => {
        e.preventDefault();
        const yes = await window.confirmDialog({ title: 'Hubungi layanan darurat?', text: 'Anda akan menelepon Pemadam Kebakaran (113).', ok: 'Telepon sekarang', danger: true });
        if (yes) window.location.href = 'tel:113';
      });
      actions.append(call);
    }
    const safe = el('button', 'btn ghost', 'Tandai aman');
    safe.type = 'button';
    safe.addEventListener('click', async () => {
      const yes = await window.confirmDialog({ title: 'Tandai aman?', text: 'Pastikan tidak ada api atau asap sebelum melanjutkan.', ok: 'Ya, saya yakin' });
      if (yes) sendStatus(a, 'safe');
    });
    const handled = el('button', 'btn ghost', 'Sudah ditangani');
    handled.type = 'button';
    handled.addEventListener('click', () => sendStatus(a, 'handled'));
    actions.append(safe, handled);
    c.append(actions);
    return c;
  };

  // ---- render per halaman ----
  const render = (data) => {
    last = data;
    const { devices, alerts } = data;
    const online = devices.filter((d) => d.online).length;
    const offline = devices.length - online;

    const bell = $('bell');
    if (bell) bell.classList.toggle('has-dot', alerts.length > 0);

    if ($('hero-temp')) {
      const temps = devices.filter((d) => d.online && d.temperature != null).map((d) => d.temperature);
      $('hero-temp').textContent = (temps.length ? Math.round(Math.max(...temps)) : '–') + '°C';
      const badge = $('hero-badge');
      let cls = 'pill';
      let ico = 'check';
      let text = 'Rumahmu aman';
      if (alerts.length) { cls += ' bad'; ico = 'warn'; text = alerts.length + ' peringatan aktif'; }
      else if (!devices.length) { cls += ' warn'; ico = 'warn'; text = 'Belum ada alat'; }
      else if (offline) { cls += ' warn'; ico = 'warn'; text = offline + ' alat offline'; }
      badge.className = cls;
      badge.replaceChildren(icon(ico), el('span', '', text));
      $('hero-updated').textContent = 'Terakhir diperbarui ' + data.updated;
    }

    if ($('banner')) {
      if (alerts.length) {
        const a = alerts[0];
        const b = el('a', 'banner');
        b.href = cfg.alerts;
        const s = el('span');
        s.append(el('strong', '', a.title + ' di ' + a.location), document.createTextNode(a.detail));
        b.append(icon('warn'), s, el('u', '', 'Lihat'));
        $('banner').replaceChildren(b);
      } else if (!devices.length) {
        const b = el('a', 'banner warn');
        b.href = cfg.devices;
        const s = el('span');
        s.append(el('strong', '', 'Belum ada alat sensor'), document.createTextNode('Tambahkan alat pertama Anda'));
        b.append(icon('cpu'), s, el('u', '', 'Tambah'));
        $('banner').replaceChildren(b);
      } else {
        $('banner').replaceChildren();
      }
    }

    if ($('recent')) renderRecent($('recent'), data, page === 'home' ? 8 : 0);

    if ($('active')) $('active').replaceChildren(...alerts.map(alertCard));

    if ($('mon')) {
      const box = $('mon');
      if (!devices.length) {
        const p = el('p', 'mute', 'Belum ada alat. ');
        const a = el('a', '', 'Tambahkan alat');
        a.href = cfg.devices;
        p.append(a);
        box.replaceChildren(p);
      } else {
        box.replaceChildren(...devices.map((d) => {
          const hot = d.temperature != null && d.temperature >= d.temp_threshold;
          const r = el('div', 'item dev');
          const info = el('div');
          info.append(el('b', '', d.location), el('small', '', d.name + ' · Diperbarui ' + (d.updated || '–')));
          const right = el('div', 'devright');
          right.append(
            el('span', hot ? 'big hot' : 'big', d.temperature != null ? d.temperature + '°C' : '–'),
            el('span', d.online ? 'badge' : 'badge off', d.online ? 'Online' : 'Offline'),
          );
          r.append(info, right, spark(d.history || [], d.temp_threshold));
          return r;
        }));
      }
    }

    const sub = $('sub');
    if (sub) {
      if (!devices.length) sub.textContent = 'Belum ada alat terpasang';
      else if (page === 'monitoring') sub.textContent = online + '/' + devices.length + ' sensor online · Batas peringatan ' + Math.min(...devices.map((d) => d.temp_threshold)) + '°C';
      else if (alerts.length) sub.textContent = alerts.length + ' peringatan aktif';
      else if (offline) sub.textContent = offline + ' alat offline · Tidak ada keadaan darurat';
      else sub.textContent = online + ' sensor online · Tidak ada keadaan darurat';
    }

    // notifikasi untuk peringatan baru
    alerts.forEach((a) => {
      if (seen.has(a.id)) return;
      seen.add(a.id);
      beep();
      if ('Notification' in window && Notification.permission === 'granted') {
        new Notification(a.title + ' di ' + a.location, { body: a.detail });
      }
    });
  };

  const load = async () => {
    try {
      const res = await fetch(cfg.url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
      if (res.status === 401 || res.status === 403) return (window.location.href = '/masuk');
      render(await res.json());
    } catch (e) {
      const s = $('sub');
      if (s) s.textContent = 'Koneksi terputus. Mencoba lagi…';
    }
  };

  document.querySelectorAll('[data-filter]').forEach((b) => b.addEventListener('click', () => {
    filter = b.dataset.filter;
    document.querySelectorAll('[data-filter]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
    if (last) render(last);
  }));

  load();
  timer = setInterval(load, 5000);
  window.addEventListener('beforeunload', () => clearInterval(timer));
})();
