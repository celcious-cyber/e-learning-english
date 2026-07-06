<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buat Unit Baru - E-Learning English CMS</title>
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
    .admin-container {
      max-width: 600px;
      width: 100%;
      margin: 40px auto;
      padding: 0 24px;
    }
    .form-card {
      background-color: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: var(--border-radius-md);
      padding: 32px;
      box-shadow: var(--card-shadow);
    }
    .form-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-bottom: 20px;
    }
    .form-group label {
      font-size: 14px;
      font-weight: 600;
      color: var(--text-primary);
    }
    .form-control {
      width: 100%;
      height: 48px;
      padding: 0 16px;
      border-radius: var(--border-radius-sm);
      border: 1px solid var(--border-color);
      background-color: var(--bg-primary);
      color: var(--text-primary);
      font-family: var(--font-body);
      font-size: 15px;
      transition: all var(--transition-fast);
    }
    .form-control:focus {
      outline: none;
      border-color: var(--accent-primary);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 24px;
    }
    .checkbox-group label {
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
    }
    .checkbox-group input {
      width: 18px;
      height: 18px;
      cursor: pointer;
    }
    .btn-row {
      display: flex;
      gap: 16px;
      justify-content: flex-end;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="admin-navbar">
    <h1>
      <img src="/assets/icon.svg" alt="Al-Hikmah Logo" style="width: 32px; height: 32px;">
      E-Learning English CMS Admin
    </h1>
    <a href="{{ route('admin.dashboard') }}" style="color: #cbd5e1; text-decoration: none; font-size: 14px; font-weight: 500;">← Back to Dashboard</a>
  </nav>

  <!-- Form -->
  <div class="admin-container">
    <div class="dashboard-header" style="margin-bottom: 24px;">
      <h2 style="font-family: var(--font-heading); font-size: 28px; font-weight: 800;">Buat Unit Baru</h2>
    </div>

    <div class="form-card">
      <form method="POST" action="{{ route('admin.units.store') }}">
        @csrf

        <div class="form-group">
          <label for="title">Unit Title</label>
          <input type="text" id="title" name="title" class="form-control" placeholder="e.g. Unit 7: Public Places" required autofocus>
          @error('title')
            <span style="font-size: 12px; color: var(--error);">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="sort_order">Sort Order (Urutan Tampil)</label>
          <input type="number" id="sort_order" name="sort_order" class="form-control" value="0" min="0" required>
          @error('sort_order')
            <span style="font-size: 12px; color: var(--error);">{{ $message }}</span>
          @enderror
        </div>

        <div class="checkbox-group">
          <input type="checkbox" id="is_published" name="is_published" value="1" checked>
          <label for="is_published">Publish Unit (Langsung Tampilkan ke Santri)</label>
        </div>

        <div class="btn-row">
          <a href="{{ route('admin.dashboard') }}" class="btn-outline" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">Batal</a>
          <button type="submit" class="btn-primary">Buat & Lanjutkan</button>
        </div>
      </form>
    </div>
  </div>

  <footer style="margin-top: auto; border-top: 1px solid var(--border-color); padding: 20px 0; text-align: center; font-size: 13px; color: var(--text-secondary);">
    Pondok Modern Al-Hikmah Utan &bull; Admin CMS Panel
  </footer>

  <script>
    document.documentElement.setAttribute('data-theme', localStorage.getItem('alhikmah_emodule_theme') || 'light');
  </script>
</body>
</html>
