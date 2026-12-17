/* Simpanin - pengiriman laporan konten ke PostgreSQL. */
(function () {
  'use strict';
  const S = window.Simpanin;
  if (!S) return;
  const $ = S.$;

  const form = $('form-lapor');
  const nama = $('lap-nama');
  const email = $('lap-email');
  const tautan = $('lap-tautan');
  const alasan = $('lap-alasan');
  const ket = $('lap-ket');
  const hitung = $('hitung-ket');
  const pesan = $('lap-sukses');
  const infoOtomatis = $('lap-otomatis');
  const tombol = form.querySelector('button[type="submit"]');

  const peta = {
    nama: 'lap-nama', email: 'lap-email', tautan: 'lap-tautan',
    alasan: 'lap-alasan', ket: 'lap-ket', setuju: 'lap-setuju'
  };

  function isiOtomatis(pengguna) {
    if (pengguna) {
      nama.value = pengguna.nama || '';
      email.value = pengguna.email || '';
      nama.readOnly = true;
      email.readOnly = true;
      infoOtomatis.hidden = false;
      S.terapkanGalat({ nama: 'lap-nama', email: 'lap-email' }, {});
    } else {
      if (nama.readOnly || email.readOnly) {
        nama.value = '';
        email.value = '';
      }
      nama.readOnly = false;
      email.readOnly = false;
      infoOtomatis.hidden = true;
    }
  }

  function tampilPesan(teks, berhasil) {
    pesan.textContent = teks;
    pesan.hidden = false;
    pesan.classList.toggle('pesan-error', !berhasil);
    pesan.setAttribute('role', berhasil ? 'status' : 'alert');
  }

  ket.addEventListener('input', function () {
    hitung.textContent = String(ket.value.length);
  });

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    pesan.hidden = true;

    const data = {
      nama: nama.value.trim(),
      email: email.value.trim(),
      tautan: tautan.value.trim(),
      alasan: alasan.value,
      keterangan: ket.value.trim(),
      setuju: $('lap-setuju').checked
    };
    const galat = validasiLaporan(data);
    const pertama = S.terapkanGalat(peta, galat);
    if (pertama) {
      $(peta[pertama]).focus();
      return;
    }

    tombol.disabled = true;
    const teksTombol = tombol.textContent;
    tombol.textContent = 'Mengirim...';
    try {
      const respons = await fetch('api/laporan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(data)
      });
      let hasil;
      try {
        hasil = await respons.json();
      } catch (_) {
        throw new Error('Server tidak mengirim jawaban yang valid. Pastikan PHP berjalan melalui XAMPP.');
      }
      if (!respons.ok || !hasil.ok) {
        throw new Error(hasil.pesan || 'Laporan gagal disimpan.');
      }

      tampilPesan(
        'Terima kasih. ' + hasil.pesan +
        (hasil.id_laporan ? ' Nomor laporan: #' + hasil.id_laporan + '.' : ''),
        true
      );
      form.reset();
      hitung.textContent = '0';
      isiOtomatis(S.pengguna());
    } catch (err) {
      tampilPesan(err.message || 'Tidak dapat mengirim laporan. Periksa koneksi server.', false);
    } finally {
      tombol.disabled = false;
      tombol.textContent = teksTombol;
    }
  });

  S.pasang(isiOtomatis);
})();
