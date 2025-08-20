/**
 *  Pages Authentication
 */
'use strict';

document.addEventListener('DOMContentLoaded', function () {
  (() => {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const preview = document.getElementById('preview');
    const cameraSelect = document.getElementById('cameraSelect');
    let currentStream;

    async function getCameras() {
      const devices = await navigator.mediaDevices.enumerateDevices();
      const videoDevices = devices.filter(d => d.kind === 'videoinput');
      cameraSelect.innerHTML = '';
      videoDevices.forEach((device, i) => {
        const option = document.createElement('option');
        option.value = device.deviceId;
        option.text = device.label || `Kamera ${i + 1}`;
        cameraSelect.appendChild(option);
      });
    }

    async function startCamera(deviceId) {
      if (currentStream) {
        currentStream.getTracks().forEach(track => track.stop());
      }

      const constraints = {
        video: { deviceId: deviceId ? { exact: deviceId } : undefined }
      };

      try {
        currentStream = await navigator.mediaDevices.getUserMedia(constraints);
        video.srcObject = currentStream;
      } catch (err) {
        console.error('Gagal mengakses kamera:', err.name);

        captureBtn.style.display = 'none';

        if (err.name === 'NotAllowedError') {
          Swal.fire('Izin Kamera Ditolak', 'Silakan aktifkan izin kamera di browser.', 'error');
        } else if (err.name === 'NotFoundError') {
          Swal.fire('Kamera Tidak Ditemukan', 'Tidak ada perangkat kamera yang tersedia.', 'warning');
        } else {
          Swal.fire('Kesalahan Kamera', `Error: ${err.name}`, 'error');
        }
      }

    }

    cameraSelect.addEventListener('change', () => {
      startCamera(cameraSelect.value);
    });

    document.getElementById('captureBtn').addEventListener('click', () => {
      canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
      const dataURL = canvas.toDataURL('image/jpeg');
      preview.src = dataURL;
      preview.style.display = 'block';
      tombol.style.display = 'inline';
      document.getElementById('imageData').value = dataURL;
    });

    // document.getElementById('uploadForm').addEventListener('submit', async (e) => {
    //   e.preventDefault();
    //   const formData = new FormData(e.target);
    //   const response = await fetch(uploadForm.getAttribute('action'), {
    //       method: 'POST',
    //       headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
    //       body: formData
    //     });

    //   const result = await response.json();
    //   console.log(result)
    //   Swal.fire('Berhasil!', result.message, 'success');
    // });

    document.getElementById('uploadForm').addEventListener('submit', async (e) => {
      e.preventDefault();

      const formData = new FormData(e.target);

      const confirm = await Swal.fire({
        title: 'Yakin ingin mengunggah?',
        text: 'Pastikan foto sudah sesuai sebelum diunggah.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, unggah!',
        cancelButtonText: 'Batal'
      });

      if (confirm.isConfirmed) {
        try {
          const response = await fetch(uploadForm.getAttribute('action'), {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
          });

          const result = await response.json();
          console.log(result);
          Swal.fire({
            title: 'Berhasil!',
            text: 'Foto berhasil diunggah.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
          }).then(() => {
            window.location.href = '/'; // arahkan ke home
          });

        } catch (error) {
          console.error('Upload gagal:', error);
          Swal.fire('Gagal!', 'Terjadi kesalahan saat upload.', 'error');
        }
      } else {
        Swal.fire('Dibatalkan', 'Foto tidak jadi diunggah.', 'info');
      }
    });


    getCameras().then(() => startCamera());



  })();
});
