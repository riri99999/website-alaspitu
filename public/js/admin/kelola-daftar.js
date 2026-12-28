// Dipakai di Kelola Website: Jadwal Show dan Wahana
const $ = id => document.getElementById(id);

// Saklar di daftar dan di form selalu sama
$('saklarForm').onchange = e => $('saklarList').checked = e.target.checked;
$('saklarList').onchange = e => $('saklarForm').checked = e.target.checked;

// Hapus jam atau foto galeri
document.addEventListener('click', e => {
  e.target.closest('[data-hapus]')?.parentElement.remove();
});

if ($('tambahJam')) $('tambahJam').onclick = e => e.currentTarget.insertAdjacentHTML('beforebegin',
  '<div class="jam"><input type="time" name="jam[]" value="09:00"><button type="button" data-hapus aria-label="Hapus jam">✕</button></div>');

$('sampulFile').onchange = e => {
  const f = e.target.files[0];
  if (!f) return;
  $('sampulImg').src = URL.createObjectURL(f);
  $('sampulNama').textContent = f.name;
  $('flagSampul').value = 0;
};
$('hapusSampul').onclick = () => {
  $('sampulImg').removeAttribute('src');
  $('sampulFile').value = '';
  $('sampulNama').textContent = 'Belum ada foto';
  $('flagSampul').value = 1;
};
$('galeriFile').onchange = e => $('jumlahFoto').textContent = e.target.files.length + ' foto dipilih';

// Seret untuk mengubah urutan
let diseret;
$('daftar').addEventListener('dragstart', e => diseret = e.target.closest('.item'));
$('daftar').addEventListener('dragover', e => {
  e.preventDefault();
  const tujuan = e.target.closest('.item');
  if (!diseret || !tujuan || tujuan === diseret) return;
  const r = tujuan.getBoundingClientRect();
  tujuan[e.clientY > r.top + r.height / 2 ? 'after' : 'before'](diseret);
});
