<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>OSADS — @yield('title')</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    :root { --navy:#0f2c4c; --gold:#f0b429; --bg:#f4f6f9; --border:#d9e1ec; }
    * { box-sizing:border-box; margin:0; padding:0; font-family:"Segoe UI",sans-serif; }
    body { background:var(--bg); display:flex; min-height:100vh; color:#1e293b; }
    .sidebar { width:215px; background:var(--navy); color:#fff; display:flex; flex-direction:column; justify-content:space-between; }
    .brand { padding:18px 20px; font-size:20px; font-weight:700; border-bottom:1px solid rgba(255,255,255,.12); }
    .nav a { display:block; padding:12px 20px; color:#e2e8f0; text-decoration:none; font-size:14px; border-left:4px solid transparent; }
    .nav a.active { background:rgba(240,180,41,.18); color:var(--gold); font-weight:600; border-left-color:var(--gold); }
    .main { flex:1; display:flex; flex-direction:column; }
    .topbar { background:#fff; padding:16px 28px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; }
    .content { padding:24px 28px; max-width:1050px; }
    .card { background:#fff; border:1px solid var(--border); border-radius:6px; padding:20px; margin-bottom:20px; }
    .btn { background:var(--navy); color:#fff; border:none; padding:10px 18px; border-radius:5px; cursor:pointer; font-weight:600; }
    .btn-outline { background:#fff; border:1px solid #cbd5e1; padding:10px 18px; border-radius:5px; cursor:pointer; }
    input, select, textarea { width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:5px; margin-top:5px; margin-bottom:14px; }
    table { width:100%; border-collapse:collapse; font-size:13px; }
    th, td { text-align:left; padding:10px 8px; border-bottom:1px solid #eef2f6; }
    .badge { padding:3px 9px; border-radius:12px; font-size:11px; font-weight:600; }
    .Approved { background:#dcfce7; color:#166534; }
    .Pending { background:#fef3c7; color:#92400e; }
    .For\ Revision { background:#dbeafe; color:#1e40af; }
    .alert { background:#dcfce7; color:#166534; padding:10px 14px; border-radius:5px; margin-bottom:16px; font-size:13px; }
  </style>
</head>
<body>
  <aside class="sidebar">
    <div>
      <div class="brand">OSADS</div>
      <nav class="nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('accreditation') }}" class="{{ request()->routeIs('accreditation') ? 'active' : '' }}">Accreditation</a>
        <a href="{{ route('events') }}" class="{{ request()->routeIs('events') ? 'active' : '' }}">Events</a>
        <a href="{{ route('financial') }}" class="{{ request()->routeIs('financial') ? 'active' : '' }}">Financial</a>
        <a href="{{ route('records') }}" class="{{ request()->routeIs('records') ? 'active' : '' }}">Records & Reports</a>
      </nav>
    </div>
    <form method="POST" action="{{ route('logout') }}" style="padding:16px 20px;">
      @csrf
      <button type="submit" style="background:none;border:none;color:#cbd5e1;cursor:pointer;">Logout</button>
    </form>
  </aside>

  <div class="main">
    <header class="topbar">
      <h2 style="color:var(--navy);font-size:20px;">@yield('title')</h2>
      <span style="font-size:13px;color:#64748b;">{{ $org->name ?? 'Sample Student Organization' }}</span>
    </header>
    <main class="content">
      @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
      @endif
      @yield('content')
    </main>
  </div>
</body>
</html>