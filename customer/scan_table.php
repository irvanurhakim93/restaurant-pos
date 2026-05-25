<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Scan QR Code</title>
</head>
<body>
  <h1>Scan QR Code</h1>
  <video id="preview" width="400" height="300" autoplay></video>
  <canvas id="snapshot" width="400" height="300" style="display:none;"></canvas>
  <button id="capture">Ambil Frame</button>

  <script>
    // buka kamera
    navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
      .then(stream => {
        document.getElementById('preview').srcObject = stream;
      })
      .catch(err => {
        console.error("Tidak bisa akses kamera:", err);
      });

    // ambil frame dan kirim ke PHP
    document.getElementById('capture').addEventListener('click', () => {
      const video = document.getElementById('preview');
      const canvas = document.getElementById('snapshot');
      const ctx = canvas.getContext('2d');
      ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

      const dataUrl = canvas.toDataURL('image/png');
      fetch('scan_qr_table_process.php', {
        method: 'POST',
        body: JSON.stringify({ image: dataUrl }),
        headers: { 'Content-Type': 'application/json' }
      })
      .then(res => res.text())
      .then(text => alert("Hasil QR: " + text));
    });
  </script>
</body>
</html>
