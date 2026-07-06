@extends('layouts.student')

@section('title', $unit->title)

@section('content')
<section class="view-section">
  <!-- Unit Info Header -->
  <div class="unit-header-card">
    <div>
      <h2>{{ $unit->title }}</h2>
      <p id="unit-completion-message">Memuat status unit...</p>
    </div>
    <div class="unit-tabs">
      <button class="tab-btn active" id="tab-btn-vocab" onclick="switchTab('vocab')">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        Vocabulary
      </button>
      <button class="tab-btn" id="tab-btn-context" onclick="switchTab('context')">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        Reading Context
      </button>
      <button class="tab-btn" id="tab-btn-quiz" onclick="switchTab('quiz')">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        Quiz Assessment
      </button>
    </div>
  </div>

  <!-- Tab Content 1: Vocabulary List -->
  <div class="tab-content active" id="tab-vocab">
    <div class="vocabulary-controls">
      <div class="search-input-wrapper">
        <span class="search-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
        <input type="text" class="search-input" id="vocab-search" placeholder="Cari kosakata..." oninput="filterVocabulary()">
      </div>
    </div>
    <div class="vocab-grid" id="vocab-cards-grid">
      @forelse($unit->vocabularies as $v)
        <div class="vocab-card" data-word="{{ strtolower($v->word) }}">
          <div class="vocab-card-header">
            <span class="vocab-word">{{ $v->word }}</span>
            <button class="vocab-audio-btn" aria-label="Play pronunciation" onclick="speakWord('{{ addslashes($v->word) }}')">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>
            </button>
          </div>
          <span class="vocab-pos">{{ $v->part_of_speech }}</span>
          <span class="vocab-meaning">{{ $v->meaning }}</span>
          <p class="vocab-example">
            <strong>Example:</strong><br>
            "{{ $v->example }}"
          </p>
        </div>
      @empty
        <p>Belum ada kosakata untuk unit ini.</p>
      @endforelse
    </div>
  </div>

  <!-- Tab Content 2: Reading Context -->
  <div class="tab-content" id="tab-context">
    <div class="context-layout">
      <div class="context-passage-panel">
        <h3>{{ $unit->passage->title ?? 'Reading context' }}</h3>
        <div class="passage-text">
          <p id="passage-processed-text">Memuat bacaan...</p>
        </div>
      </div>
      <div class="context-sidebar-panel">
        <div class="sidebar-info-card">
          <h4>🎯 Vocabulary Check</h4>
          <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 12px;">Temukan kosakata berikut di dalam teks dan arahkan kursor untuk mempelajari maknanya:</p>
          <div id="passage-vocabulary-checklist">
            @foreach($unit->vocabularies as $idx => $v)
              <div class="checklist-item" id="checklist-item-{{ $idx }}" onclick="toggleChecklistItem({{ $idx }})">
                <div class="checklist-checkbox" id="checkbox-{{ $idx }}">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <span><strong>{{ $v->word }}</strong> ({{ $v->part_of_speech }})</span>
              </div>
            @endforeach
          </div>
        </div>
        <div class="audio-guide-card">
          <h4 style="font-family: var(--font-heading); font-size: 15px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
            English Pronunciation
          </h4>
          <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5;">Gunakan tombol speaker 🔊 di tab <strong>Vocabulary</strong> untuk mendengarkan pengucapan bahasa Inggris yang baik dan benar.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Tab Content 3: Quiz Assessment -->
  <div class="tab-content" id="tab-quiz">
    <div class="quiz-container" id="quiz-viewport">
      <!-- Quiz will render dynamically in javascript -->
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
  // Data Bindings from SQLite Database
  const VOCABULARY_LIST = @json($unit->vocabularies);
  const PASSAGE_DATA = @json($unit->passage);
  const QUIZ_LIST = @json($unit->quizzes);
  const CURRENT_UNIT_SLUG = "{{ $unit->slug }}";
  
  @php
    $nextUnit = $units->where('sort_order', '>', $unit->sort_order)->first();
    $nextRoute = $nextUnit ? route('student.unit', $nextUnit->slug) : route('student.how-to-use');
  @endphp
  const NEXT_UNIT_ROUTE = "{{ $nextRoute }}";

  // Tab switcher
  window.switchTab = function(tabName) {
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    
    document.getElementById(`tab-btn-${tabName}`).classList.add('active');
    document.getElementById(`tab-${tabName}`).classList.add('active');

    if (tabName === 'quiz') {
      renderQuizQuestion();
    }
  };

  // Vocabulary search filter
  window.filterVocabulary = function() {
    const query = document.getElementById('vocab-search').value.toLowerCase().trim();
    const cards = document.querySelectorAll('.vocab-card');
    cards.forEach(card => {
      const word = card.getAttribute('data-word');
      card.style.display = word.includes(query) ? 'flex' : 'none';
    });
  };

  // Web Speech synthesis
  window.speakWord = function(word) {
    if ('speechSynthesis' in window) {
      window.speechSynthesis.cancel();
      const utterance = new SpeechSynthesisUtterance(word);
      utterance.lang = 'en-US';
      const voices = window.speechSynthesis.getVoices();
      const englishVoice = voices.find(v => v.lang.startsWith('en-US')) || voices.find(v => v.lang.startsWith('en'));
      if (englishVoice) utterance.voice = englishVoice;
      window.speechSynthesis.speak(utterance);
    }
  };

  // Checklist helper
  window.toggleChecklistItem = function(idx) {
    const item = document.getElementById(`checklist-item-${idx}`);
    if (item) item.classList.toggle('checked');
  };

  // Format reading text with hover tooltips dynamically
  function formatReadingText() {
    if (!PASSAGE_DATA || !PASSAGE_DATA.text) return;
    
    let text = PASSAGE_DATA.text;
    const regex = /\*\*(.*?)\*\*/g;
    
    const formatted = text.replace(regex, (match, word) => {
      const vocabItem = VOCABULARY_LIST.find(v => v.word.toLowerCase() === word.toLowerCase());
      const tooltip = vocabItem ? `${vocabItem.meaning} (${vocabItem.partOfSpeech})` : 'Vocabulary';
      return `<span class="highlight-word" data-tooltip="${tooltip}">${word}</span>`;
    });

    document.getElementById('passage-processed-text').innerHTML = formatted;
  }

  // Quiz engine logic
  let quizState = {
    currentIdx: 0,
    score: 0,
    answers: [],
    submitted: false
  };

  function renderQuizQuestion() {
    const quizViewport = document.getElementById('quiz-viewport');
    
    if (QUIZ_LIST.length === 0) {
      quizViewport.innerHTML = `<div class="quiz-card"><p>Belum ada soal kuis untuk unit ini.</p></div>`;
      return;
    }

    if (quizState.currentIdx >= QUIZ_LIST.length) {
      renderQuizScoreboard();
      return;
    }

    const q = QUIZ_LIST[quizState.currentIdx];
    const selectedAns = quizState.answers[quizState.currentIdx];

    let optionsHtml = '';
    q.options.forEach((opt, idx) => {
      let optClass = '';
      let disabledAttr = '';
      
      if (quizState.submitted) {
        disabledAttr = 'disabled style="cursor: default;"';
        if (idx === q.answer) {
          optClass = 'correct';
        } else if (idx === selectedAns) {
          optClass = 'incorrect';
        }
      } else {
        if (idx === selectedAns) {
          optClass = 'selected';
        }
      }

      const letter = String.fromCharCode(65 + idx); // A, B, C, D
      optionsHtml += `
        <button class="option-btn ${optClass}" ${disabledAttr} onclick="selectQuizOption(${idx})">
          <span class="option-index">${letter}</span>
          <span>${opt}</span>
        </button>
      `;
    });

    let feedbackHtml = '';
    if (quizState.submitted) {
      const isCorrect = selectedAns === q.answer;
      feedbackHtml = `
        <div class="quiz-feedback ${isCorrect ? 'correct' : 'incorrect'}">
          <span class="feedback-title">${isCorrect ? '🎉 Correct!' : '❌ Incorrect'}</span>
          <p class="feedback-desc">${q.explanation}</p>
        </div>
      `;
    }

    let controlHtml = '';
    if (!quizState.submitted) {
      controlHtml = `
        <button class="btn-primary" ${selectedAns === undefined ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''} onclick="submitQuizAnswer()">
          Check Answer
        </button>
      `;
    } else {
      controlHtml = `
        <button class="btn-primary" onclick="nextQuizQuestion()">
          ${quizState.currentIdx + 1 === QUIZ_LIST.length ? 'Show Results' : 'Next Question'}
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      `;
    }

    quizViewport.innerHTML = `
      <div class="quiz-card">
        <div class="quiz-status-header">
          <span class="quiz-progress-label">Question ${quizState.currentIdx + 1} of ${QUIZ_LIST.length}</span>
          <span class="quiz-score-badge">Current Score: ${quizState.score}/${QUIZ_LIST.length}</span>
        </div>
        
        <h3 class="quiz-question">${q.question}</h3>
        
        <div class="quiz-options">
          ${optionsHtml}
        </div>

        ${feedbackHtml}

        <div class="quiz-controls">
          ${controlHtml}
        </div>
      </div>
    `;
  }

  window.selectQuizOption = function(idx) {
    if (quizState.submitted) return;
    quizState.answers[quizState.currentIdx] = idx;
    renderQuizQuestion();
  };

  window.submitQuizAnswer = function() {
    const q = QUIZ_LIST[quizState.currentIdx];
    const userAns = quizState.answers[quizState.currentIdx];
    if (userAns === undefined) return;

    quizState.submitted = true;
    if (userAns === q.answer) {
      quizState.score++;
    }
    renderQuizQuestion();
  };

  window.nextQuizQuestion = function() {
    quizState.currentIdx++;
    quizState.submitted = false;
    renderQuizQuestion();
  };

  function renderQuizScoreboard() {
    const scorePct = Math.round((quizState.score / QUIZ_LIST.length) * 100);
    const isPass = scorePct >= 60;

    // Check and update LocalStorage progress
    let progress = {};
    try {
      progress = JSON.parse(localStorage.getItem('alhikmah_emodule_progress')) || {};
    } catch(e){}

    const prevScore = progress[CURRENT_UNIT_SLUG] || 0;
    if (scorePct > prevScore) {
      progress[CURRENT_UNIT_SLUG] = scorePct;
      localStorage.setItem('alhikmah_emodule_progress', JSON.stringify(progress));
      loadAndRenderProgress(); // Re-render sidebar state
    }

    const quizViewport = document.getElementById('quiz-viewport');
    quizViewport.innerHTML = `
      <div class="scoreboard-card">
        <div class="score-trophy">${isPass ? '🏆' : '📚'}</div>
        <h3>Quiz Completed!</h3>
        <div class="score-circle" style="border-color: ${isPass ? 'var(--success)' : 'var(--error)'}">
          <span class="score-number">${scorePct}%</span>
          <span class="score-label">Score</span>
        </div>
        <p style="font-weight: 600; font-size: 16px; color: ${isPass ? 'var(--success)' : 'var(--error)'}">
          ${isPass ? 'Kerja bagus! Anda telah menyelesaikan unit ini.' : 'Coba pelajari kembali kosakata dan contoh di unit ini lalu ulangi kuis.'}
        </p>
        <p>Anda menjawab <strong>${quizState.score}</strong> dari <strong>${QUIZ_LIST.length}</strong> pertanyaan dengan benar.</p>
        
        <div class="quiz-actions-row">
          <button class="btn-outline" onclick="restartQuiz()">
            Ulangi Kuis
          </button>
          <a class="btn-primary" href="${NEXT_UNIT_ROUTE}">
            ${NEXT_UNIT_ROUTE.includes('how-to-use') ? 'Selesai & Ke Beranda' : 'Lanjut ke Unit Berikutnya'}
          </a>
        </div>
      </div>
    `;
  }

  window.restartQuiz = function() {
    quizState = {
      currentIdx: 0,
      score: 0,
      answers: [],
      submitted: false
    };
    renderQuizQuestion();
  };

  // Run on page load
  document.addEventListener('DOMContentLoaded', () => {
    formatReadingText();
    
    // Set Header Subtext based on current score
    setTimeout(() => {
      let progress = {};
      try {
        progress = JSON.parse(localStorage.getItem('alhikmah_emodule_progress')) || {};
      } catch(e){}
      
      const currentScore = progress[CURRENT_UNIT_SLUG] || 0;
      const subMsg = document.getElementById('unit-completion-message');
      if (currentScore >= 60) {
        subMsg.innerHTML = `🎉 Unit ini telah diselesaikan dengan skor <strong>${currentScore}%</strong>`;
      } else {
        subMsg.textContent = 'Pelajari materi berikut dan kerjakan kuis untuk menyelesaikan unit.';
      }
    }, 100);
  });
</script>
@endsection
