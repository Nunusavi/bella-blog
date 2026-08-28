@extends('layouts.blog')

@section('title', $category->name)

@section('content')
<div class="page-header container">
  <span class="section-label">Category</span>
  <h1>{{ $category->name }}</h1>
</div>

<div style="padding-bottom:5rem;">
  <div class="container">

    <div class="cat-tabs" style="margin-bottom:2.5rem;">
      <a href="{{ route('blog.index') }}" class="cat-tab">All</a>
      @foreach ($categories as $cat)
        <a href="{{ route('blog.category', $cat->slug) }}" class="cat-tab {{ $cat->slug === $category->slug ? 'active' : '' }}">{{ $cat->name }}</a>
      @endforeach
    </div>

    @if ($posts->isNotEmpty())
      <div class="posts-grid">
        @foreach ($posts as $post)
          <a href="{{ route('blog.show', $post->slug) }}" class="post-card">
            <div class="post-card-img">
              @if ($post->coverImageUrl())
                <img src="{{ $post->coverImageUrl() }}" alt="{{ $post->title }}" loading="lazy">
              @else
                <div style="width:100%;height:100%;background:var(--color-surface-2);"></div>
              @endif
            </div>
            <div class="post-card-body">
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

      @if ($posts->hasPages())
        <div class="pagination">
          @if (!$posts->onFirstPage())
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
          @endif
        </div>
      @endif
    @else
      <p style="color:var(--color-text-muted);text-align:center;padding:4rem 0;">No posts in this category yet.</p>
    @endif

  </div>
</div>
@endsection
