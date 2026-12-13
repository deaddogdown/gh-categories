<?php
// index.php
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>gh-categories</title>
  <style>
    :root {
      color-scheme: dark;
      --bg: #161616;
      --panel: #1e1e1e;
      --panel-2: #252525;
      --border: #333;
      --text: #e8e8e8;
      --muted: #8a8a8a;
      --desc: #b3b3b3;
      --accent: #4a9eff;
      --accent-soft: rgba(74, 158, 255, 0.14);
      --danger: #e5534b;
      --green-tint: rgba(46, 160, 67, 0.1);
      --green-border: rgba(46, 160, 67, 0.3);
    }
    * { box-sizing: border-box; }
    body {
      margin: 0 auto;
      padding: 32px 40px 64px;
      width: 85vw;
      max-width: 1800px; 
      background: var(--bg);
      color: var(--text);
      font: 16px/1.5 system-ui, -apple-system, Segoe UI, sans-serif;
    }
    
    .sticky-header {
      position: sticky;
      top: 0;
      z-index: 100;
      background: var(--bg);
      padding-top: 32px;
      margin: -32px -40px 0 -40px;
      padding-left: 40px;
      padding-right: 40px;
      padding-bottom: 1px;
      box-shadow: 0 10px 15px -5px var(--bg);
    }

    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 20px;
    }
    
    .title-area {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    h1 {
      margin: 0;
      font-size: 22px;
      font-weight: 600;
      letter-spacing: -0.01em;
    }
    
    /* Clickable Username */
    .username-display {
      color: var(--muted);
      font-size: 20px;
      font-weight: 400;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 4px 8px;
      border-radius: 6px;
      transition: background 0.12s, color 0.12s;
    }
    .username-display:hover {
      background: var(--panel-2);
      color: var(--text);
    }
    .username-display .edit-hint {
      font-size: 14px;
      color: var(--accent);
      opacity: 0.8;
    }

    button {
      font: inherit;
      color: var(--text);
      background: var(--panel-2);
      border: 1px solid var(--border);
      border-radius: 6px;
      padding: 8px 16px;
      cursor: pointer;
      transition: border-color 0.12s, background 0.12s;
    }
    button:hover { border-color: #555; background: #2c2c2c; }
    button:disabled { opacity: 0.5; cursor: default; }
    input[type="text"] {
      font: inherit;
      color: var(--text);
      background: var(--panel-2);
      border: 1px solid var(--border);
      border-radius: 6px;
      padding: 8px 12px;
      outline: none;
    }
    input[type="text"]:focus { border-color: var(--accent); }

    .setup-form {
      display: flex;
      gap: 8px;
      align-items: center;
    }
    .setup-form input { width: 200px; }

    .pill-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
      padding: 12px 16px;
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 8px;
      margin-bottom: 20px;
      min-height: 56px;
    }
    #pillList { display: flex; flex-wrap: wrap; gap: 8px; }
    .pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 14px;
      border-radius: 999px;
      border: 1px solid var(--border);
      background: var(--panel-2);
      font-size: 15px;
      cursor: pointer;
      user-select: none;
      transition: border-color 0.12s, background 0.12s;
    }
    .pill:hover { border-color: #555; }
    .pill.active {
      border-color: var(--accent);
      background: var(--accent-soft);
    }
    .pill .x {
      border: 0;
      background: transparent;
      color: var(--muted);
      padding: 0 2px;
      font-size: 16px;
      line-height: 1;
    }
    .pill .x:hover:not(:disabled) { color: var(--danger); background: transparent; }
    .pill .x:disabled { cursor: default; opacity: 0; pointer-events: none; }
    .pill-form { display: inline-flex; gap: 8px; margin-left: auto; }
    .pill-form input { width: 180px; padding: 6px 10px; }

    .tabs {
      display: flex;
      gap: 4px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 20px;
    }
    .tab {
      border: 1px solid transparent;
      border-bottom: 0;
      border-radius: 6px 6px 0 0;
      background: transparent;
      color: var(--muted);
      padding: 10px 20px;
      margin-bottom: -1px;
      font-weight: 500;
      font-size: 16px;
    }
    .tab:hover { color: var(--text); background: transparent; border-color: transparent; }
    .tab.active {
      color: var(--text);
      background: var(--panel);
      border-color: var(--border);
      border-bottom-color: var(--panel);
    }

    .filter-bar {
      display: flex;
      align-items: center;
      gap: 16px;
      padding-bottom: 16px;
    }
    .filter-bar input[type="text"] {
      flex: 1;
      max-width: 400px;
    }
    .checkbox-label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      color: var(--muted);
      font-size: 15px;
    }
    .checkbox-label input { accent-color: var(--accent); width: 16px; height: 16px; cursor: pointer; }

    .status {
      color: var(--muted);
      font-size: 14px;
      margin-bottom: 16px;
      min-height: 1.2em;
    }
    .hidden { display: none !important; }

    /* ---------- Category View (Tree) ---------- */
    details {
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 8px;
      margin-bottom: 12px;
      overflow: hidden;
    }
    summary {
      cursor: pointer;
      font-weight: 600;
      padding: 14px 18px;
      display: flex;
      justify-content: space-between;
      list-style: none;
      user-select: none;
      font-size: 16px;
      background: var(--green-tint);
      border-bottom: 1px solid transparent;
    }
    summary::-webkit-details-marker { display: none; }
    summary:hover { background: rgba(46, 160, 67, 0.15); }
    details[open] summary {
      border-bottom-color: var(--green-border);
    }
    summary .count {
      color: var(--muted);
      font-weight: 400;
      font-size: 14px;
    }
    
    .tree-list {
      margin: 0;
      padding: 0;
      list-style: none;
    }
    
    .tree-row {
      display: flex;
      align-items: center;
      padding: 10px 18px 10px 32px;
      border-bottom: 1px solid var(--border);
      font-size: 15px;
      gap: 16px;
    }
    .tree-row:last-child { border-bottom: 0; }
    
    .tree-name {
      font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
      width: 250px;
      flex-shrink: 0;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    
    .tree-desc {
      flex: 1;
      color: var(--desc);
      font-size: 14px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    
    .tree-actions {
      display: flex;
      align-items: center;
      gap: 16px;
      flex-shrink: 0;
    }

    /* ---------- Repo List View (Flat) ---------- */
    .repo-list {
      border: 1px solid var(--border);
      border-radius: 8px;
      overflow: hidden;
    }
    
    .flat-row {
      display: flex;
      flex-direction: column;
      gap: 8px;
      padding: 16px 20px;
      border-bottom: 1px solid var(--border);
      background: var(--panel);
    }
    .flat-row:last-child { border-bottom: 0; }
    
    .flat-top {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 16px;
    }

    .repo-name {
      font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
    }
    .repo-name:hover { color: var(--accent); }
    
    .repo-desc {
      font-size: 14px;
      color: var(--desc);
      margin-bottom: 4px;
    }

    .repo-url, .repo-settings {
      color: var(--muted);
      text-decoration: none;
      font-size: 14px;
      padding: 4px 8px;
      border: 1px solid transparent;
      border-radius: 4px;
      transition: color 0.12s, background 0.12s, border-color 0.12s;
    }
    .repo-url:hover, .repo-settings:hover {
      color: var(--text);
      background: var(--panel-2);
      border-color: var(--border);
    }

    .assign-pills { 
      display: flex; 
      flex-wrap: wrap; 
      gap: 6px; 
      justify-content: flex-end;
      width: 100%;
    }
    
    .assign-pills button {
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 14px;
      color: var(--muted);
      background: transparent;
    }
    .assign-pills button:hover { color: var(--text); }
    .assign-pills button.selected {
      color: var(--text);
      border-color: var(--accent);
      background: var(--accent-soft);
    }
    .empty {
      color: var(--muted);
      padding: 24px;
      text-align: center;
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 8px;
    }
  </style>
</head>
<body>
  
  <div class="sticky-header">
    <header>
      <div class="title-area">
        <h1>gh-categories</h1>
        <!-- Clickable Username Display -->
        <span id="usernameDisplay" class="username-display hidden" title="Click to edit username">
          <span id="usernameText"></span>
          <span class="edit-hint">✎</span>
        </span>
        <!-- Setup Form -->
        <form id="setupForm" class="setup-form hidden">
          <input id="usernameInput" type="text" placeholder="Your GitHub username..." required>
          <button type="submit">Save</button>
        </form>
      </div>
      <button id="fetchBtn" type="button" class="hidden">Fetch Repos</button>
    </header>

    <section class="pill-bar" aria-label="Categories">
      <div id="pillList"></div>
      <form id="catForm" class="pill-form" autocomplete="off">
        <input id="catInput" type="text" placeholder="New category…" autocomplete="off">
        <button type="submit">Add</button>
      </form>
    </section>

    <nav class="tabs" role="tablist">
      <button class="tab active" data-tab="tree" type="button" role="tab">Category</button>
      <button class="tab" data-tab="flat" type="button" role="tab">Repo List</button>
    </nav>
    
    <div id="filterBar" class="filter-bar">
      <input id="searchInput" type="text" placeholder="Search repos by name or description...">
      <label class="checkbox-label">
        <input type="checkbox" id="untaggedCheck">
        Untagged only
      </label>
    </div>
  </div>

  <div id="status" class="status"></div>

  <main id="treeView"></main>
  <main id="flatView" class="hidden"></main>

  <script>
    const state = {
      config: { username: '' },
      repos: [],
      categories: [],
      assignments: {},
      activeBrush: null,
      currentTab: 'tree',
      searchQuery: '',
      showUntaggedOnly: false
    };

    const $ = (id) => document.getElementById(id);
    const setStatus = (msg) => { $('status').textContent = msg; };

    function sortCategories() {
      state.categories.sort((a, b) => a.localeCompare(b));
    }

    async function loadConfig() {
      try {
        const res = await fetch('config.json', { cache: 'no-store' });
        if (res.ok) {
          const data = await res.json();
          if (data && data.username) state.config.username = data.username;
        }
      } catch {}
    }

    async function saveConfig(username) {
      try {
        const res = await fetch('save_config.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username })
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        state.config.username = username;
        renderHeader();
        return true;
      } catch (err) {
        setStatus(`Failed to save config: ${err.message}`);
        return false;
      }
    }

    async function loadPills() {
      try {
        const res = await fetch('pill.json', { cache: 'no-store' });
        if (res.ok) {
          const data = await res.json();
          if (Array.isArray(data)) state.categories = data.filter((c) => typeof c === 'string');
        }
      } catch {}
      sortCategories();
      state.activeBrush = state.categories[0] || null;
    }

    async function savePills() {
      try {
        const res = await fetch('save_pills.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(state.categories)
        });
        if (!res.ok) setStatus(`Failed to save pills (HTTP ${res.status}).`);
      } catch (err) {
        setStatus(`savePills error: ${err.message}`);
      }
    }

    async function loadRepos() {
      if (!state.config.username) return;
      try {
        const res = await fetch('gh.json', { cache: 'no-store' });
        const data = res.ok ? await res.json() : [];
        
        if (Array.isArray(data)) {
          state.repos = data.map(item => {
            if (typeof item === 'string') return { name: item, desc: '' };
            if (item && typeof item === 'object' && item.name) return item;
            return null;
          }).filter(Boolean);
        }
      } catch {
        state.repos = [];
      }
    }

    async function loadAssignments() {
      try {
        const res = await fetch('cat.json', { cache: 'no-store' });
        if (res.ok) {
          const data = await res.json();
          if (data && typeof data.assignments === 'object' && !Array.isArray(data.assignments)) {
            state.assignments = data.assignments;
          }
        }
      } catch {}
    }

    async function saveCat() {
      try {
        const res = await fetch('save_cat.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            categories: state.categories,
            assignments: state.assignments
          })
        });
        if (!res.ok) setStatus(`Failed to save cat.json (HTTP ${res.status}).`);
      } catch (err) {
        setStatus(`saveCat error: ${err.message}`);
      }
    }

    async function fetchRepos() {
      if (!state.config.username) return;
      $('fetchBtn').disabled = true;
      setStatus('Fetching repos from GitHub…');
      try {
        const res = await fetch('fetch_repo.php', { cache: 'no-store' });
        if (!res.ok) {
          setStatus(`Fetch failed (HTTP ${res.status}).`);
          return;
        }
        await loadRepos();
        setStatus(`Fetched ${state.repos.length} repos.`);
        renderTree();
        renderFlat();
      } catch (err) {
        setStatus(`Fetch error: ${err.message}`);
      } finally {
        $('fetchBtn').disabled = false;
      }
    }

    function renderHeader() {
      if (state.config.username) {
        // Show display mode
        $('usernameText').textContent = `/ ${state.config.username}`;
        $('usernameDisplay').classList.remove('hidden');
        $('setupForm').classList.add('hidden');
        $('fetchBtn').classList.remove('hidden');
      } else {
        // Show setup mode
        $('usernameDisplay').classList.add('hidden');
        $('setupForm').classList.remove('hidden');
        $('fetchBtn').classList.add('hidden');
        setStatus('Please enter your GitHub username to get started.');
      }
    }

    function renderPills() {
      const wrap = $('pillList');
      wrap.innerHTML = '';
      const isTree = state.currentTab === 'tree';
      
      state.categories.forEach((cat) => {
        const pill = document.createElement('span');
        pill.className = 'pill' + (state.activeBrush === cat ? ' active' : '');
        pill.title = isTree ? 'Switch to Repo List to edit pills' : 'Click to set as active brush';

        const label = document.createElement('span');
        label.textContent = cat;

        const del = document.createElement('button');
        del.type = 'button';
        del.className = 'x';
        del.textContent = '×';
        del.title = 'Delete category';
        del.disabled = isTree;

        pill.addEventListener('click', () => {
          state.activeBrush = state.activeBrush === cat ? null : cat;
          renderPills();
        });

        del.addEventListener('click', async (e) => {
          e.stopPropagation();
          if (isTree) return;
          state.categories = state.categories.filter((c) => c !== cat);
          for (const repo of Object.keys(state.assignments)) {
            if (state.assignments[repo] === cat) delete state.assignments[repo];
          }
          if (state.activeBrush === cat) state.activeBrush = state.categories[0] || null;
          renderAll();
          await savePills();
          await saveCat();
        });

        pill.append(label, del);
        wrap.append(pill);
      });
    }

    function renderTree() {
      const root = $('treeView');
      root.innerHTML = '';

      if (!state.config.username) return;

      if (!state.repos.length) {
        const empty = document.createElement('div');
        empty.className = 'empty';
        empty.textContent = 'No repos yet. Click "Fetch Repos" to load them.';
        root.append(empty);
        return;
      }

      const groups = [...state.categories, 'Uncategorized'];
      const q = state.searchQuery.toLowerCase();
      let hasVisibleItems = false;

      groups.forEach((group) => {
        const items = state.repos
          .filter((r) => (state.assignments[r.name] || 'Uncategorized') === group)
          .filter((r) => {
            if (state.showUntaggedOnly && state.assignments[r.name]) return false;
            if (q && !r.name.toLowerCase().includes(q) && !(r.desc && r.desc.toLowerCase().includes(q))) return false;
            return true;
          })
          .sort((a, b) => a.name.localeCompare(b.name));

        if (!items.length) return;
        hasVisibleItems = true;

        const details = document.createElement('details');
        details.open = true;

        const summary = document.createElement('summary');
        const name = document.createElement('span');
        name.textContent = group;
        const count = document.createElement('span');
        count.className = 'count';
        count.textContent = String(items.length);
        summary.append(name, count);

        const ul = document.createElement('ul');
        ul.className = 'tree-list';
        
        items.forEach((repoObj) => {
          const li = document.createElement('li');
          li.className = 'tree-row';

          const nameEl = document.createElement('span');
          nameEl.className = 'tree-name';
          nameEl.textContent = repoObj.name;
          nameEl.title = repoObj.name;

          const descEl = document.createElement('span');
          descEl.className = 'tree-desc';
          descEl.textContent = repoObj.desc || '';
          descEl.title = repoObj.desc || '';

          const actionsEl = document.createElement('div');
          actionsEl.className = 'tree-actions';

          const settingsEl = document.createElement('a');
          settingsEl.className = 'repo-settings';
          settingsEl.href = `https://github.com/${state.config.username}/${repoObj.name}/settings`;
          settingsEl.target = '_blank';
          settingsEl.rel = 'noopener noreferrer';
          settingsEl.textContent = '⚙';
          settingsEl.title = 'Repo Settings';

          const linkEl = document.createElement('a');
          linkEl.className = 'repo-url';
          linkEl.href = `https://github.com/${state.config.username}/${repoObj.name}`;
          linkEl.target = '_blank';
          linkEl.rel = 'noopener noreferrer';
          linkEl.textContent = 'visit repo';

          actionsEl.append(settingsEl, linkEl);
          li.append(nameEl, descEl, actionsEl);
          ul.append(li);
        });

        details.append(summary, ul);
        root.append(details);
      });

      if (!hasVisibleItems) {
        const empty = document.createElement('div');
        empty.className = 'empty';
        empty.textContent = 'No repos match your filters.';
        root.append(empty);
      }
    }

    function renderFlat() {
      const root = $('flatView');
      root.innerHTML = '';

      if (!state.config.username) return;

      if (!state.repos.length) {
        const empty = document.createElement('div');
        empty.className = 'empty';
        empty.textContent = 'No repos yet. Click "Fetch Repos" to load them.';
        root.append(empty);
        return;
      }

      let displayRepos = state.repos;
      const q = state.searchQuery.toLowerCase();
      
      if (q) {
        displayRepos = displayRepos.filter(r => 
          r.name.toLowerCase().includes(q) || 
          (r.desc && r.desc.toLowerCase().includes(q))
        );
      }
      
      if (state.showUntaggedOnly) {
        displayRepos = displayRepos.filter(r => !state.assignments[r.name]);
      }

      if (!displayRepos.length) {
        const empty = document.createElement('div');
        empty.className = 'empty';
        empty.textContent = 'No repos match your filters.';
        root.append(empty);
        return;
      }

      const list = document.createElement('div');
      list.className = 'repo-list';
      
      const sortedCats = [...state.categories].sort((a, b) => a.localeCompare(b));

      displayRepos.forEach((repoObj) => {
        const repo = repoObj.name;
        const desc = repoObj.desc;

        const row = document.createElement('div');
        row.className = 'flat-row';

        const topRow = document.createElement('div');
        topRow.className = 'flat-top';
        
        const nameEl = document.createElement('span');
        nameEl.className = 'repo-name';
        nameEl.textContent = repo;
        nameEl.addEventListener('click', async () => {
          if (!state.activeBrush) return;
          if (state.assignments[repo] === state.activeBrush) {
            delete state.assignments[repo];
          } else {
            state.assignments[repo] = state.activeBrush;
          }
          renderTree();
          renderFlat();
          await saveCat();
        });

        const linkEl = document.createElement('a');
        linkEl.className = 'repo-url';
        linkEl.href = `https://github.com/${state.config.username}/${repo}`;
        linkEl.target = '_blank';
        linkEl.rel = 'noopener noreferrer';
        linkEl.textContent = 'visit repo';

        topRow.append(nameEl, linkEl);

        const descEl = document.createElement('div');
        descEl.className = 'repo-desc';
        descEl.textContent = desc || '';
        
        const picks = document.createElement('div');
        picks.className = 'assign-pills';

        sortedCats.forEach((cat) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.textContent = cat;
          if (state.assignments[repo] === cat) btn.classList.add('selected');
          btn.addEventListener('click', async () => {
            if (state.assignments[repo] === cat) {
              delete state.assignments[repo];
            } else {
              state.assignments[repo] = cat;
            }
            renderTree();
            renderFlat();
            await saveCat();
          });
          picks.append(btn);
        });

        row.append(topRow, descEl, picks);
        list.append(row);
      });

      root.append(list);
    }

    function renderAll() {
      renderHeader();
      renderPills();
      renderTree();
      renderFlat();
    }

    document.addEventListener('DOMContentLoaded', () => {
      // Click to edit username
      $('usernameDisplay').addEventListener('click', () => {
        $('usernameDisplay').classList.add('hidden');
        $('setupForm').classList.remove('hidden');
        $('usernameInput').value = state.config.username;
        $('usernameInput').focus();
      });

      $('setupForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const val = $('usernameInput').value.trim();
        if (!val) return;
        const ok = await saveConfig(val);
        if (ok) {
          await loadRepos(); // Re-fetch the new user's repos
          renderAll();
          setStatus(`Username set to ${val}. Click "Fetch Repos" to load them.`);
        }
      });

      $('catForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        if (state.currentTab === 'tree') return;
        const val = $('catInput').value.trim();
        if (!val) return;
        if (state.categories.includes(val)) {
          setStatus(`Category "${val}" already exists.`);
          return;
        }
        state.categories.push(val);
        sortCategories();
        state.activeBrush = val;
        $('catInput').value = '';
        renderAll();
        await savePills();
        await saveCat();
        setStatus(`Added category "${val}".`);
      });

      $('fetchBtn').addEventListener('click', fetchRepos);

      $('searchInput').addEventListener('input', (e) => {
        state.searchQuery = e.target.value;
        renderTree();
        renderFlat();
      });
      
      $('untaggedCheck').addEventListener('change', (e) => {
        state.showUntaggedOnly = e.target.checked;
        renderTree();
        renderFlat();
      });

      document.querySelectorAll('.tab').forEach((tab) => {
        tab.addEventListener('click', () => {
          document.querySelectorAll('.tab').forEach((t) => t.classList.remove('active'));
          tab.classList.add('active');
          
          const isTree = tab.dataset.tab === 'tree';
          state.currentTab = isTree ? 'tree' : 'flat';
          
          $('treeView').classList.toggle('hidden', !isTree);
          $('flatView').classList.toggle('hidden', isTree);
          
          if (isTree) {
            $('catForm').classList.add('hidden');
          } else {
            $('catForm').classList.remove('hidden');
          }
          
          renderPills();
        });
      });

      (async () => {
        await loadConfig();
        renderHeader(); 
        
        if (state.config.username) {
          await loadPills();
          await loadRepos();
          await loadAssignments();
          renderAll();
          setStatus(state.repos.length ? `Loaded ${state.repos.length} repos.` : 'Click "Fetch Repos" to load repos from GitHub.');
        }
      })();
    });
  </script>
</body>
</html>