document.querySelectorAll('form.hapus').forEach(f => f.onsubmit = () => confirm('Hapus data ini?'));
const cari = document.getElementById('cari');
if (cari) cari.oninput = () => document.querySelectorAll('tr.data').forEach(tr =>
  tr.hidden = !tr.textContent.toLowerCase().includes(cari.value.toLowerCase()));
document.querySelectorAll('.qty').forEach(i => i.oninput = () => {
  let t = 0;
  document.querySelectorAll('.qty').forEach(x => t += x.dataset.harga * x.value);
  document.getElementById('total').textContent = 'Rp ' + t.toLocaleString('id-ID');
});
