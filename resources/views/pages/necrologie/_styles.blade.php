<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<style>
  /* Même charte que les pages Projets / Éducation / Actualités */
  :root {
    --green: #1b5e20; --green-dark: #0a3d14; --green-mid: #2e7d32; --green-light: #e8f5e9;
    --gold: #f5a623; --gold-dark: #d4880a; --gold-light: #fff8e1;
    --white: #ffffff; --cream: #f5f7f5; --border: #dde8df;
    --text: #1a2e25; --text-mid: #455d4f; --text-light: #7a9585;
    --shadow-sm: 0 2px 10px rgba(0,0,0,.07); --shadow-md: 0 6px 24px rgba(0,0,0,.11);
    --radius-md: 14px; --radius-lg: 20px;
  }
  body { font-family: 'Nunito', sans-serif; background: var(--cream); color: var(--text); line-height: 1.6; }

  /* ─── HERO ─── */
  .hero-split { display: grid; grid-template-columns: 1fr 1fr; min-height: 340px; }
  .hero-left {
    padding: 56px 52px 56px max(28px, calc((100vw - 1280px) / 2));
    display: flex; flex-direction: column; justify-content: center;
    background: linear-gradient(135deg, #071f0b 0%, #1b5e20 100%);
    position: relative; z-index: 2;
  }
  .hero-left::after {
    content: ''; position: absolute; top: 0; right: -36px; bottom: 0; width: 72px;
    background: linear-gradient(135deg, #071f0b 0%, #1b5e20 100%);
    clip-path: polygon(0 0, 0 100%, 100% 100%); z-index: 3;
  }
  .hero-title { font-family: 'Playfair Display', serif; font-size: clamp(2.4rem, 5vw, 3.8rem); font-weight: 900; color: #fff; line-height: 1.05; letter-spacing: -.02em; margin: 0 0 10px; }
  .hero-subtitle { font-size: 1.05rem; font-weight: 700; color: var(--gold); margin: 0 0 6px; line-height: 1.35; }
  .hero-accent-line { width: 44px; height: 3px; background: var(--gold); border-radius: 2px; margin-bottom: 16px; }
  .hero-desc { color: rgba(255,255,255,.82); font-size: .92rem; line-height: 1.85; max-width: 420px; margin: 0; }
  .hero-right { position: relative; overflow: hidden; background: #0a3d14; }
  .hero-right img { width: 100%; height: 100%; object-fit: cover; display: block; filter: grayscale(35%); }
  .hero-right-overlay { position: absolute; inset: 0; background: linear-gradient(to right, rgba(7,31,11,.55) 0%, transparent 55%); }

  /* ─── CONTENU ─── */
  .necro-wrap { max-width: 1200px; margin: 0 auto; padding: 40px 40px 72px; }
  .sec-title { display: flex; align-items: center; gap: 10px; font-size: 1.05rem; font-weight: 800; color: var(--text); text-transform: uppercase; letter-spacing: .04em; margin: 0 0 22px; }
  .sec-title i { color: var(--gold); }
  .necro-grid-public { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 24px; }
  .necro-tile { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow: hidden; text-decoration: none; color: var(--text); transition: transform .2s, box-shadow .2s; display: flex; flex-direction: column; }
  .necro-tile:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
  .necro-tile-photo { aspect-ratio: 4 / 5; background: var(--green-light); display: flex; align-items: center; justify-content: center; color: var(--green-mid); font-size: 2.6rem; }
  .necro-tile-photo img { width: 100%; height: 100%; object-fit: cover; }
  .necro-tile-body { padding: 16px 18px 20px; text-align: center; border-top: 3px solid var(--gold); }
  .necro-tile-body h2 { font-family: 'Playfair Display', serif; font-size: 1.15rem; font-weight: 700; margin: 0 0 6px; color: var(--green-dark); }
  .necro-dates { font-size: .85rem; color: var(--text-mid); }
  .necro-more { display: inline-block; margin-top: 10px; font-size: .82rem; font-weight: 800; color: var(--green); }
  .necro-empty-public { text-align: center; padding: 56px 24px; background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-lg); color: var(--text-mid); box-shadow: var(--shadow-sm); }
  .necro-empty-public i { font-size: 2.4rem; color: var(--green-mid); display: block; margin-bottom: 12px; }
  .necro-empty-public a { display: inline-block; margin-top: 16px; background: var(--green); color: #fff; padding: 10px 22px; border-radius: 999px; font-weight: 800; text-decoration: none; }

  /* ─── DÉTAIL ─── */
  .necro-back { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 24px; color: var(--green); font-weight: 800; text-decoration: none; }
  .necro-detail { display: grid; grid-template-columns: 300px 1fr; gap: 40px; align-items: start; background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); padding: 32px; }
  .necro-detail-photo { border-radius: var(--radius-md); overflow: hidden; background: var(--green-light); aspect-ratio: 4 / 5; display: flex; align-items: center; justify-content: center; color: var(--green-mid); font-size: 3rem; border-bottom: 4px solid var(--gold); }
  .necro-detail-photo img { width: 100%; height: 100%; object-fit: cover; }
  .necro-detail h2 { font-family: 'Playfair Display', serif; font-size: 1.35rem; font-weight: 700; margin: 28px 0 12px; color: var(--green-dark); }
  .necro-text { line-height: 1.85; color: var(--text); white-space: pre-line; }
  .necro-infos { list-style: none; padding: 0; margin: 18px 0 0; display: grid; gap: 8px; font-size: .92rem; color: var(--text-mid); }
  .necro-infos i { width: 20px; color: var(--gold-dark); }

  @media (max-width: 860px) {
    .hero-split { grid-template-columns: 1fr; }
    .hero-left::after { display: none; }
    .hero-right { min-height: 200px; }
    .necro-wrap { padding: 28px 20px 56px; }
    .necro-detail { grid-template-columns: 1fr; padding: 22px; }
    .necro-detail-photo { max-width: 280px; margin: 0 auto; }
  }
</style>
