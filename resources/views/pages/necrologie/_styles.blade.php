<style>
    .necro-hero { background: linear-gradient(135deg, #1c2620 0%, #2f4a37 100%); color: #fff; padding: 64px 24px 56px; text-align: center; }
    .necro-hero .necro-eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: .8rem; letter-spacing: .12em; text-transform: uppercase; opacity: .85; margin-bottom: 12px; }
    .necro-hero h1 { font-size: clamp(2rem, 5vw, 2.8rem); font-weight: 900; margin: 0 0 12px; }
    .necro-hero p { max-width: 640px; margin: 0 auto; opacity: .9; line-height: 1.6; }
    .necro-wrap { max-width: 1100px; margin: 0 auto; padding: 48px 24px 72px; }
    .necro-grid-public { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 24px; }
    .necro-tile { background: #fff; border: 1px solid #e3e7e4; border-radius: 14px; overflow: hidden; text-decoration: none; color: #1a1a1a; transition: transform .2s, box-shadow .2s; display: flex; flex-direction: column; }
    .necro-tile:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(0,0,0,.08); }
    .necro-tile-photo { aspect-ratio: 4 / 5; background: #eef1ef; display: flex; align-items: center; justify-content: center; color: #9aa8a0; font-size: 2.6rem; }
    .necro-tile-photo img { width: 100%; height: 100%; object-fit: cover; filter: grayscale(25%); }
    .necro-tile-body { padding: 16px 18px 20px; text-align: center; }
    .necro-tile-body h2 { font-size: 1.05rem; font-weight: 800; margin: 0 0 6px; }
    .necro-dates { font-size: .85rem; color: #5b6b62; }
    .necro-tile-body .necro-more { display: inline-block; margin-top: 10px; font-size: .82rem; font-weight: 700; color: #2d6a2d; }
    .necro-empty-public { text-align: center; padding: 60px 16px; color: #5b6b62; }
    .necro-detail { display: grid; grid-template-columns: 280px 1fr; gap: 40px; align-items: start; }
    .necro-detail-photo { border-radius: 14px; overflow: hidden; background: #eef1ef; aspect-ratio: 4 / 5; display: flex; align-items: center; justify-content: center; color: #9aa8a0; font-size: 3rem; }
    .necro-detail-photo img { width: 100%; height: 100%; object-fit: cover; }
    .necro-detail h2 { font-size: 1.1rem; font-weight: 800; margin: 28px 0 10px; color: #1c2620; }
    .necro-text { line-height: 1.8; color: #333; white-space: pre-line; }
    .necro-infos { list-style: none; padding: 0; margin: 16px 0 0; display: grid; gap: 8px; font-size: .92rem; color: #333; }
    .necro-infos i { width: 20px; color: #2d6a2d; }
    .necro-back { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 24px; color: #2d6a2d; font-weight: 700; text-decoration: none; }
    @media (max-width: 760px) { .necro-detail { grid-template-columns: 1fr; } .necro-detail-photo { max-width: 280px; margin: 0 auto; } }
</style>
