<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - E-Learning English CMS</title>
  <link rel="stylesheet" href="/css/student.css">
  <link rel="icon" type="image/svg+xml" href="/assets/icon.svg">
  <style>
    body {
      background-color: var(--bg-primary);
      color: var(--text-primary);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .admin-navbar {
      height: 70px;
      background-color: #0f172a;
      color: white;
      padding: 0 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .admin-navbar h1 {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .admin-navbar-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    .admin-user-info {
      font-size: 14px;
      color: #94a3b8;
    }
    .admin-container {
      max-width: 1200px;
      width: 100%;
      margin: 40px auto;
      padding: 0 24px;
      flex: 1;
    }
    .dashboard-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 32px;
    }
    .dashboard-header h2 {
      font-family: var(--font-heading);
      font-size: 28px;
      font-weight: 800;
    }
    .table-card {
      background-color: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: var(--border-radius-md);
      overflow: hidden;
      box-shadow: var(--card-shadow);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }
    th, td {
      padding: 16px 24px;
      border-bottom: 1px solid var(--border-color);
    }
    th {
      background-color: rgba(0, 0, 0, 0.02);
      font-weight: 700;
      color: var(--text-secondary);
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    [data-theme="dark"] th {
      background-color: rgba(255, 255, 255, 0.02);
    }
    tr:last-child td {
      border-bottom: none;
    }
    .badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }
    .badge-success {
      background-color: rgba(16, 185, 129, 0.15);
      color: var(--success);
    }
    .badge-secondary {
      background-color: var(--border-color);
      color: var(--text-secondary);
    }
    .actions-cell {
      display: flex;
      gap: 12px;
    }
    .alert-success {
      background-color: rgba(16, 185, 129, 0.1);
      border: 1px solid var(--success);
      color: var(--success);
      padding: 16px;
      border-radius: var(--border-radius-sm);
      margin-bottom: 24px;
      font-size: 14px;
      font-weight: 500;
    }
  </style>
</head>
<body>

  <nav class="admin-navbar">
    <h1>
      <img src="/assets/icon.svg" alt="Al-Hikmah Logo" style="width: 32px; height: 32px;">
      E-Learning English CMS
    </h1>
    <div class="admin-navbar-right">
      <span class="admin-user-info">Logged in as <strong>{{ Auth::user()->name }}</strong></span>
      <a href="{{ route('student.how-to-use') }}" target="_blank" style="color: #cbd5e1; text-decoration: none; font-size: 14px; font-weight: 500;">👁️ View Portal</a>
      <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
        @csrf
        <button type="submit" class="btn-outline" style="padding: 6px 14px; font-size: 12px; color: white; border-color: rgba(255,255,255,0.2); background: none;">Logout</button>
      </form>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="admin-container">
    @if(session('success'))
      <div class="alert-success">
        {{ session('success') }}
      </div>
    @endif

    <div class="dashboard-header">
      <div>
        <h2>Learning Units</h2>
        <p style="color: var(--text-secondary); font-size: 14px;">Kelola materi pembelajaran, daftar kosakata, teks bacaan, dan kuis.</p>
      </div>
      <a href="{{ route('admin.units.create') }}" class="btn-primary">
        + Buat Unit Baru
      </a>
    </div>

    <!-- Units Table -->
    <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>Order</th>
            <th>Title</th>
            <th>Slug</th>
            <th>Vocab Count</th>
            <th>Quiz Count</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($units as $u)
            <tr>
              <td style="font-weight: bold; width: 60px;">{{ $u->sort_order }}</td>
              <td><strong>{{ $u->title }}</strong></td>
              <td><code style="background-color: var(--bg-primary); padding: 2px 6px; border-radius: 4px; font-size: 13px;">{{ $u->slug }}</code></td>
              <td>{{ $u->vocabularies_count }} words</td>
              <td>{{ $u->quizzes_count }} questions</td>
              <td>
                @if($u->is_published)
                  <span class="badge badge-success">Published</span>
                @else
                  <span class="badge badge-secondary">Draft</span>
                @endif
              </td>
              <td class="actions-cell">
                <a href="{{ route('admin.units.edit', $u->id) }}" class="btn-outline" style="padding: 6px 14px; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                  ✏️ Edit Content
                </a>
                <form method="POST" action="{{ route('admin.units.destroy', $u->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit ini beserta seluruh kosakata, bacaan, dan kuis di dalamnya?')" style="margin: 0;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-outline" style="padding: 6px 14px; font-size: 13px; color: var(--error); border-color: rgba(239, 68, 68, 0.2); background: none;">
                    🗑️ Delete
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-secondary);">Belum ada unit pembelajaran. Klik "Buat Unit Baru" di atas.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <footer style="margin-top: auto; border-top: 1px solid var(--border-color); padding: 20px 0; text-align: center; font-size: 13px; color: var(--text-secondary);">
    Pondok Modern Al-Hikmah Utan &bull; Admin CMS Panel
  </footer>

  <script>
    // System Theme Listener (light/dark)
    document.documentElement.setAttribute('data-theme', localStorage.getItem('alhikmah_emodule_theme') || 'light');
  </script>
</body>
</html>
