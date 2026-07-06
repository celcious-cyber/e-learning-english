// App State Management
const STATE = {
  activeView: 'how-to-use', // 'how-to-use' or 'unit-1' to 'unit-6'
  activeTab: 'vocab', // 'vocab', 'context', or 'quiz'
  progress: {
    'unit-1': 0,
    'unit-2': 0,
    'unit-3': 0,
    'unit-4': 0,
    'unit-5': 0,
    'unit-6': 0
  },
  quizState: {
    currentQuestionIndex: 0,
    score: 0,
    answers: [], // user's selected answers
    submitted: false // whether current question is checked
  }
};

// DOM Elements
const sidebar = document.getElementById('app-sidebar');
const sidebarOverlay = document.getElementById('sidebar-overlay');
const menuToggleBtn = document.getElementById('menu-toggle-btn');
const themeToggleButton = document.getElementById('theme-toggle-button');
const themeSunIcon = document.getElementById('theme-sun-icon');
const themeMoonIcon = document.getElementById('theme-moon-icon');
const mainContentViewport = document.getElementById('main-content-viewport');
const overallProgressText = document.getElementById('overall-progress-text');
const overallProgressBar = document.getElementById('overall-progress-bar');
const navItems = document.querySelectorAll('.nav-item');

// Initialize Application
document.addEventListener('DOMContentLoaded', () => {
  loadProgress();
  loadTheme();
  setupEventListeners();
  renderActiveView();
  updateProgressUI();
});

// Load progress from LocalStorage
function loadProgress() {
  const savedProgress = localStorage.getItem('alhikmah_emodule_progress');
  if (savedProgress) {
    try {
      STATE.progress = { ...STATE.progress, ...JSON.parse(savedProgress) };
    } catch (e) {
      console.error("Error parsing progress from LocalStorage", e);
    }
  } else {
    saveProgress();
  }
}

// Save progress to LocalStorage
function saveProgress() {
  localStorage.setItem('alhikmah_emodule_progress', JSON.stringify(STATE.progress));
}

// Update the overall and sidebar progress elements
function updateProgressUI() {
  let completedUnitsCount = 0;
  
  // Update sidebar status badges
  Object.keys(STATE.progress).forEach(unitId => {
    const score = STATE.progress[unitId];
    const statusBadge = document.getElementById(`status-${unitId}`);
    if (statusBadge) {
      statusBadge.textContent = `${score}%`;
      if (score >= 60) {
        statusBadge.style.backgroundColor = 'var(--success)';
        statusBadge.style.color = '#ffffff';
        completedUnitsCount++;
      } else if (score > 0) {
        statusBadge.style.backgroundColor = 'var(--warning)';
        statusBadge.style.color = '#000000';
      } else {
        statusBadge.style.backgroundColor = 'rgba(255, 255, 255, 0.08)';
        statusBadge.style.color = 'var(--sidebar-text-secondary)';
      }
    }
  });

  // Calculate overall progress percentage
  const totalUnits = Object.keys(STATE.progress).length;
  const overallPercentage = Math.round((completedUnitsCount / totalUnits) * 100);

  // Update header progress indicator
  if (overallProgressText) {
    overallProgressText.textContent = `${completedUnitsCount} of ${totalUnits} Units Passed (${overallPercentage}%)`;
  }
  if (overallProgressBar) {
    overallProgressBar.style.width = `${overallPercentage}%`;
  }
}

// Setup Event Listeners
function setupEventListeners() {
  // Navigation items
  navItems.forEach(item => {
    item.addEventListener('click', (e) => {
      const target = item.getAttribute('data-target');
      navigateTo(target);
      
      // Close sidebar drawer on mobile
      sidebar.classList.remove('open');
      sidebarOverlay.classList.remove('active');
    });
  });

  // Mobile Drawer Toggle
  menuToggleBtn.addEventListener('click', () => {
    sidebar.classList.add('open');
    sidebarOverlay.classList.add('active');
  });

  sidebarOverlay.addEventListener('click', () => {
    sidebar.classList.remove('open');
    sidebarOverlay.classList.remove('active');
  });

  // Theme Toggle
  themeToggleButton.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    setTheme(newTheme);
  });

  // Pre-load voices for Speech Synthesis (required for some browsers)
  if ('speechSynthesis' in window) {
    window.speechSynthesis.getVoices();
  }
}

