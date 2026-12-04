(() => {
  const dlg = document.getElementById('dlg');

  window.confirmDialog = ({ title, text = '', ok = 'Ya', danger = false }) => new Promise((resolve) => {
    if (!dlg || !dlg.showModal) return resolve(window.confirm(title));
    let result = false;
    const okBtn = document.getElementById('dlg-ok');
    document.getElementById('dlg-title').textContent = title;
    document.getElementById('dlg-text').textContent = text;
    okBtn.textContent = ok;
    okBtn.className = danger ? 'btn danger' : 'btn';
    okBtn.onclick = () => { result = true; dlg.close(); };
    document.getElementById('dlg-cancel').onclick = () => dlg.close();
    dlg.onclose = () => resolve(result);
    dlg.showModal();
  });

  document.addEventListener('submit', async (e) => {
    const f = e.target;
    if (!f.dataset || !f.dataset.confirmTitle) return;
    e.preventDefault();
    const yes = await window.confirmDialog({
      title: f.dataset.confirmTitle,
      text: f.dataset.confirmText || '',
      ok: f.dataset.confirmOk || 'Ya',
      danger: true,
    });
    if (yes) f.submit();
  });

  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-eye]');
    if (!b) return;
    const input = b.parentElement.querySelector('input');
    if (input) input.type = input.type === 'password' ? 'text' : 'password';
  });
})();
