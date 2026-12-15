<style>
  /* ---------- Shop layout ---------- */
  .shop-layout { display: grid; grid-template-columns: 268px minmax(0, 1fr); gap: var(--pc-s-6); align-items: start; }
  .shop-main { min-width: 0; }

  /* ---------- Sidebar / filter panel ---------- */
  .shop-side {
    position: sticky; top: calc(var(--pc-header-h) + 20px);
    background: var(--pc-surface); border: 1px solid var(--pc-line-soft);
    border-radius: var(--pc-r-lg); padding: var(--pc-s-4); max-height: calc(100vh - var(--pc-header-h) - 40px);
    overflow-y: auto;
  }
  .filter-head { display: flex; align-items: center; justify-content: space-between; gap: var(--pc-s-3); margin-bottom: var(--pc-s-4); }
  .filter-title {
    font-size: var(--pc-fs-sm); font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
    color: var(--pc-ink); margin: 0 0 var(--pc-s-3); display: flex; align-items: center; gap: .4rem;
  }
  .filter-block { padding-bottom: var(--pc-s-4); margin-bottom: var(--pc-s-4); border-bottom: 1px solid var(--pc-line-soft); }
  .filter-block:last-of-type { border-bottom: 0; }
  .filter-list { display: grid; gap: .1rem; }
  .filter-list-inline { display: flex; flex-wrap: wrap; gap: .4rem; }
  .filter-link {
    display: flex; align-items: center; justify-content: space-between; gap: .5rem;
    padding: .45rem .6rem; border-radius: var(--pc-r-sm); font-size: var(--pc-fs-sm);
    color: var(--pc-body); transition: var(--pc-t-fast);
  }
  .filter-link:hover { background: var(--pc-surface-alt); color: var(--pc-brand); }
  .filter-link.active { background: var(--pc-brand); color: #fff; font-weight: 600; }
  .filter-count {
    font-size: .6875rem; background: var(--pc-surface-alt); color: var(--pc-muted);
    padding: .05rem .45rem; border-radius: var(--pc-r-pill); min-width: 22px; text-align: center;
  }
  .filter-link.active .filter-count { background: rgba(255, 255, 255, .2); color: #fff; }

  .filter-chip {
    display: inline-block; padding: .3rem .75rem; border: 1px solid var(--pc-line);
    border-radius: var(--pc-r-pill); font-size: var(--pc-fs-xs); color: var(--pc-body); transition: var(--pc-t-fast);
  }
  .filter-chip:hover { border-color: var(--pc-brand); color: var(--pc-brand); }
  .filter-chip.active { background: var(--pc-brand); border-color: var(--pc-brand); color: #fff; font-weight: 600; }

  .filter-price { display: flex; align-items: center; gap: .5rem; }
  .filter-price input {
    width: 100%; min-width: 0; padding: .5rem .65rem; font-size: var(--pc-fs-sm);
    border: 1px solid var(--pc-line); border-radius: var(--pc-r-sm); outline: 0; transition: var(--pc-t-fast);
  }
  .filter-price input:focus { border-color: var(--pc-brand-600); box-shadow: 0 0 0 3px rgba(43, 58, 92, .1); }

  .filter-swatches { display: flex; gap: .55rem; flex-wrap: wrap; }
  .filter-swatch { display: block; width: 32px; height: 32px; border-radius: 50%; padding: 3px; border: 2px solid transparent; transition: var(--pc-t-fast); }
  .filter-swatch span { display: block; width: 100%; height: 100%; border-radius: 50%; background: var(--swatch); box-shadow: inset 0 0 0 1px rgba(0, 0, 0, .18); }
  .filter-swatch:hover { transform: scale(1.08); }
  .filter-swatch.active { border-color: var(--pc-brand); }

  .filter-check { display: flex; align-items: center; gap: .5rem; font-size: var(--pc-fs-sm); color: var(--pc-body); cursor: pointer; }
  .filter-check input { width: 16px; height: 16px; accent-color: var(--pc-brand); cursor: pointer; }

  .filter-clear {
    display: inline-flex; align-items: center; gap: .3rem; margin-top: var(--pc-s-2);
    font-size: var(--pc-fs-xs); color: var(--pc-danger); transition: color var(--pc-t-fast);
  }
  .filter-clear:hover { color: var(--pc-danger-bg); text-decoration: underline; }

  /* ---------- Toolbar ---------- */
  .shop-toolbar {
    display: flex; gap: var(--pc-s-3); align-items: center; flex-wrap: wrap;
    background: var(--pc-surface); border: 1px solid var(--pc-line-soft);
    border-radius: var(--pc-r-lg); padding: var(--pc-s-3); margin-bottom: var(--pc-s-4);
  }
  .shop-toolbar-right { display: flex; align-items: center; gap: var(--pc-s-3); margin-left: auto; flex-wrap: wrap; }
  .shop-search-form {
    display: flex; align-items: center; gap: .4rem; flex: 1 1 240px;
    background: var(--pc-surface-alt); border: 1px solid transparent; border-radius: var(--pc-r-pill);
    padding: .2rem .25rem .2rem .9rem; transition: var(--pc-t);
  }
  .shop-search-form:focus-within { border-color: var(--pc-accent); background: #fff; box-shadow: 0 0 0 3px rgba(200, 169, 81, .14); }
  .shop-search-form input { flex: 1; min-width: 0; border: 0; background: transparent; outline: 0; font-size: var(--pc-fs-sm); padding: .45rem 0; color: var(--pc-ink); }
  .shop-search-form button { border: 0; background: var(--pc-brand); color: #fff; width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; transition: var(--pc-t-fast); }
  .shop-search-form button:hover { background: var(--pc-brand-700); }
  .shop-count { font-size: var(--pc-fs-xs); color: var(--pc-muted); white-space: nowrap; }
  .shop-sort { width: auto; min-width: 165px; padding: .5rem 2rem .5rem .8rem; border-radius: var(--pc-r-pill); font-size: var(--pc-fs-sm); border: 1px solid var(--pc-line); }

  /* ---------- Active filter chips ---------- */
  .shop-chips { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: var(--pc-s-4); align-items: center; }
  .shop-chip {
    display: inline-flex; align-items: center; gap: .35rem; padding: .3rem .75rem;
    border: 1px solid var(--pc-line); border-radius: var(--pc-r-pill);
    font-size: var(--pc-fs-xs); color: var(--pc-body); background: var(--pc-surface);
  }
  .shop-chip.active { background: var(--pc-brand); border-color: var(--pc-brand); color: #fff; font-weight: 600; }
  .shop-chip a { display: inline-grid; place-items: center; width: 16px; height: 16px; border-radius: 50%; color: inherit; opacity: .75; }
  .shop-chip a:hover { opacity: 1; background: rgba(255, 255, 255, .2); }
  .shop-chip-clear { color: var(--pc-danger); border-style: dashed; }
  .shop-chip-clear:hover { border-color: var(--pc-danger); }

  /* ---------- Pager ---------- */
  .shop-pager { margin-top: var(--pc-s-6); }
  .shop-pager .pagination { justify-content: center; gap: .25rem; }
  .shop-pager .page-link {
    border: 1px solid var(--pc-line); border-radius: var(--pc-r-sm) !important;
    color: var(--pc-body); font-size: var(--pc-fs-sm); padding: .45rem .8rem; margin: 0 .1rem;
    transition: var(--pc-t-fast);
  }
  .shop-pager .page-link:hover { background: var(--pc-surface-alt); color: var(--pc-brand); }
  .shop-pager .active .page-link { background: var(--pc-brand); border-color: var(--pc-brand); color: #fff; }
  .shop-pager .disabled .page-link { color: var(--pc-muted); background: transparent; }

  /* ---------- Category / material hero strip ---------- */
  .shop-hero {
    display: flex; gap: var(--pc-s-4); align-items: center;
    background: var(--pc-surface); border: 1px solid var(--pc-line-soft);
    border-radius: var(--pc-r-lg); padding: var(--pc-s-4); margin-bottom: var(--pc-s-5);
  }
  .shop-hero-img { flex: 0 0 96px; height: 96px; border-radius: var(--pc-r-md); overflow: hidden; background: var(--pc-surface-alt); }
  .shop-hero-img img { width: 100%; height: 100%; object-fit: cover; }
  .shop-hero h1 { font-size: var(--pc-fs-xl); margin-bottom: .25rem; }
  .shop-hero p { margin: 0; color: var(--pc-muted); font-size: var(--pc-fs-sm); }

  /* ---------- Material grid ---------- */
  .material-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: var(--pc-s-4); }

  /* ---------- Responsive ---------- */
  @media (max-width: 991.98px) {
    .shop-layout { grid-template-columns: 1fr; }
    .shop-side { position: static; max-height: none; }
    .shop-toolbar-right { width: 100%; margin-left: 0; }
    .shop-sort { flex: 1; }
  }
  @media (max-width: 575.98px) {
    .shop-hero { flex-direction: column; align-items: flex-start; }
    .shop-hero-img { flex: none; width: 100%; height: 150px; }
    .shop-toolbar { padding: var(--pc-s-3); }
  }
</style>
