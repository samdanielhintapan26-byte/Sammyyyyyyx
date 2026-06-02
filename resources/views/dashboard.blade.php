<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
  <div class="dashboard-wrap">
    <div class="dashboard-layout">
      <aside class="sidebar">
        <div class="card">
          <div style="display:flex;align-items:center;gap:12px">
            <div class="brand-badge" style="padding:10px">PD</div>
            <div>
              <strong>Sammy</strong>
            </div>
          </div>

          <nav class="nav">
            <a href="/dashboard"><i class="fas fa-home"></i> Dashboard</a>
            <a href="#"><i class="fas fa-users"></i> Users</a>
            <a href="#"><i class="fas fa-chart-line"></i> Reports</a>
            <a href="#"><i class="fas fa-cog"></i> Settings</a>
          </nav>
        </div>
      </aside>

      <main class="main">
        <div class="card header">
      
        <div style="display:flex;align-items:center;gap:12px">
          <button class="toggle-sidebar" aria-label="Toggle sidebar"><i class="fas fa-bars"></i></button>
          <div class="brand-badge">PinkDash</div>
        </div>
      <div>
        <h1 style="margin:0">Welcome back, Admin</h1>
        <div class="muted">Here's a quick overview of your site</div>
      </div>
      <div style="margin-left:auto;display:flex;gap:8px;align-items:center">
        <button class="btn-pink"><i class="fas fa-plus" style="margin-right:8px"></i>New</button>
        <button class="btn-pink" style="background:transparent;color:var(--pink-700);border:1px solid rgba(0,0,0,0.04)"><i class="fas fa-user"></i></button>
      </div>
    </div>

    <div class="grid">
      <div>
        <div class="card" style="margin-bottom:16px">
          <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
              <div class="small muted">Users</div>
              <div style="font-size:1.6rem;font-weight:700">1,482</div>
            </div>
            <div class="stat">
              <i class="fas fa-user fa-2x" style="color:var(--pink-700)"></i>
            </div>
          </div>
        </div>

        <div class="card">
          <h3 style="margin-top:0">Recent Activity</h3>
          <ul style="padding-left:18px;margin:0">
            <li class="small muted">User <strong>Jane</strong> signed up (2 hours ago)</li>
            <li class="small muted">Order #204 completed (4 hours ago)</li>
            <li class="small muted">Backup finished (yesterday)</li>
          </ul>
        </div>
      </div>

      <div>
        <div class="card">
          <h4 style="margin-top:0">Quick Actions</h4>
          <div style="display:flex;flex-direction:column;gap:8px">
            <button class="btn-pink"><i class="fas fa-envelope" style="margin-right:8px"></i>Send Newsletter</button>
            <button class="btn-pink" style="background:var(--pink-700)"><i class="fas fa-database" style="margin-right:8px"></i>Run Backup</button>
            <button style="padding:10px;border-radius:8px;border:1px solid #eee;background:#fff">Settings</button>
          </div>
        </div>

        <div class="card" style="margin-top:16px">
          <h4 style="margin-top:0">Storage</h4>
          <div class="small muted">12.4GB used of 50GB</div>
          <div style="height:10px;background:#f5f5f5;border-radius:6px;margin-top:8px;overflow:hidden">
            <div style="width:25%;height:100%;background:linear-gradient(90deg,var(--pink-300),var(--pink-500))"></div>
          </div>
        </div>
      </div>
    </div>
      </main>
    </div>
  </div>
</body>
</html>
