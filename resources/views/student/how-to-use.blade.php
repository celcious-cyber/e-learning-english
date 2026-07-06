@extends('layouts.student')

@section('title', 'How to Use')

@section('content')
<section class="view-section">
  <div class="welcome-hero">
    <div class="welcome-hero-content">
      <span class="welcome-badge">E-Learning Portal</span>
      <h2>Interactive English E-Learning</h2>
      <p>Selamat datang di E-Learning Pembelajaran Bahasa Inggris Pondok Modern Al-Hikmah Utan. Platform interaktif berbasis data ini dirancang untuk memudahkan santri mempelajari kosakata, memahami teks bahasa Inggris, dan mengerjakan latihan soal kuis secara mandiri.</p>
      
      @if($units->count() > 0)
        <a href="{{ route('student.unit', $units->first()->slug) }}" class="btn-primary">
          Mulai Belajar
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      @endif
    </div>
    <img class="welcome-hero-image" src="/assets/hero.png" alt="Educational Hero Illustration">
  </div>

  <h2 style="font-family: var(--font-heading); font-size: 24px; margin-bottom: 24px;">Cara Menggunakan E-Learning</h2>
  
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
@endsection