// Set Theme Logic
function setTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  localStorage.setItem('alhikmah_emodule_theme', theme);
  
  if (theme === 'dark') {
    themeSunIcon.style.display = 'none';
    themeMoonIcon.style.display = 'block';
  } else {
    themeSunIcon.style.display = 'block';
    themeMoonIcon.style.display = 'none';
  }
}

function loadTheme() {
  const savedTheme = localStorage.getItem('alhikmah_emodule_theme') || 'light';
  setTheme(savedTheme);
}

// Navigate to different page/unit
function navigateTo(target) {
  STATE.activeView = target;
  STATE.activeTab = 'vocab'; // Reset tab to first section on navigate
  
  // Reset quiz state when switching units
  STATE.quizState = {
    currentQuestionIndex: 0,
    score: 0,
    answers: [],
    submitted: false
  };

  // Update navbar styling
  navItems.forEach(item => {
    if (item.getAttribute('data-target') === target) {
      item.classList.add('active');
    } else {
      item.classList.remove('active');
    }
  });

  renderActiveView();
}

// Render active view based on STATE.activeView
function renderActiveView() {
  window.scrollTo({ top: 0, behavior: 'smooth' });

  if (STATE.activeView === 'how-to-use') {
    renderHowToUse();
  } else {
    renderUnit(STATE.activeView);
  }
}

// Renders the Welcome Hero and Guide
function renderHowToUse() {
  mainContentViewport.innerHTML = `
    <section class="view-section">
      <div class="welcome-hero">
        <div class="welcome-hero-content">
          <span class="welcome-badge">E-Learning Portal</span>
          <h2>Interactive English E-Module</h2>
          <p>Selamat datang di E-Modul Pembelajaran Bahasa Inggris Pondok Modern Al-Hikmah Utan. Platform interaktif ini dirancang untuk membantu santri mempelajari kosakata, memahami bacaan dalam konteks, dan menguji kemampuan secara mandiri.</p>
          <button id="btn-start-learning" class="btn-primary" onclick="navigateTo('unit-1')">
            Mulai Belajar
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </button>
        </div>
        <img class="welcome-hero-image" src="assets/hero.png" alt="Educational Hero Illustration">
      </div>

      <h2 style="font-family: var(--font-heading); font-size: 24px; margin-bottom: 24px;">Cara Menggunakan E-Modul</h2>
      
      <div class="instructions-grid">
        <div class="instruction-card">
          <div class="card-icon">1</div>
          <h3>📖 Vocabulary List</h3>
          <p>Mulai dengan mempelajari daftar kosakata penting di setiap unit. Anda bisa mendengarkan pengucapan audio bahasa Inggris secara langsung dengan menekan tombol suara 🔊, serta mempelajari arti dan contoh kalimatnya.</p>
        </div>

        <div class="instruction-card">
          <div class="card-icon">2</div>
          <h3>📝 Examples in Context</h3>
          <p>Baca artikel atau dialog pendek bertema khusus. Kata-kata yang dicetak tebal adalah kosakata target; <strong>arahkan kursor (hover) atau ketuk kata tersebut</strong> untuk menampilkan arti kontekstualnya secara instan.</p>
        </div>

        <div class="instruction-card">
          <div class="card-icon">3</div>
          <h3>✏️ Interactive Quiz</h3>
          <p>Uji pemahaman Anda dengan mengerjakan kuis pilihan ganda. Selesaikan seluruh soal kuis untuk melihat nilai akhir Anda. Jika Anda berhasil meraih skor minimal 60%, unit tersebut akan ditandai sebagai <strong>Selesai (Completed)</strong>!</p>
        </div>
      </div>
    </section>
  `;
}

