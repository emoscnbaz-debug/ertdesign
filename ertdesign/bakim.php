<?php
// Simple maintenance page
http_response_code(503);
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Bakımda - Site Yakında Açılacak</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#0b0b0d;color:#fff;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
    .box{text-align:center;max-width:720px;padding:24px}
    h1{font-size:28px;margin-bottom:8px}
    p{color:#cfcfcf}
  </style>
</head>
<body>
  <div class="box">
    <h1>Şu anda bakım çalışması yapıyoruz</h1>
    <p>Site üzerinde güncellemeler yapılıyor. Lütfen birkaç dakika sonra tekrar deneyin.</p>
  </div>
</body>
</html>
