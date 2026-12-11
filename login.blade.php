<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>OSADS — Sign In</title>
  <style>
    body { background:#f4f6f9; display:flex; align-items:center; justify-content:center; min-height:100vh; font-family:"Segoe UI",sans-serif; margin:0; }
    .card { width:390px; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 8px 24px rgba(15,44,76,.12); }
    .header { background:#0f2c4c; color:#fff; padding:26px; text-align:center; border-bottom:4px solid #f0b429; }
    .body { padding:26px; }
    input { width:100%; box-sizing:border-box; padding:10px; margin-bottom:12px; border:1px solid #cbd5e1; border-radius:5px; }
    button { width:100%; padding:10px; background:#0f2c4c; color:#fff; border:none; border-radius:5px; font-weight:600; cursor:pointer; }
  </style>
</head>
<body>
  <div class="card">
    <div class="header">
      <h1 style="margin:0 0 6px;">OSADS</h1>
      <p style="margin:0;font-size:12px;color:#cbd5e1;">Automated Student Organization Event and Accreditation Management System</p>
    </div>
    <div class="body">
      <h2 style="text-align:center;color:#0f2c4c;margin:0 0 4px;">Welcome to OSADS</h2>
      <p style="text-align:center;color:#64748b;font-size:13px;margin:0 0 18px;">Sign in to continue</p>
      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Sign In</button>
      </form>
      <p style="text-align:center;font-size:11px;color:#64748b;margin-top:16px;">Catanduanes State University</p>
    </div>
  </div>
</body>
</html>