// Renders the Learning Unit UI (Vocabulary, Reading Passage, Quiz tabs)
function renderUnit(unitId) {
  const unit = UNIT_DATA[unitId];
  if (!unit) {
    mainContentViewport.innerHTML = `<h2>Unit not found</h2>`;
    return;
  }

  const isCompleted = STATE.progress[unitId] >= 60;
  const currentScore = STATE.progress[unitId];

  mainContentViewport.innerHTML = `
    <section class="view-section">
      <div class="unit-header-card">
        <div>
          <h2>${unit.title}</h2>
          <p>${isCompleted ? `🎉 Unit ini telah diselesaikan dengan skor <strong>${currentScore}%</strong>` : 'Pelajari materi berikut dan kerjakan kuis untuk menyelesaikan unit.'}</p>
        </div>
        <div class="unit-tabs">
          <button class="tab-btn ${STATE.activeTab === 'vocab' ? 'active' : ''}" id="tab-btn-vocab" onclick="switchTab('vocab')">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Vocabulary
          </button>
          <button class="tab-btn ${STATE.activeTab === 'context' ? 'active' : ''}" id="tab-btn-context" onclick="switchTab('context')">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            Reading Context
          </button>
          <button class="tab-btn ${STATE.activeTab === 'quiz' ? 'active' : ''}" id="tab-btn-quiz" onclick="switchTab('quiz')">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21-12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            Quiz Assessment
          </button>
        </div>
      </div>

      <!-- Tab Content 1: Vocabulary -->
      <div class="tab-content ${STATE.activeTab === 'vocab' ? 'active' : ''}" id="tab-vocab">
        <div class="vocabulary-controls">
          <div class="search-input-wrapper">
            <span class="search-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <input type="text" class="search-input" id="vocab-search" placeholder="Cari kosakata..." oninput="filterVocabulary()">
          </div>
        </div>
        <div class="vocab-grid" id="vocab-cards-grid">
          ${renderVocabList(unit.vocabulary)}
        </div>
      </div>

      <!-- Tab Content 2: Context Reading -->
      <div class="tab-content ${STATE.activeTab === 'context' ? 'active' : ''}" id="tab-context">
        <div class="context-layout">
          <div class="context-passage-panel">
            <h3>${unit.context.title}</h3>
            <div class="passage-text">
              <p>${processContextText(unit.context.text, unit.vocabulary)}</p>
            </div>
          </div>
          <div class="context-sidebar-panel">
            <div class="sidebar-info-card">
              <h4>🎯 Vocabulary Check</h4>
              <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 12px;">Temukan kosakata berikut di dalam teks dan arahkan kursor untuk mempelajari maknanya:</p>
              <div id="passage-vocabulary-checklist">
                ${unit.vocabulary.map((v, idx) => `
                  <div class="checklist-item" id="checklist-item-${idx}" onclick="toggleChecklistItem(${idx})">
                    <div class="checklist-checkbox" id="checkbox-${idx}">
                      <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <span><strong>${v.word}</strong> (${v.partOfSpeech})</span>
                  </div>
                `).join('')}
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
      <div class="tab-content ${STATE.activeTab === 'quiz' ? 'active' : ''}" id="tab-quiz">
        <div class="quiz-container" id="quiz-viewport">
          ${renderQuiz()}
        </div>
      </div>
    </section>
  `;
}

// Switch tabs inside Unit view
window.switchTab = function(tabName) {
  STATE.activeTab = tabName;
  
  // Update buttons
  document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  const activeBtn = document.getElementById(`tab-btn-${tabName}`);
  if (activeBtn) activeBtn.classList.add('active');

  // Update tabs display
  document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
  const activeTab = document.getElementById(`tab-${tabName}`);
  if (activeTab) activeTab.classList.add('active');
  
  // Re-render quiz to keep state correct if going back and forth
  if (tabName === 'quiz') {
    const quizViewport = document.getElementById('quiz-viewport');
    if (quizViewport) {
      quizViewport.innerHTML = renderQuiz();
    }
  }
};

// Render vocabulary list elements
function renderVocabList(vocabList) {
  return vocabList.map(v => `
    <div class="vocab-card" data-word="${v.word.toLowerCase()}">
      <div class="vocab-card-header">
        <span class="vocab-word">${v.word}</span>
        <button class="vocab-audio-btn" aria-label="Play pronunciation" onclick="speakWord('${v.word.replace(/'/g, "\\'")}')">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>
        </button>
      </div>
      <span class="vocab-pos">${v.partOfSpeech}</span>
      <span class="vocab-meaning">${v.meaning}</span>
      <p class="vocab-example">
        <strong>Example:</strong><br>
        "${v.example}"
      </p>
    </div>
  `).join('');
}

