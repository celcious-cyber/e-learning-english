<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Unit: {{ $unit->title }} - E-Learning English CMS</title>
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
      max-width: 1100px;
      width: 100%;
      margin: 40px auto;
      padding: 0 24px;
    }
    .dashboard-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
    }
    .dashboard-header h2 {
      font-family: var(--font-heading);
      font-size: 28px;
      font-weight: 800;
    }
    .form-card {
      background-color: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: var(--border-radius-md);
      padding: 32px;
      box-shadow: var(--card-shadow);
      margin-bottom: 32px;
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
    textarea.form-control {
      height: 120px;
      padding: 16px;
    }
    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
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
    .section-title {
      font-family: var(--font-heading);
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 24px;
      border-bottom: 1px solid var(--border-color);
      padding-bottom: 10px;
      color: var(--accent-primary);
    }
    .vocab-table, .quiz-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 24px;
    }
    .vocab-table th, .vocab-table td, .quiz-table th, .quiz-table td {
      border: 1px solid var(--border-color);
      padding: 12px 16px;
      font-size: 14px;
    }
    .vocab-table th, .quiz-table th {
      background-color: var(--bg-primary);
      font-weight: 700;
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

  <!-- Edit Container -->
  <div class="admin-container">
    @if(session('success'))
      <div class="alert-success">
        {{ session('success') }}
      </div>
    @endif

    <div class="dashboard-header">
      <div>
        <h2>Edit Unit Content</h2>
        <p style="color: var(--text-secondary); font-size: 14px;">Mengelola data unit: <strong>{{ $unit->title }}</strong></p>
      </div>
      
      <div class="unit-tabs">
        <button class="tab-btn active" id="tab-btn-settings" onclick="switchEditTab('settings')">Settings</button>
        <button class="tab-btn" id="tab-btn-vocab" onclick="switchEditTab('vocab')">Vocabulary ({{ $unit->vocabularies->count() }})</button>
        <button class="tab-btn" id="tab-btn-passage" onclick="switchEditTab('passage')">Reading Passage</button>
        <button class="tab-btn" id="tab-btn-quiz" onclick="switchEditTab('quiz')">Quizzes ({{ $unit->quizzes->count() }})</button>
      </div>
    </div>

    <!-- TAB 1: General Settings -->
    <div class="tab-content active" id="tab-settings">
      <div class="form-card">
        <h3 class="section-title">Unit Settings</h3>
        <form method="POST" action="{{ route('admin.units.update', $unit->id) }}">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label for="title">Unit Title</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ $unit->title }}" required>
          </div>

          <div class="form-group">
            <label for="sort_order">Sort Order (Urutan Tampil)</label>
            <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ $unit->sort_order }}" required>
          </div>

          <div class="checkbox-group">
            <input type="checkbox" id="is_published" name="is_published" value="1" {{ $unit->is_published ? 'checked' : '' }}>
            <label for="is_published">Publish Unit (Langsung Tampilkan ke Santri)</label>
          </div>

          <button type="submit" class="btn-primary">Update Settings</button>
        </form>
      </div>
    </div>

    <!-- TAB 2: Vocabulary Management -->
    <div class="tab-content" id="tab-vocab">
      <!-- Vocabulary Table -->
      <div class="form-card">
        <h3 class="section-title">Daftar Kosakata</h3>
        @if($unit->vocabularies->count() > 0)
          <table class="vocab-table">
            <thead>
              <tr>
                <th>Word</th>
                <th>POS</th>
                <th>Meaning (Indonesian)</th>
                <th>Example Sentence</th>
                <th style="width: 100px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($unit->vocabularies as $v)
                <tr>
                  <td><strong>{{ $v->word }}</strong></td>
                  <td><span class="vocab-pos" style="padding: 2px 6px;">{{ $v->part_of_speech }}</span></td>
                  <td>{{ $v->meaning }}</td>
                  <td style="font-size: 13px; font-style: italic;">"{{ $v->example }}"</td>
                  <td>
                    <form method="POST" action="{{ route('admin.vocabularies.destroy', $v->id) }}" onsubmit="return confirm('Hapus kosakata ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-outline" style="padding: 4px 8px; font-size: 12px; color: var(--error); border-color: rgba(239,68,68,0.2); background: none;">🗑️ Delete</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <p style="color: var(--text-secondary); margin-bottom: 24px;">Belum ada kosakata di unit ini.</p>
        @endif

        <h3 class="section-title" style="margin-top: 40px;">+ Tambah Kosakata Baru</h3>
        <form method="POST" action="{{ route('admin.vocabularies.store', $unit->id) }}">
          @csrf
          <div style="display: grid; grid-template-columns: 2fr 1fr 2fr; gap: 16px; margin-bottom: 16px;">
            <div class="form-group" style="margin: 0;">
              <label for="word">Word (English)</label>
              <input type="text" id="word" name="word" class="form-control" required placeholder="e.g. Mosque">
            </div>
            <div class="form-group" style="margin: 0;">
              <label for="part_of_speech">POS</label>
              <input type="text" id="part_of_speech" name="part_of_speech" class="form-control" required placeholder="e.g. noun">
            </div>
            <div class="form-group" style="margin: 0;">
              <label for="meaning">Meaning (Indonesian)</label>
              <input type="text" id="meaning" name="meaning" class="form-control" required placeholder="e.g. Masjid">
            </div>
          </div>
          <div class="form-group">
            <label for="example">Example Sentence</label>
            <input type="text" id="example" name="example" class="form-control" required placeholder="e.g. We pray together in the mosque.">
          </div>
          <button type="submit" class="btn-primary">+ Tambahkan Kosakata</button>
        </form>
      </div>
    </div>

    <!-- TAB 3: Reading Passage Management -->
    <div class="tab-content" id="tab-passage">
      <div class="form-card">
        <h3 class="section-title">Reading Passage (Konteks Bacaan)</h3>
        <form method="POST" action="{{ route('admin.passage.update', $unit->id) }}">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label for="passage_title">Passage Title</label>
            <input type="text" id="passage_title" name="title" class="form-control" value="{{ $unit->passage->title ?? '' }}" required placeholder="e.g. Clean Environment, Healthy Mind">
          </div>

          <div class="form-group">
            <label for="passage_text">Passage Body Text</label>
            <textarea id="passage_text" name="text" class="form-control" style="height: 250px;" required placeholder="Life in the **dormitory** at Pondok Modern... ...">{{ $unit->passage->text ?? '' }}</textarea>
            <span style="font-size: 12px; color: var(--text-secondary); line-height: 1.4;">
              💡 <strong>Petunjuk Penulisan:</strong> Gunakan tanda bintang ganda `**kosakata**` pada kata-kata penting yang terdaftar di tab **Vocabulary** (contoh: `**dormitory**`). Santri akan dapat mengarahkan kursor/hover ke kata tersebut di teks untuk menampilkan artinya secara otomatis.
            </span>
          </div>

          <button type="submit" class="btn-primary">Simpan Bacaan</button>
        </form>
      </div>
    </div>

    <!-- TAB 4: Quiz Assessment Management -->
    <div class="tab-content" id="tab-quiz">
      <div class="form-card">
        <h3 class="section-title">Daftar Pertanyaan Kuis</h3>
        @if($unit->quizzes->count() > 0)
          @foreach($unit->quizzes as $idx => $q)
            <div style="background-color: var(--bg-primary); border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; margin-bottom: 16px;">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                <strong>Pertanyaan {{ $idx + 1 }}:</strong>
                <form method="POST" action="{{ route('admin.quizzes.destroy', $q->id) }}" onsubmit="return confirm('Hapus pertanyaan ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" style="background: none; border: none; color: var(--error); cursor: pointer; font-size: 13px;">🗑️ Delete</button>
                </form>
              </div>
              <p style="margin-bottom: 12px; font-weight: 500;">{{ $q->question }}</p>
              
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px 16px; margin-bottom: 12px; font-size: 13px;">
                @foreach($q->options as $oIdx => $opt)
                  <div style="padding: 6px 12px; border-radius: 4px; background-color: {{ $oIdx === $q->answer ? 'rgba(16, 185, 129, 0.1)' : 'var(--bg-secondary)' }}; border: 1px solid {{ $oIdx === $q->answer ? 'var(--success)' : 'var(--border-color)' }}">
                    <strong>{{ chr(65 + $oIdx) }}.</strong> {{ $opt }}
                  </div>
                @endforeach
              </div>
              <p style="font-size: 12px; color: var(--text-secondary);"><strong>Penjelasan:</strong> {{ $q->explanation }}</p>
            </div>
          @endforeach
        @else
          <p style="color: var(--text-secondary); margin-bottom: 24px;">Belum ada soal kuis di unit ini.</p>
        @endif

        <h3 class="section-title" style="margin-top: 40px;">+ Tambah Pertanyaan Kuis Baru</h3>
        <form method="POST" action="{{ route('admin.quizzes.store', $unit->id) }}">
          @csrf
          <div class="form-group">
            <label for="question">Question Text</label>
            <input type="text" id="question" name="question" class="form-control" required placeholder="e.g. What is the English word for 'Asrama'?">
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div class="form-group" style="margin: 0;">
              <label for="option_a">Option A</label>
              <input type="text" id="option_a" name="options[]" class="form-control" required placeholder="Choice A">
            </div>
            <div class="form-group" style="margin: 0;">
              <label for="option_b">Option B</label>
              <input type="text" id="option_b" name="options[]" class="form-control" required placeholder="Choice B">
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div class="form-group" style="margin: 0;">
              <label for="option_c">Option C</label>
              <input type="text" id="option_c" name="options[]" class="form-control" required placeholder="Choice C">
            </div>
            <div class="form-group" style="margin: 0;">
              <label for="option_d">Option D</label>
              <input type="text" id="option_d" name="options[]" class="form-control" required placeholder="Choice D">
            </div>
          </div>

          <div class="form-group">
            <label for="answer">Correct Answer</label>
            <select id="answer" name="answer" class="form-control" required>
              <option value="0">Option A</option>
              <option value="1">Option B</option>
              <option value="2">Option C</option>
              <option value="3">Option D</option>
            </select>
          </div>

          <div class="form-group">
            <label for="explanation">Explanation (Kunci Jawaban & Pembahasan)</label>
            <input type="text" id="explanation" name="explanation" class="form-control" required placeholder="e.g. 'Dormitory' translates to 'Asrama' in Indonesian.">
          </div>

          <button type="submit" class="btn-primary">+ Tambah Soal Kuis</button>
        </form>
      </div>
    </div>

  </div>

  <footer style="margin-top: auto; border-top: 1px solid var(--border-color); padding: 20px 0; text-align: center; font-size: 13px; color: var(--text-secondary);">
    Pondok Modern Al-Hikmah Utan &bull; Admin CMS Panel
  </footer>

  <script>
    // Load theme
    document.documentElement.setAttribute('data-theme', localStorage.getItem('alhikmah_emodule_theme') || 'light');

    // Tab toggler in admin panel
    window.switchEditTab = function(tabName) {
      document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
      
      document.getElementById(`tab-btn-${tabName}`).classList.add('active');
      document.getElementById(`tab-${tabName}`).classList.add('active');
      
      // Save tab to localstorage so it stays on page reload
      localStorage.setItem('alhikmah_cms_active_tab', tabName);
    };

    // Load active tab on page load
    document.addEventListener('DOMContentLoaded', () => {
      const activeCmsTab = localStorage.getItem('alhikmah_cms_active_tab') || 'settings';
      switchEditTab(activeCmsTab);
    });
  </script>
</body>
</html>
