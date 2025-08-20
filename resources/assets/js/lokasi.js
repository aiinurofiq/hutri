/**
 *  Pages Authentication
 */
'use strict';

document.addEventListener('DOMContentLoaded', function () {
  (() => {
    const btn = document.getElementById('btnLokasi');
    const lokasiDiv = document.getElementById('lokasi');
    const errorDiv = document.getElementById('errorLokasi');
    const latSpan = document.getElementById('lat');
    const lonSpan = document.getElementById('lon');
    const jarakSpan = document.getElementById('jarak');

    const titikAbsen = { latitude: -7.9603014, longitude: 112.6088901 }; // Ganti sesuai lokasi
    const batasRadius = 100000; // 150

    btn.addEventListener('click', function () {
      if (!navigator.geolocation) {
        errorDiv.innerText = "Browser tidak mendukung geolokasi.";
        errorDiv.classList.remove('d-none');
        lokasiDiv.classList.add('d-none');
        return;
      }

      navigator.geolocation.getCurrentPosition(
        function (pos) {
          const lat = pos.coords.latitude;
          const lon = pos.coords.longitude;

          const jarak = hitungJarak(lat, lon, titikAbsen.latitude, titikAbsen.longitude);

          latSpan.innerText = lat;
          lonSpan.innerText = lon;
          jarakSpan.innerText = jarak.toFixed(2);

          lokasiDiv.classList.remove('d-none');
          errorDiv.classList.add('d-none');

          if (jarak > batasRadius) {
            Swal.fire('Gagal!', 'Anda berada diluar area venue Graha Tirta. Silakan kembali ke lokasi absen.', 'error');
            // alert("Anda berada di luar area yang ditentukan. Silakan kembali ke lokasi absen.");
          } else {
            Swal.fire('Berhasil!', 'Anda berada di venue Graha Tirta. Silakan melanjutkan absen.', 'success');
            tombol.style.display = 'inline';
          }
        },
        function (error) {
          let pesan = '';
          switch (error.code) {
            case error.PERMISSION_DENIED:
              pesan = "Izin lokasi ditolak. Harap izinkan fitur lokasi saat ini.";
              break;
            case error.POSITION_UNAVAILABLE:
              pesan = "Informasi lokasi tidak tersedia.";
              break;
            case error.TIMEOUT:
              pesan = "Permintaan lokasi terlalu lama.";
              break;
            default:
              pesan = "Terjadi kesalahan saat mengambil lokasi.";
          }
          errorDiv.innerText = pesan;
          errorDiv.classList.remove('d-none');
          lokasiDiv.classList.add('d-none');
        }
      );
    });

    function hitungJarak(lat1, lon1, lat2, lon2) {
      const R = 6371000; // Radius bumi dalam meter
      const rad = Math.PI / 180;
      const dLat = (lat2 - lat1) * rad;
      const dLon = (lon2 - lon1) * rad;

      const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(lat1 * rad) * Math.cos(lat2 * rad) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);

      const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
      return R * c;
    }


  })();
});
