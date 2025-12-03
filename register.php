<?php
// register.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Laundry Online</title>
  <style>
    label{display:block;margin-top:8px}
    input,select,textarea{width:300px;padding:6px}
    .small{font-size:0.9em;color:#666}
    .msg{font-size:0.9em;margin-left:6px}
  </style>
</head>
<body>
  <h2>Registrasi Akun Laundry</h2>
  <form id="formReg" method="post" action="register_process.php" enctype="multipart/form-data">
    <label>Username
      <input name="username" id="username" required>
      <span id="u_msg" class="msg"></span>
    </label>

    <label>Email
      <input name="email" id="email" type="email" required>
      <span id="e_msg" class="msg"></span>
    </label>

    <label>Password
      <input name="password" id="password" type="password" required>
      <div class="small">Gunakan minimal 6 karakter</div>
    </label>

    <label>Nama lengkap
      <input name="fullname">
    </label>

    <label>Phone
      <input name="phone">
    </label>

    <label>Alamat (optional)
      <textarea name="address" rows="3"></textarea>
    </label>

    <label>Foto profil (jpg/png ≤2MB)
      <input name="photo" type="file" accept="image/*">
    </label>

    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng">

    <button type="submit">Daftar</button>
  </form>

  <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>

<script>
const baseCheck = 'check_user.php';
document.getElementById('username').addEventListener('input', async (e)=>{
  const v = e.target.value.trim();
  const el = document.getElementById('u_msg');
  if(v.length < 3){ el.textContent=''; return; }
  const res = await fetch(baseCheck+'?type=username&val='+encodeURIComponent(v));
  const j = await res.json();
  el.textContent = j.exists ? 'Sudah dipakai' : 'Tersedia';
});

document.getElementById('email').addEventListener('input', async (e)=>{
  const v = e.target.value.trim();
  const el = document.getElementById('e_msg');
  if(!v.includes('@')){ el.textContent=''; return; }
  const res = await fetch(baseCheck+'?type=email&val='+encodeURIComponent(v));
  const j = await res.json();
  el.textContent = j.exists ? 'Sudah dipakai' : 'Tersedia';
});

// geolocation
if(navigator.geolocation){
  navigator.geolocation.getCurrentPosition(pos=>{
    document.getElementById('lat').value = pos.coords.latitude;
    document.getElementById('lng').value = pos.coords.longitude;
  }, err=>{
    console.log('geolocation denied or error', err);
  });
}
</script>
</body>
</html>
