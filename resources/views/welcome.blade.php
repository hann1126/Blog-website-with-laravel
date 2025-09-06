<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gamebox UI</title>
  <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{asset('style.css')}}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    integrity="sha512-xr5YZJF+..." crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
  <header>
    <div class="logo">Gamebox</div>
    <button class="menu-toggle" onclick="toggleMenu()"><i class="fas fa-bars"></i></button>
    <nav id="mainNav">
      <a href="#" class="active">Home</a>
      <a href="#">Berita</a>
      <a href="#">Tips</a>
      <a href="#">Esport</a>
    </nav>
  </header>

  <!-- HERO SECTION -->
  <div class="hero">
    <div class="slides-wrapper" id="slidesWrapper">
      @foreach ($articles as $article)
      <div class="slide" style="background-image: url('{{ asset('storage/' . $article->thumbnail) }}');">
        <!-- <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}"> -->

      <div class="slide-content">
        <a href="{{ route('details', $article->slug) }}" style="text-decoration: none;">
        <h2>{{ $article->title }}</h2>
        </a>
        <p>{{ Str::limit(strip_tags($article->content), 100) }}</p>
      </div>
      </div>
     @endforeach

    </div>
  </div>

  {{-- Berita Pilihan --}}
<section class="section">
    <h3 class="section-title">Berita Pilihan</h3>
    <div class="news-cards">
        @foreach ($featuredArticles as $article)
            <div class="card">
                <img src="{{ asset('storage/'. $article->thumbnail) }}" alt="{{ $article->title }}">
                <div class="card-content">
                    <div class="badge">{{ $article->category->name ?? 'Uncategorized' }}</div>
                    <h4>
                        <a href="{{ route('details', $article->slug) }}">
                            {{ $article->title }}
                        </a>
                    </h4>
                    <p>{{ Str::limit(strip_tags($article->content), 100) }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

  <!-- KATEGORI -->
  <section>
    <h2 class="section-title">Jelajahi Kategori</h2>
    <div class="category-grid">
      <div class="category">
        <i class="fas fa-fire"></i>
        Trending
      </div>
      <div class="category">
        <i class="fas fa-gamepad"></i>
        Game
      </div>
      <div class="category">
        <i class="fas fa-trophy"></i>
        Esports
      </div>
      <div class="category">
        <i class="fas fa-lightbulb"></i>
        Tips
      </div>
    </div>
  </section>

  {{-- Tips Bermain --}}
@if ($tipsArticles->count() > 0)
<section class="section">
    <h3 class="section-title">Tips Bermain</h3>
    <div class="news-cards">
        @foreach ($tipsArticles as $article)
            <div class="card">
                <img src="{{ asset('storage/'. $article->thumbnail) }}" alt="{{ $article->title }}">
                <div class="card-content">
                    <div class="badge">{{ $article->category->name ?? 'Uncategorized' }}</div>
                    <h4>
                        <a href="{{ route('details', $article->slug) }}">
                            {{ $article->title }}
                        </a>
                    </h4>
                    <p>{{ Str::limit(strip_tags($article->content), 100) }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

  <!-- FOOTER-->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-logo">
        🎮 <span>Gamebox</span>
        <p>Berita game, esport, dan tips terbaik untuk para gamer sejati.</p>
      </div>
      <div class="footer-links">
        <h4>Navigasi</h4>
        <ul>
          <li><a href="#">Beranda</a></li>
          <li><a href="#">Tips</a></li>
          <li><a href="#">Esport</a></li>
          <li><a href="#">Berita</a></li>
        </ul>
      </div>
      <div class="footer-social">
        <h4>Ikuti Kami</h4>
        <div class="social-icons">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 Gamebox. All rights reserved.</p>
    </div>
  </footer>


  <script>


    function toggleMenu() {
      const nav = document.getElementById('mainNav');
      nav.classList.toggle('active');
    }

    window.addEventListener('DOMContentLoaded', () => {
      let currentSlide = Math.floor(Math.random() * 3);
      const slidesWrapper = document.getElementById('slidesWrapper');
      const totalSlides = slidesWrapper.children.length;
      let startX = 0;
      let isDragging = false;

      function showSlide(index) {
        slidesWrapper.style.transform = `translateX(-${index * 100}%)`;
      }

      showSlide(currentSlide);

      setInterval(() => {
        currentSlide = (currentSlide + 1) % totalSlides;
        showSlide(currentSlide);
      }, 8000);

      slidesWrapper.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
        isDragging = true;
      });

      slidesWrapper.addEventListener('touchmove', (e) => {
        if (!isDragging) return;
        const currentX = e.touches[0].clientX;
        const diffX = startX - currentX;

        if (Math.abs(diffX) > 50) {
          currentSlide = (diffX > 0)
            ? (currentSlide + 1) % totalSlides
            : (currentSlide - 1 + totalSlides) % totalSlides;
          showSlide(currentSlide);
          isDragging = false;
        }
      });

      slidesWrapper.addEventListener('touchend', () => {
        isDragging = false;
      });
    });
  </script>
</body>

</html>