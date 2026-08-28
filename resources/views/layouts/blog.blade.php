<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Blog') | Bella Training Center</title>
  @yield('meta')
  <link rel="icon" type="image/png" href="https://bellatrainingcenter.com/images/Artboard 7@4x.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500&family=DM+Mono:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <style>
    :root {
      --color-bg: #0D0D0D;
      --color-surface: #161616;
      --color-surface-2: #1A1A1A;
      --color-text: #ffffff;
      --color-text-muted: #8A8580;
      --color-accent: #D4873A;
      --color-accent-dim: #C8A96E;
      --font-display: 'Cormorant Garamond', Georgia, serif;
      --font-body: 'Inter', system-ui, sans-serif;
      --font-mono: 'DM Mono', monospace;
      --nav-height: 64px;
      --container-max: 1200px;
      --container-padding: clamp(20px, 5vw, 60px);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { background: var(--color-bg); color: var(--color-text); font-family: var(--font-body); font-size: 17px; line-height: 1.7; -webkit-font-smoothing: antialiased; }
    img { display: block; max-width: 100%; }
    a { color: inherit; text-decoration: none; }
    ul { list-style: none; }
    h1,h2,h3,h4 { font-family: var(--font-display); font-weight: 600; line-height: 1.1; }

    /* Nav */
    #blog-nav { position: sticky; top: 0; z-index: 100; height: var(--nav-height); display: flex; align-items: center; justify-content: space-between; padding: 0 var(--container-padding); background: rgba(13,13,13,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(212,135,58,0.08); transition: border-color 0.3s; }
    .nav-logo img { height: 36px; width: auto; }
    .nav-links { display: flex; gap: 2rem; }
    .nav-links a { font-size: 13px; letter-spacing: 0.08em; text-transform: uppercase; color: var(--color-text-muted); transition: color 0.2s; }
    .nav-links a:hover, .nav-links a.active { color: var(--color-accent); }
    .nav-enroll { background: var(--color-accent); color: #000 !important; padding: 8px 18px; font-size: 12px !important; font-weight: 500; transition: opacity 0.2s !important; }
    .nav-enroll:hover { opacity: 0.85; }

    /* Container */
    .container { max-width: var(--container-max); margin: 0 auto; padding: 0 var(--container-padding); }

    /* Post cards */
    .post-card { background: var(--color-surface); border: 1px solid rgba(255,255,255,0.04); transition: border-color 0.2s, transform 0.2s; display: flex; flex-direction: column; }
    .post-card:hover { border-color: rgba(212,135,58,0.25); transform: translateY(-2px); }
    .post-card-img { aspect-ratio: 16/9; overflow: hidden; background: var(--color-surface-2); }
    .post-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s; }
    .post-card:hover .post-card-img img { transform: scale(1.03); }
    .post-card-body { padding: 1.5rem; flex: 1; display: flex; flex-direction: column; gap: 0.5rem; }
    .post-card-body h3 { font-size: clamp(1.1rem, 2vw, 1.35rem); }
    .post-card-body p { color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6; flex: 1; }
    .post-card-meta { font-size: 0.78rem; color: var(--color-text-muted); font-family: var(--font-mono); }
    .post-card-link { color: var(--color-accent); font-size: 0.85rem; font-family: var(--font-mono); margin-top: auto; display: inline-block; }

    /* Badge */
    .badge { display: inline-block; font-size: 0.7rem; font-family: var(--font-mono); letter-spacing: 0.06em; text-transform: uppercase; padding: 3px 10px; border: 1px solid var(--color-accent); color: var(--color-accent); }
    .badge-pill { border-radius: 999px; }

    /* Category tabs */
    .cat-tabs { display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 2.5rem; }
    .cat-tab { font-size: 0.78rem; font-family: var(--font-mono); letter-spacing: 0.06em; text-transform: uppercase; padding: 6px 16px; border: 1px solid rgba(255,255,255,0.1); color: var(--color-text-muted); transition: all 0.2s; cursor: pointer; }
    .cat-tab:hover, .cat-tab.active { border-color: var(--color-accent); color: var(--color-accent); }

    /* Grid */
    .posts-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
    @media (max-width: 900px) { .posts-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 580px) { .posts-grid { grid-template-columns: 1fr; } .nav-links { display: none; } }

    /* Featured */
    .featured-post { position: relative; overflow: hidden; aspect-ratio: 21/9; margin-bottom: 3rem; background: var(--color-surface-2); }
    .featured-post img { width: 100%; height: 100%; object-fit: cover; }
    .featured-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.85) 40%, transparent); display: flex; flex-direction: column; justify-content: flex-end; padding: 2.5rem; gap: 0.75rem; }
    .featured-overlay h2 { font-size: clamp(1.5rem, 4vw, 2.5rem); color: #fff; }
    .featured-overlay p { color: rgba(255,255,255,0.7); max-width: 60ch; font-size: 0.95rem; }
    @media (max-width: 580px) { .featured-post { aspect-ratio: 4/3; } }

    /* Section header */
    .section-label { font-family: var(--font-mono); font-size: 0.7rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--color-accent); display: block; margin-bottom: 0.5rem; }
    .section-title { font-size: clamp(1.75rem, 4vw, 2.5rem); margin-bottom: 2rem; }

    /* Pagination */
    .pagination { display: flex; gap: 0.5rem; justify-content: center; margin-top: 3rem; }
    .pagination a, .pagination span { padding: 8px 14px; border: 1px solid rgba(255,255,255,0.1); font-family: var(--font-mono); font-size: 0.8rem; color: var(--color-text-muted); transition: all 0.2s; }
    .pagination a:hover { border-color: var(--color-accent); color: var(--color-accent); }
    .pagination .active { border-color: var(--color-accent); color: var(--color-accent); }

    /* Single post hero */
    .post-hero { position: relative; min-height: 60vh; display: flex; align-items: flex-end; overflow: hidden; background: var(--color-surface-2); }
    .post-hero img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .post-hero-vignette { position: absolute; inset: 0; background: linear-gradient(to top, rgba(13,13,13,0.95) 0%, rgba(13,13,13,0.3) 60%, transparent 100%); }
    .post-hero-content { position: relative; z-index: 2; padding: 3rem var(--container-padding); max-width: calc(var(--container-max) + 2 * var(--container-padding)); margin: 0 auto; width: 100%; }
    .post-hero-content h1 { font-size: clamp(2rem, 6vw, 4rem); color: #fff; max-width: 18ch; }

    /* Post body */
    .post-body { max-width: 72ch; margin: 0 auto; padding: 3rem var(--container-padding); }
    .post-body-meta { display: flex; gap: 1.5rem; flex-wrap: wrap; align-items: center; font-family: var(--font-mono); font-size: 0.78rem; color: var(--color-text-muted); margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.06); }
    .post-content { line-height: 1.85; }
    .post-content h2 { font-size: 1.75rem; margin: 2.5rem 0 1rem; }
    .post-content h3 { font-size: 1.35rem; margin: 2rem 0 0.75rem; }
    .post-content p { margin-bottom: 1.25rem; }
    .post-content a { color: var(--color-accent); text-decoration: underline; }
    .post-content blockquote { border-left: 3px solid var(--color-accent); padding-left: 1.5rem; margin: 2rem 0; font-family: var(--font-display); font-size: 1.2rem; font-style: italic; color: var(--color-text-muted); }
    .post-content pre, .post-content code { font-family: var(--font-mono); background: var(--color-surface); padding: 2px 6px; font-size: 0.85em; }
    .post-content pre { padding: 1.25rem; overflow-x: auto; margin: 1.5rem 0; }
    .post-content img { margin: 2rem auto; border-radius: 2px; }
    .post-content ul, .post-content ol { padding-left: 1.5rem; margin-bottom: 1.25rem; }
    .post-content ul { list-style: disc; }
    .post-content ol { list-style: decimal; }

    /* Related posts */
    .related-section { border-top: 1px solid rgba(255,255,255,0.06); padding: 3rem var(--container-padding); }
    .related-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 1.5rem; }
    @media (max-width: 700px) { .related-grid { grid-template-columns: 1fr; } }

    /* Page header */
    .page-header { padding: 5rem var(--container-padding) 3rem; border-bottom: 1px solid rgba(255,255,255,0.06); margin-bottom: 3rem; }
    .page-header h1 { font-size: clamp(2rem, 5vw, 3rem); }

    /* Footer */
    #blog-footer { border-top: 1px solid rgba(255,255,255,0.06); padding: 3rem var(--container-padding); margin-top: 5rem; }
    .footer-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 2rem; margin-bottom: 2rem; }
    @media (max-width: 700px) { .footer-grid { grid-template-columns: 1fr; } }
    .footer-logo img { height: 36px; margin-bottom: 0.75rem; }
    .footer-tagline { font-size: 0.85rem; color: var(--color-text-muted); }
    .footer-nav h4, .footer-contact h4 { font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; font-family: var(--font-mono); color: var(--color-accent); margin-bottom: 1rem; }
    .footer-nav ul { display: flex; flex-direction: column; gap: 0.5rem; }
    .footer-nav a, .footer-contact a { font-size: 0.9rem; color: var(--color-text-muted); transition: color 0.2s; }
    .footer-nav a:hover, .footer-contact a:hover { color: var(--color-accent); }
    .footer-contact address { font-style: normal; display: flex; flex-direction: column; gap: 0.4rem; }
    .footer-social { display: flex; gap: 1rem; margin-top: 1rem; }
    .footer-social a svg { width: 18px; height: 18px; color: var(--color-text-muted); transition: color 0.2s; }
    .footer-social a:hover svg { color: var(--color-accent); }
    .footer-bottom { font-size: 0.78rem; color: var(--color-text-muted); border-top: 1px solid rgba(255,255,255,0.04); padding-top: 1.5rem; }
    .back-link { display: inline-flex; align-items: center; gap: 0.4rem; font-family: var(--font-mono); font-size: 0.82rem; color: var(--color-text-muted); transition: color 0.2s; margin-bottom: 2rem; }
    .back-link:hover { color: var(--color-accent); }
  </style>
