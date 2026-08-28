@extends('layouts.blog')

@section('title', 'Blog')

@section('content')
<div style="padding: 3rem 0 5rem;">
  <div class="container">

    {{-- Category filter tabs --}}
    <div class="cat-tabs">
      <a href="{{ route('blog.index') }}" class="cat-tab {{ !request('category') ? 'active' : '' }}">All</a>
      @foreach ($categories as $cat)
        <a href="{{ route('blog.category', $cat->slug) }}" class="cat-tab">{{ $cat->name }} ({{ $cat->posts_count }})</a>
      @endforeach
    </div>

    @if ($posts->isNotEmpty())

      {{-- Featured post (first on first page) --}}
      @if ($posts->currentPage() === 1)
        @php $featured = $posts->first(); @endphp
        <a href="{{ route('blog.show', $featured->slug) }}" class="featured-post" style="display:block;margin-bottom:3rem;">
          @if ($featured->coverImageUrl())
            <img src="{{ $featured->coverImageUrl() }}" alt="{{ $featured->title }}" loading="eager">
          @else
            <div style="position:absolute;inset:0;background:var(--color-surface-2);"></div>
          @endif
          <div class="featured-overlay">
            @foreach ($featured->categories->take(1) as $cat)
              <span class="badge" style="width:fit-content;">{{ $cat->name }}</span>
            @endforeach
            <h2>{{ $featured->title }}</h2>
            @if ($featured->excerpt)
              <p>{{ $featured->excerpt }}</p>
            @endif
            <span style="font-family:var(--font-mono);font-size:0.78rem;color:rgba(255,255,255,0.5);">
              {{ $featured->published_at?->format('M d, Y') }} &middot; {{ $featured->readingTimeMinutes() }} min read
            </span>
          </div>
        </a>
      @endif

      {{-- Post grid --}}
      @php $gridPosts = $posts->currentPage() === 1 ? $posts->slice(1) : $posts; @endphp
      <div class="posts-grid">
        @foreach ($gridPosts as $post)
          <a href="{{ route('blog.show', $post->slug) }}" class="post-card">
            <div class="post-card-img">
              @if ($post->coverImageUrl())
                <img src="{{ $post->coverImageUrl() }}" alt="{{ $post->title }}" loading="lazy">
              @else
                <div style="width:100%;height:100%;background:var(--color-surface-2);"></div>
              @endif
            </div>
            <div class="post-card-body">
              @foreach ($post->categories->take(1) as $cat)
                <span class="badge">{{ $cat->name }}</span>
              @endforeach
              <h3>{{ $post->title }}</h3>
              @if ($post->excerpt)
                <p>{{ Str::limit($post->excerpt, 120) }}</p>
              @endif
              <span class="post-card-meta">{{ $post->published_at?->format('M d, Y') }} &middot; {{ $post->readingTimeMinutes() }} min</span>
              <span class="post-card-link">Read More &rarr;</span>
            </div>
          </a>
        @endforeach
      </div>

      {{-- Pagination --}}
      @if ($posts->hasPages())
        <div class="pagination">
          @if ($posts->onFirstPage())
            <span>&larr;</span>
          @else
            <a href="{{ $posts->previousPageUrl() }}">&larr;</a>
          @endif

          @foreach ($posts->links()->elements[0] as $page => $url)
            @if ($page == $posts->currentPage())
              <span class="active">{{ $page }}</span>
            @else
              <a href="{{ $url }}">{{ $page }}</a>
            @endif
          @endforeach

          @if ($posts->hasMorePages())
            <a href="{{ $posts->nextPageUrl() }}">&rarr;</a>
          @else
            <span>&rarr;</span>
          @endif
        </div>
      @endif

    @else
      <p style="color:var(--color-text-muted);text-align:center;padding:5rem 0;">No posts published yet. Check back soon.</p>
    @endif

  </div>
</div>
@endsection
