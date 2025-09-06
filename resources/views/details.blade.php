<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $article->title }} - RankBoost</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}" />
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>
    <header>
        <div class="logo">🎮 RankBoost</div>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="#">Tips</a>
            <a href="#">Esport</a>
            <a href="#">News</a>
            <a href="#" class="contact-btn">Contact us</a>
        </nav>
    </header>

    <main class="detail-container">
        <h1>{{ $article->title }}</h1>
        <img class="detail-image" src="{{ asset('storage/'. $article->thumbnail) }}" alt="{{ $article->title }}">

        <div>{!! $article->content !!}</div>

        <div class="next-article">
            @php
                $next = \App\Models\Article::where('id', '>', $article->id)->orderBy('id')->first();
            @endphp
            @if($next)
                NEXT → <a href="{{ route('details', $next->slug) }}">{{ $next->title }}</a>
            @endif
        </div>
    </main>

    <section class="section">
        <h3 class="section-title">Most read</h3>
        <div class="news-cards">
            @foreach($mostRead as $news)
                <div class="card">
                    <img src="{{ asset('storage/'. $news->thumbnail) }}" alt="">
                    <div class="card-content">
                        <div class="badge">{{ $news->category->name ?? 'News' }}</div>
                        <h4>{{ $news->title }}</h4>
                        <p>{{ Str::limit(strip_tags($news->content), 100) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-logo">
                🎮 <span>Gamebox</span>
                <p>Berita game, esport, dan tips terbaik untuk para gamer sejati.</p>
            </div>
            <div class="footer-links">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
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
</body>
</html>