</head>
<body>

<nav id="blog-nav">
  <a href="https://bellatrainingcenter.com" class="nav-logo">
    <img src="https://bellatrainingcenter.com/images/Artboard 4@4x.png" alt="Bella Training Center">
  </a>
  <ul class="nav-links">
    <li><a href="https://bellatrainingcenter.com/#courses">Programs</a></li>
    <li><a href="https://bellatrainingcenter.com/#about">About</a></li>
    <li><a href="https://bellatrainingcenter.com/#gallery">Gallery</a></li>
    <li><a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.index') ? 'active' : '' }}">Blog</a></li>
    <li><a href="https://bellatrainingcenter.com/#enroll" class="nav-enroll">Enroll</a></li>
  </ul>
</nav>

<main>
  @yield('content')
</main>

<footer id="blog-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="https://bellatrainingcenter.com" class="footer-logo">
          <img src="https://bellatrainingcenter.com/images/Artboard 4@4x.png" alt="Bella Training Center">
        </a>
        <p class="footer-tagline">Visual Arts Training Center</p>
      </div>
      <nav class="footer-nav">
        <h4>Navigation</h4>
        <ul>
          <li><a href="https://bellatrainingcenter.com/#courses">Programs</a></li>
          <li><a href="https://bellatrainingcenter.com/#about">About</a></li>
          <li><a href="https://bellatrainingcenter.com/#gallery">Gallery</a></li>
          <li><a href="{{ route('blog.index') }}">Blog</a></li>
          <li><a href="https://bellatrainingcenter.com/#enroll">Enroll</a></li>
        </ul>
      </nav>
      <div class="footer-contact">
        <h4>Contact</h4>
        <address>
          <a href="tel:+251982738888">+251 98 273 8888</a>
          <a href="mailto:contact@bellatrainingcenter.com">contact@bellatrainingcenter.com</a>
          <span style="font-size:0.82rem;color:var(--color-text-muted)">Megenagna Infront of Vamdas Cinema, 5th Floor, Addis Ababa, Ethiopia</span>
        </address>
        <div class="footer-social">
          <a href="https://www.instagram.com/bellatraningcenter/" target="_blank" rel="noopener" aria-label="Instagram">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a href="https://web.facebook.com/profile.php?id=61590462646082" target="_blank" rel="noopener" aria-label="Facebook">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
          <a href="https://www.tiktok.com/@bellatrainingcenter" target="_blank" rel="noopener" aria-label="TikTok">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
          </a>
        </div>
      </div>
    </div>
    <p class="footer-bottom">&copy; {{ date('Y') }} Bella Training Center. All rights reserved.</p>
  </div>
</footer>

</body>
</html>
