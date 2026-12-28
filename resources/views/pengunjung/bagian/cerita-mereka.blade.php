<section class="testi">
  <div class="container">
    <div class="testi-head">
      <h2>{{ $isi['title'] }}</h2>
      <h3>{{ $isi['description'] }}</h3>
    </div>
    <div class="testi-grid">
      @foreach ((array) $isi['testimonis'] as $cerita)
        @continue(empty($cerita['message']))
        @php($foto = \App\Support\Foto::url($cerita['photo'] ?? null, 'images/avatar-user.jpg'))
        <article class="testi-card">
          <div class="bubble">{{ $cerita['message'] }}</div>
          <div class="person">
            <div class="avatar"><img src="{{ $foto }}" alt="{{ $cerita['name'] ?? '' }}"></div>
            <div>
              <h4>{{ $cerita['name'] ?? '' }}</h4>
              <small>{{ $cerita['role'] ?? '' }}</small>
              <div class="stars">{{ str_repeat('★', max(1, min(5, (int) ($cerita['rating'] ?? 5)))) }}</div>
            </div>
          </div>
        </article>
      @endforeach
    </div>
    <p class="testi-ajakan"><a href="{{ route('ulasan') }}" class="btn">Lihat Ulasan & Beri Rating →</a></p>
  </div>
</section>
