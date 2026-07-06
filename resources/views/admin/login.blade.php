<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - E-Learning English CMS</title>
  <link rel="stylesheet" href="/css/student.css">
  <link rel="icon" type="image/svg+xml" href="/assets/icon.svg">
  <style>
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: linear-gradient(135deg, #0b0f19, #0e172a);
      color: #f8fafc;
    }
    .login-container {
      width: 100%;
      max-width: 420px;
      padding: 40px;
      background-color: #111827;
      border: 1px solid #1f2937;
      border-radius: var(--border-radius-md);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.4);
      display: flex;
      flex-direction: column;
      gap: 24px;
    }
    .login-header {
      text-align: center;
    }
    .login-logo {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
      border-radius: var(--border-radius-sm);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      color: white;
      font-size: 24px;
      margin-bottom: 16px;
    }
    .login-header h2 {
      font-family: var(--font-heading);
      font-size: 24px;
      font-weight: 700;
    }
    .login-header p {
      font-size: 13px;
      color: var(--sidebar-text-secondary);
      margin-top: 4px;
    }
    .form-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .form-group label {
      font-size: 13px;
      font-weight: 600;
      color: #94a3b8;
    }
    .form-control {
      width: 100%;
      height: 48px;
      padding: 0 16px;
      border-radius: var(--border-radius-sm);
      border: 1px solid #1f2937;
      background-color: #1f2937;
      color: white;
      font-family: var(--font-body);
      font-size: 15px;
      transition: all var(--transition-fast);
    }
    .form-control:focus {
      outline: none;
      border-color: var(--accent-primary);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .error-msg {
      font-size: 12px;
      color: var(--error);
      margin-top: 4px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-header">
      <img class="login-logo" src="/assets/icon.svg" alt="Al-Hikmah Logo" style="background: none; padding: 4px;">
      <h2>CMS Admin Login</h2>
      <p>Pondok Modern Al-Hikmah Utan</p>
    </div>

    <form method="POST" action="{{ route('admin.login') }}" style="display: flex; flex-direction: column; gap: 20px;">
      @csrf

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@alhikmah.sch.id">
        @error('email')
          <span class="error-msg">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
        @error('password')
          <span class="error-msg">{{ $message }}</span>
        @enderror
      </div>

      <button type="submit" class="btn-primary" style="justify-content: center; height: 48px; font-size: 16px;">
        Sign In
      </button>
    </form>
    
    <div style="text-align: center;">
      <a href="{{ route('student.how-to-use') }}" style="color: var(--sidebar-text-secondary); text-decoration: none; font-size: 13px;">
        ← Back to Learning View
      </a>
    </div>
  </div>
</body>
</html>