// Filters vocabulary cards dynamically
window.filterVocabulary = function() {
  const query = document.getElementById('vocab-search').value.toLowerCase().trim();
  const cards = document.querySelectorAll('.vocab-card');
  
  cards.forEach(card => {
    const word = card.getAttribute('data-word');
    if (word.includes(query)) {
      card.style.display = 'flex';
    } else {
      card.style.display = 'none';
    }
  });
};

// Text processor to parse markdown **word** to highlight-spans
function processContextText(text, vocabulary) {
  const regex = /\*\*(.*?)\*\*/g;
  return text.replace(regex, (match, word) => {
    // Search matching vocabulary case-insensitively
    const vocabItem = vocabulary.find(v => v.word.toLowerCase() === word.toLowerCase());
    const tooltipText = vocabItem ? `${vocabItem.meaning} (${vocabItem.partOfSpeech})` : 'Vocabulary word';
    return `<span class="highlight-word" data-tooltip="${tooltipText}">${word}</span>`;
  });
}

// Toggle checklist items in context tab
window.toggleChecklistItem = function(idx) {
  const item = document.getElementById(`checklist-item-${idx}`);
  if (item) {
    item.classList.toggle('checked');
  }
};

// Pronounce vocabulary word using SpeechSynthesis API
window.speakWord = function(word) {
  if ('speechSynthesis' in window) {
    window.speechSynthesis.cancel(); // stop current speech
    const utterance = new SpeechSynthesisUtterance(word);
    utterance.lang = 'en-US';
    
    // Choose appropriate accent if possible
    const voices = window.speechSynthesis.getVoices();
    const voice = voices.find(v => v.lang.startsWith('en-US')) || voices.find(v => v.lang.startsWith('en'));
    if (voice) {
      utterance.voice = voice;
    }
    
    window.speechSynthesis.speak(utterance);
  }
};

// Render Quiz logic
function renderQuiz() {
  const unit = UNIT_DATA[STATE.activeView];
  const qState = STATE.quizState;
  
  // Check if finished
  if (qState.currentQuestionIndex >= unit.quiz.length) {
    return renderScoreboard(unit);
  }

  const q = unit.quiz[qState.currentQuestionIndex];
  const selectedIndex = qState.answers[qState.currentQuestionIndex];
  
  return `
    <div class="quiz-card">
      <div class="quiz-status-header">
        <span class="quiz-progress-label">Question ${qState.currentQuestionIndex + 1} of ${unit.quiz.length}</span>
        <span class="quiz-score-badge">Current Score: ${qState.score}/${unit.quiz.length}</span>
      </div>
      
      <h3 class="quiz-question">${q.question}</h3>
      
      <div class="quiz-options">
        ${q.options.map((option, idx) => {
          let optionClass = '';
          if (qState.submitted) {
            if (idx === q.answer) {
              optionClass = 'correct';
            } else if (idx === selectedIndex) {
              optionClass = 'incorrect';
            }
          } else if (idx === selectedIndex) {
            optionClass = 'selected';
          }
          
          const optionLetter = String.fromCharCode(65 + idx); // A, B, C, D
          const isDisabled = qState.submitted ? 'disabled style="cursor: default;"' : '';
          
          return `
            <button class="option-btn ${optionClass}" ${isDisabled} onclick="selectQuizOption(${idx})">
              <span class="option-index">${optionLetter}</span>
              <span>${option}</span>
            </button>
          `;
        }).join('')}
      </div>

      ${qState.submitted ? `
        <div class="quiz-feedback ${selectedIndex === q.answer ? 'correct' : 'incorrect'}">
          <span class="feedback-title">${selectedIndex === q.answer ? '🎉 Correct!' : '❌ Incorrect'}</span>
          <p class="feedback-desc">${q.explanation}</p>
        </div>
      ` : ''}

      <div class="quiz-controls">
        ${!qState.submitted ? `
          <button class="btn-primary" ${selectedIndex === undefined ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''} onclick="submitQuizAnswer()">
            Check Answer
          </button>
        ` : `
          <button class="btn-primary" onclick="nextQuizQuestion()">
            ${qState.currentQuestionIndex + 1 === unit.quiz.length ? 'Show Results' : 'Next Question'}
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </button>
        `}
      </div>
    </div>
  `;
}

