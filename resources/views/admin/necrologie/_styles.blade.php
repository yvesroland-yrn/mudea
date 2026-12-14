<style>
    .necro-flash { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: .88rem; }
    .necro-flash--ok { background: #e8f5e9; color: #1b5e20; border: 1px solid #c8e6c9; }
    .necro-flash--ko { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
    .necro-flash--info { background: #fff8e1; color: #8a5300; border: 1px solid #ffe0a3; }
    .necro-toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
    .necro-toolbar h1 { font-size: 1.15rem; font-weight: 800; color: var(--text); margin: 0; }
    .necro-toolbar h1 span { color: var(--text-light); font-weight: 600; }
    .necro-btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 10px; border: none; font-weight: 700; font-size: .85rem; cursor: pointer; text-decoration: none; }
    .necro-btn--primary { background: var(--green); color: #fff; }
    .necro-btn--primary:hover { background: var(--green-dark); color: #fff; }
    .necro-btn--ghost { background: #eceff1; color: #37474f; }
    .necro-filters { display: flex; gap: 10px; flex-wrap: wrap; background: #fff; padding: 14px; border-radius: 14px; box-shadow: var(--shadow-sm); margin-bottom: 18px; }
    .necro-filters input, .necro-filters select { padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: .85rem; }
    .necro-card { background: #fff; border-radius: 14px; box-shadow: var(--shadow-sm); overflow: hidden; }
    .necro-table { width: 100%; border-collapse: collapse; }
    .necro-table th { text-align: left; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; color: var(--text-light); padding: 12px 16px; background: #f8faf9; }
    .necro-table td { padding: 12px 16px; border-top: 1px solid var(--border); font-size: .85rem; vertical-align: middle; }
    .necro-person { display: flex; align-items: center; gap: 12px; }
    .necro-photo { width: 44px; height: 44px; border-radius: 50%; object-fit: cover; background: #eceff1; display: flex; align-items: center; justify-content: center; color: #90a4ae; flex-shrink: 0; }
    .necro-status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: .7rem; font-weight: 800; }
    .necro-status--publie { background: #e8f5e9; color: #1b5e20; }
    .necro-status--en_attente { background: #fff8e1; color: #b26a00; }
    .necro-status--brouillon { background: #eceff1; color: #546e7a; }
    .necro-status--archive { background: #fff3e0; color: #e65100; }
    .necro-actions { display: flex; gap: 6px; }
    .necro-actions form { display: inline; margin: 0; }
    .necro-icon { width: 30px; height: 30px; border-radius: 8px; border: none; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; font-size: .78rem; text-decoration: none; }
    .necro-icon--edit { background: #e3f2fd; color: #1565c0; }
    .necro-icon--del { background: #ffebee; color: #c62828; }
    .necro-icon--ok { background: #e8f5e9; color: #1b5e20; }
    .necro-icon--ko { background: #fff3e0; color: #e65100; }
    .necro-icon--view { background: #f3e5f5; color: #6a1b9a; }
    .necro-empty { text-align: center; padding: 48px 16px; color: var(--text-light); }
    .necro-form { background: #fff; border-radius: 14px; box-shadow: var(--shadow-sm); padding: 24px; }
    .necro-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px 20px; }
    .necro-field { display: flex; flex-direction: column; gap: 6px; }
    .necro-field--full { grid-column: 1 / -1; }
    .necro-field label { font-size: .8rem; font-weight: 700; color: var(--text-mid); }
    .necro-field input, .necro-field textarea, .necro-field select { padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: .9rem; font-family: inherit; }
    .necro-field textarea { min-height: 120px; resize: vertical; }
    .necro-field small { color: var(--text-light); font-size: .75rem; }
    .necro-error { color: #c62828; font-size: .75rem; }
    .necro-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; flex-wrap: wrap; }
    @media (max-width: 760px) { .necro-grid { grid-template-columns: 1fr; } .necro-table th:nth-child(3), .necro-table td:nth-child(3) { display: none; } }
</style>
