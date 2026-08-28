@extends('layouts.blog')

@section('title', $post->title)

@section('meta')
<meta name="description" content="{{ $post->excerpt }}">
<meta property="og:title" content="{{ $post->title }} | Bella Training Center">
<meta property="og:description" content="{{ $post->excerpt }}">
@if ($post->coverImageUrl())
  <meta property="og:image" content="{{ $post->coverImageUrl() }}">
@endif
<meta property="og:type" content="article">
<link rel="canonical" href="{{ route('blog.show', $post->slug) }}">
@endsection

@section('content')

{{-- Cinematic hero --}}
<div class="post-hero">
  @if ($post->coverImageUrl())
    <img src="{{ $post->coverImageUrl() }}" alt="{{ $post->title }}" loading="eager">
  @endif
  <div class="post-hero-vignette"></div>
  <div class="post-hero-content">
    @foreach ($post->categories->take(2) as $cat)
      <a href="{{ route('blog.category', $cat->slug) }}" class="badge" style="margin-bottom:1rem;display:inline-block;">{{ $cat->name }}</a>
    @endforeach
    <h1>{{ $post->title }}</h1>
  </div>
</div>

{{-- Post body --}}
<div class="post-body">
  <a href="{{ route('blog.index') }}" class="back-link">&larr; Back to Blog</a>

  {{-- Meta row --}}
  <div class="post-body-meta">
    <span>{{ $post->author_name }}</span>
    <span>{{ $post->published_at?->format('F d, Y') }}</span>
    <span>{{ $post->readingTimeMinutes() }} min read</span>
    @foreach ($post->tags as $tag)
      <a href="{{ route('blog.tag', $tag->slug) }}" class="badge badge-pill">{{ $tag->name }}</a>
    @endforeach
  </div>

  {{-- Body --}}
  <div class="post-content">
    {!! $post->body !!}
  </div>

  {{-- Tags footer --}}
  @if ($post->tags->isNotEmpty())
    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid rgba(255,255,255,0.06);display:flex;gap:0.5rem;flex-wrap:wrap;">
      @foreach ($post->tags as $tag)
        <a href="{{ route('blog.tag', $tag->slug) }}" class="badge badge-pill">{{ $tag->name }}</a>
      @endforeach
    </div>
  @endif
</div>

{{-- Related posts --}}
@if ($related->isNotEmpty())
  <div class="related-section container">
    <span class="section-label">Related Posts</span>
    <div class="related-grid">
      @foreach ($related as $rel)
        <a href="{{ route('blog.show', $rel->slug) }}" class="post-card">
          <div class="post-card-img">
            @if ($rel->coverImageUrl())
              <img src="{{ $rel->coverImageUrl() }}" alt="{{ $rel->title }}" loading="lazy">
            @else
              <div style="width:100%;height:100%;background:var(--color-surface-2);"></div>
            @endif
          </div>
          <div class="post-card-body">
            @foreach ($rel->categories->take(1) as $cat)
              <span class="badge">{{ $cat->name }}</span>
            @endforeach
            <h3>{{ $rel->title }}</h3>
            <span class="post-card-meta">{{ $rel->published_at?->format('M d, Y') }}</span>
            <span class="post-card-link">Read More &rarr;</span>
          </div>
        </a>
      @endforeach
    </div>
  </div>
@endif

@endsection