// Select an option during the quiz
window.selectQuizOption = function(optionIndex) {
  if (STATE.quizState.submitted) return;
  
  STATE.quizState.answers[STATE.quizState.currentQuestionIndex] = optionIndex;
  
  // Re-render question view to show selected state
  const quizViewport = document.getElementById('quiz-viewport');
  if (quizViewport) {
    quizViewport.innerHTML = renderQuiz();
  }
};

// Check/Submit selected option
window.submitQuizAnswer = function() {
  const unit = UNIT_DATA[STATE.activeView];
  const qState = STATE.quizState;
  const currentQ = unit.quiz[qState.currentQuestionIndex];
  const userAns = qState.answers[qState.currentQuestionIndex];

  if (userAns === undefined) return;

  qState.submitted = true;
  if (userAns === currentQ.answer) {
    qState.score++;
  }

  // Re-render to show explanation feedback
  const quizViewport = document.getElementById('quiz-viewport');
  if (quizViewport) {
    quizViewport.innerHTML = renderQuiz();
  }
};

// Advance to next question
window.nextQuizQuestion = function() {
  STATE.quizState.currentQuestionIndex++;
  STATE.quizState.submitted = false;

  const quizViewport = document.getElementById('quiz-viewport');
  if (quizViewport) {
    quizViewport.innerHTML = renderQuiz();
  }
};

// Renders the completion scoreboard
function renderScoreboard(unit) {
  const qState = STATE.quizState;
  const scorePercent = Math.round((qState.score / unit.quiz.length) * 100);
  const isPass = scorePercent >= 60; // Pass mark is 60%
  
  // Update progress state if score is higher than previous
  const prevProgress = STATE.progress[STATE.activeView] || 0;
  if (scorePercent > prevProgress) {
    STATE.progress[STATE.activeView] = scorePercent;
    saveProgress();
    updateProgressUI();
  }

  return `
    <div class="scoreboard-card">
      <div class="score-trophy">${isPass ? '🏆' : '📚'}</div>
      <h3>Quiz Completed!</h3>
      <div class="score-circle" style="border-color: ${isPass ? 'var(--success)' : 'var(--error)'}">
        <span class="score-number">${scorePercent}%</span>
        <span class="score-label">Score</span>
      </div>
      <p style="font-weight: 600; font-size: 16px; color: ${isPass ? 'var(--success)' : 'var(--error)'}">
        ${isPass ? 'Kerja bagus! Anda telah menyelesaikan unit ini.' : 'Coba pelajari kembali kosakata dan contoh di unit ini lalu ulangi kuis.'}
      </p>
      <p>Anda menjawab <strong>${qState.score}</strong> dari <strong>${unit.quiz.length}</strong> pertanyaan dengan benar.</p>
      
      <div class="quiz-actions-row">
        <button class="btn-outline" onclick="restartQuiz()">
          Ulangi Kuis
        </button>
        <button class="btn-primary" onclick="goToNextUnit()">
          ${getNextUnitTarget() ? 'Lanjut ke Unit Berikutnya' : 'Kembali Ke Beranda'}
        </button>
      </div>
    </div>
  `;
}

// Reset quiz state to retake
window.restartQuiz = function() {
  STATE.quizState = {
    currentQuestionIndex: 0,
    score: 0,
    answers: [],
    submitted: false
  };

  const quizViewport = document.getElementById('quiz-viewport');
  if (quizViewport) {
    quizViewport.innerHTML = renderQuiz();
  }
};

// Determine the next unit ID in sequence
function getNextUnitTarget() {
  const currentNum = parseInt(STATE.activeView.replace('unit-', ''));
  if (currentNum < 6) {
    return `unit-${currentNum + 1}`;
  }
  return null;
}

// Navigate to the next unit or back home
window.goToNextUnit = function() {
  const nextTarget = getNextUnitTarget();
  if (nextTarget) {
    navigateTo(nextTarget);
  } else {
    navigateTo('how-to-use');
  }
};

// Make navigation accessible globally for onclick inside dynamic HTML strings
window.navigateTo = navigateTo;
