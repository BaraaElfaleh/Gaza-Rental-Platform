// Delete confirmation dialog
document.addEventListener('submit', (e) => {
  const form = e.target;
  if (form.dataset.confirm && !form.dataset.ok) {
    e.preventDefault();
    const d = document.createElement('dialog');
    d.className = 'confirm';
    d.innerHTML = '<p></p><div><button class="btn btn-outline"></button><button class="btn btn-danger"></button></div>';
    d.querySelector('p').textContent = form.dataset.confirm;
    const [no, yes] = d.querySelectorAll('button');
    no.textContent = form.dataset.no;
    yes.textContent = form.dataset.yes;
    no.onclick = () => d.close();
    yes.onclick = () => { form.dataset.ok = 1; form.requestSubmit(); };
    d.onclose = () => d.remove();
    document.body.append(d);
    d.showModal();
    return;
  }
  // Block double submits
  if (form.method === 'post') form.querySelectorAll('button').forEach((b) => (b.disabled = true));
});

// Image drop zone with preview
document.querySelectorAll('.dropzone').forEach((zone) => {
  const input = zone.querySelector('input');
  const img = zone.querySelector('img');
  input.addEventListener('change', () => {
    if (!input.files[0]) return;
    img.src = URL.createObjectURL(input.files[0]);
    img.hidden = false;
  });
  ['dragover', 'dragleave', 'drop'].forEach((type) => zone.addEventListener(type, (e) => {
    e.preventDefault();
    zone.classList.toggle('over', type === 'dragover');
    if (type === 'drop' && e.dataTransfer.files[0]?.type.startsWith('image/')) {
      input.files = e.dataTransfer.files;
      input.dispatchEvent(new Event('change'));
    }
  }));
});
