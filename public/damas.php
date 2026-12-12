<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GameHub — Damas</title>
  <style>
    :root {
      --bg: #0d1117;
      --surface: #161b22;
      --surface-2: #1f2630;
      --border: #30363d;
      --text: #f0f6fc;
      --muted: #8b949e;
      --accent: #38bdf8;
      --accent-2: #22c55e;
      --danger: #ef4444;
      --board-light: #e7d5b5;
      --board-dark: #5b3c27;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      background:
        radial-gradient(circle at top right, rgba(56, 189, 248, 0.12), transparent 45%),
        radial-gradient(circle at bottom left, rgba(34, 197, 94, 0.08), transparent 45%),
        var(--bg);
      color: var(--text);
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 16px;
      overflow-x: hidden;
    }

    @keyframes fadeSlideUp {
      from {
        opacity: 0;
        transform: translateY(14px) scale(0.985);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    @keyframes pulseRing {
      0% { transform: scale(0.85); opacity: 0.85; }
      70% { transform: scale(1.45); opacity: 0; }
      100% { transform: scale(1.45); opacity: 0; }
    }

    @keyframes floatSlow {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-5px); }
    }

    @keyframes popIn {
      0% { opacity: 0; transform: scale(0.75) translateY(12px); }
      70% { transform: scale(1.03) translateY(-2px); }
      100% { opacity: 1; transform: scale(1) translateY(0); }
    }

    .anim-enter {
      animation: fadeSlideUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .app-shell {
      width: 100%;
      max-width: 780px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    /* Topbar com Login e V/D */
    .topbar {
      background: rgba(22, 27, 34, 0.9);
      backdrop-filter: blur(10px);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 12px 16px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      animation: fadeSlideUp 0.28s ease both;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .brand-badge {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: linear-gradient(135deg, #38bdf8, #2563eb);
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 1.1rem;
      color: #fff;
      box-shadow: 0 6px 18px rgba(56, 189, 248, 0.28);
      animation: floatSlow 3.6s ease-in-out infinite;
    }

    .brand-title {
      font-weight: 700;
      font-size: 1.05rem;
      line-height: 1.15;
    }

    .brand-sub {
      font-size: 0.78rem;
      color: var(--muted);
    }

    .player-hud {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .vd-pill {
      display: flex;
      align-items: center;
      gap: 8px;
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: 999px;
      padding: 6px 12px;
      font-size: 0.85rem;
      font-weight: 600;
    }

    .v-tag { color: #4ade80; }
    .d-tag { color: #f87171; }

    button, select, input {
      font-family: inherit;
      color: var(--text);
      border-radius: 10px;
      border: 1px solid var(--border);
      background: var(--surface-2);
      padding: 9px 13px;
      font-size: 0.9rem;
      transition: transform 0.14s ease, background 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    button {
      cursor: pointer;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    button:hover:not(:disabled) {
      background: #283240;
      border-color: #485363;
      transform: translateY(-1px);
    }

    button:active:not(:disabled) {
      transform: translateY(0) scale(0.98);
    }

    button.primary {
      background: linear-gradient(135deg, #0284c7, #2563eb);
      border-color: transparent;
      color: #fff;
      box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
    }

    button.primary:hover:not(:disabled) {
      background: linear-gradient(135deg, #0ea5e9, #3b82f6);
      box-shadow: 0 8px 20px rgba(56, 189, 248, 0.35);
    }

    button.success {
      background: linear-gradient(135deg, #16a34a, #15803d);
      border-color: transparent;
      color: #fff;
    }

    button.ghost {
      background: transparent;
    }

    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.28);
    }

    .hidden { display: none !important; }

    /* Menu Principal */
    .hero {
      text-align: center;
      margin-bottom: 18px;
    }

    .hero h1 {
      margin: 0 0 6px;
      font-size: clamp(1.4rem, 3.5vw, 1.9rem);
      letter-spacing: -0.02em;
    }

    .hero p {
      margin: 0;
      color: var(--muted);
      font-size: 0.94rem;
    }

    .menu-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
    }

    @media (max-width: 600px) {
      .menu-grid { grid-template-columns: 1fr; }
    }

    .mode-card {
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
      transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .mode-card:hover {
      transform: translateY(-3px);
      border-color: rgba(56, 189, 248, 0.55);
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.3);
    }

    .mode-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 8px;
    }

    .mode-title {
      font-weight: 700;
      font-size: 1.05rem;
      margin: 0 0 4px;
    }

    .mode-desc {
      margin: 0;
      font-size: 0.85rem;
      color: var(--muted);
      line-height: 1.4;
    }

    .pill-badge {
      font-size: 0.72rem;
      font-weight: 700;
      padding: 3px 8px;
      border-radius: 999px;
      background: rgba(56, 189, 248, 0.14);
      color: #7dd3fc;
      border: 1px solid rgba(56, 189, 248, 0.3);
      white-space: nowrap;
    }

    .diff-group {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 6px;
    }

    .diff-btn {
      padding: 7px 8px;
      font-size: 0.82rem;
      background: var(--surface);
    }

    .diff-btn.active {
      background: rgba(56, 189, 248, 0.18);
      border-color: var(--accent);
      color: #bae6fd;
    }

    .room-box {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .room-row {
      display: flex;
      gap: 8px;
    }

    .room-row input {
      flex: 1;
      min-width: 0;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      font-weight: 700;
    }

    .room-code-banner {
      background: rgba(34, 197, 94, 0.12);
      border: 1px dashed rgba(74, 222, 128, 0.55);
      border-radius: 10px;
      padding: 10px 12px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      font-size: 0.88rem;
      animation: popIn 0.28s ease both;
    }

    .room-code-value {
      font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 1.05rem;
      font-weight: 800;
      color: #86efac;
      letter-spacing: 0.14em;
    }

    /* Tela de Busca Online */
    .radar-wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 24px 12px;
      gap: 14px;
    }

    .radar-circle {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: rgba(56, 189, 248, 0.16);
      border: 2px solid var(--accent);
      display: grid;
      place-items: center;
      font-size: 1.7rem;
      position: relative;
    }

    .radar-circle::after {
      content: "";
      position: absolute;
      inset: 0;
      border-radius: 50%;
      border: 2px solid var(--accent);
      animation: pulseRing 1.8s infinite;
    }

    /* Área do Tabuleiro */
    .game-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 12px;
    }

    .game-meta {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .status-bar {
      background: var(--surface-2);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 10px 14px;
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      font-size: 0.94rem;
      font-weight: 600;
    }

    .board-stage {
      display: flex;
      justify-content: center;
    }

    #board {
      width: min(90vw, 468px);
      height: min(90vw, 468px);
      display: grid;
      grid-template-columns: repeat(8, 1fr);
      grid-template-rows: repeat(8, 1fr);
      border: 3px solid #30363d;
      border-radius: 10px;
      overflow: hidden;
      user-select: none;
      touch-action: manipulation;
      box-shadow: 0 14px 30px rgba(0, 0, 0, 0.45);
    }

    .cell {
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .light { background: var(--board-light); }
    .dark { background: var(--board-dark); }

    .selected {
      outline: 3px solid var(--accent);
      outline-offset: -3px;
    }

    .valid-move::after {
      content: "";
      width: 32%;
      height: 32%;
      border-radius: 50%;
      background: rgba(56, 189, 248, 0.85);
      box-shadow: 0 0 10px rgba(56, 189, 248, 0.75);
    }

    .piece {
      width: 76%;
      height: 76%;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: clamp(0.85rem, 2.6vw, 1.2rem);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.45);
      transition: transform 0.14s ease;
    }

    .piece.white {
      background: #f8fafc;
      color: #0f172a;
      border: 2px solid #cbd5e1;
    }

    .piece.black {
      background: #1e293b;
      color: #f8fafc;
      border: 2px solid #020617;
    }

    .piece.king::after {
      content: "♛";
    }

    /* Modal / Overlay (Login e Fim de Partida) */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(5, 8, 13, 0.76);
      backdrop-filter: blur(6px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 50;
    }

    .modal-card {
      width: 100%;
      max-width: 420px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 22px;
      box-shadow: 0 20px 48px rgba(0, 0, 0, 0.55);
      animation: popIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .modal-title {
      margin: 0 0 6px;
      font-size: 1.35rem;
    }

    .modal-desc {
      margin: 0 0 16px;
      color: var(--muted);
      font-size: 0.9rem;
      line-height: 1.45;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
      margin-bottom: 12px;
    }

    .field label {
      font-size: 0.82rem;
      color: var(--muted);
      font-weight: 600;
    }

    .modal-actions {
      display: flex;
      gap: 8px;
      justify-content: flex-end;
      margin-top: 16px;
      flex-wrap: wrap;
    }

    .end-banner {
      text-align: center;
      padding: 8px 0;
    }

    .end-icon {
      font-size: 2.8rem;
      margin-bottom: 6px;
      display: inline-block;
      animation: popIn 0.4s ease both;
    }

    .win-text { color: #4ade80; }
    .loss-text { color: #f87171; }
    .draw-text { color: #7dd3fc; }
  </style>
</head>
<body>
  <div class="app-shell">
    <!-- Barra superior com Jogador e Placar V/D -->
    <header class="topbar">
      <div class="brand">
        <div class="brand-badge">♛</div>
        <div>
          <div class="brand-title">GameHub Damas</div>
          <div class="brand-sub" id="sessionLabel">Jogador: Convidado</div>
        </div>
      </div>

      <div class="player-hud">
        <div class="vd-pill" title="Vitórias / Derrotas">
          <span>V/D:</span>
          <span class="v-tag" id="winsCount">0V</span>
          <span>/</span>
          <span class="d-tag" id="lossesCount">0D</span>
        </div>
        <button id="openLoginBtn" type="button">Entrar / Perfil</button>
      </div>
    </header>

    <!-- MENU PRINCIPAL -->
    <section id="menuScreen" class="card anim-enter">
      <div class="hero">
        <h1>Escolha como quer jogar</h1>
        <p>Enfrente o bot em diferentes dificuldades, jogue no mesmo aparelho ou abra uma sala.</p>
      </div>

      <div class="menu-grid">
        <!-- Card 1: Contra Bot + Dificuldade -->
        <div class="mode-card">
          <div>
            <div class="mode-top">
              <h2 class="mode-title">🤖 Contra Bot</h2>
              <span class="pill-badge" id="selectedDiffBadge">Médio</span>
            </div>
            <p class="mode-desc">Escolha a dificuldade e jogue com as peças brancas.</p>
          </div>

          <div class="diff-group" role="group" aria-label="Dificuldade do bot">
            <button type="button" class="diff-btn" data-diff="easy">Fácil</button>
            <button type="button" class="diff-btn active" data-diff="medium">Médio</button>
            <button type="button" class="diff-btn" data-diff="hard">Difícil</button>
          </div>

          <button type="button" class="primary" id="startBotBtn">Iniciar contra Bot</button>
        </div>

        <!-- Card 2: 2 Jogadores Local -->
        <div class="mode-card">
          <div>
            <div class="mode-top">
              <h2 class="mode-title">👥 2 Jogadores (Local)</h2>
              <span class="pill-badge">Mesma Tela</span>
            </div>
            <p class="mode-desc">Alterna brancas e pretas no mesmo dispositivo para testar jogadas.</p>
          </div>

          <button type="button" class="primary" id="startLocalBtn">Iniciar Partida Local</button>
        </div>

        <!-- Card 3: Jogar Online -->
        <div class="mode-card">
          <div>
            <div class="mode-top">
              <h2 class="mode-title">🌐 Jogar Online</h2>
              <span class="pill-badge">Matchmaking</span>
            </div>
            <p class="mode-desc">Busca adversário disponível (prévia visual pronta para conectar à API).</p>
          </div>

          <button type="button" class="success" id="startOnlineBtn">Buscar Adversário</button>
        </div>

        <!-- Card 4: Sala Privada com Código -->
        <div class="mode-card">
          <div>
            <div class="mode-top">
              <h2 class="mode-title">🔒 Sala Privada</h2>
              <span class="pill-badge">Por Código</span>
            </div>
            <p class="mode-desc">Gere um código de 6 dígitos para convidar ou digite um código existente.</p>
          </div>

          <div class="room-box">
            <button type="button" id="createPrivateRoomBtn">Gerar Código de Sala</button>

            <div id="createdRoomBox" class="room-code-banner hidden">
              <div>
                <div style="font-size:0.75rem;color:#bbf7d0;">Código da sala:</div>
                <div class="room-code-value" id="generatedCodeText">------</div>
              </div>
              <div style="display:flex;gap:6px;">
                <button type="button" id="copyCodeBtn">Copiar</button>
                <button type="button" class="success" id="enterCreatedRoomBtn">Entrar</button>
              </div>
            </div>

            <div class="room-row">
              <input
                type="text"
                id="joinCodeInput"
                maxlength="6"
                placeholder="CÓDIGO (EX: A7K9P2)"
                aria-label="Código da sala privada"
              />
              <button type="button" id="joinPrivateRoomBtn">Entrar</button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- TELA DE BUSCA ONLINE -->
    <section id="matchmakingScreen" class="card anim-enter hidden">
      <div class="radar-wrap">
        <div class="radar-circle">📡</div>
        <h2 style="margin:0;">Procurando adversário online...</h2>
        <p class="mode-desc" id="matchmakingStatus">
          Preparando fila de partidas para o servidor. Você pode cancelar ou iniciar uma partida de demonstração.
        </p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
          <button type="button" class="primary" id="simMatchFoundBtn">Simular Partida Encontrada</button>
          <button type="button" class="ghost" id="cancelMatchBtn">Voltar ao Menu</button>
        </div>
      </div>
    </section>

    <!-- TELA DO TABULEIRO -->
    <section id="gameScreen" class="card anim-enter hidden">
      <div class="game-header">
        <div class="game-meta">
          <button type="button" id="backToMenuBtn">← Menu</button>
          <span class="pill-badge" id="currentModeBadge">Modo</span>
        </div>
        <button type="button" id="resetGameBtn">Reiniciar</button>
      </div>

      <div class="status-bar">
        <span id="statusText">Vez das Brancas</span>
        <span id="turnIndicator" style="font-size:0.82rem;color:var(--muted);">Brancas ♛</span>
      </div>

      <div class="board-stage">
        <div id="board" role="grid" aria-label="Tabuleiro de damas"></div>
      </div>
    </section>
  </div>

  <!-- MODAL DE LOGIN / PERFIL -->
  <div id="loginModal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="loginTitle">
    <div class="modal-card">
      <h2 class="modal-title" id="loginTitle">Entrar no GameHub</h2>
      <p class="modal-desc">
        Informe seu nickname e e-mail para identificar seu perfil e acompanhar suas vitórias e derrotas.
      </p>
      <form id="loginForm">
        <div class="field">
          <label for="loginNickname">Nickname</label>
          <input id="loginNickname" type="text" required placeholder="Ex.: edson_damas" />
        </div>
        <div class="field">
          <label for="loginEmail">E-mail</label>
          <input id="loginEmail" type="email" required placeholder="voce@exemplo.com" />
        </div>
        <div class="modal-actions">
          <button type="button" class="ghost" id="closeLoginBtn">Cancelar</button>
          <button type="submit" class="primary">Salvar Perfil</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL ANIMADO DE VITÓRIA / DERROTA -->
  <div id="endModal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="endTitle">
    <div class="modal-card">
      <div class="end-banner">
        <div class="end-icon" id="endIcon">🏆</div>
        <h2 class="modal-title" id="endTitle">Vitória!</h2>
        <p class="modal-desc" id="endReason">Fim de partida.</p>
        <div class="vd-pill" style="justify-content:center;margin:0 auto 14px;width:fit-content;">
          <span>Seu placar:</span>
          <span class="v-tag" id="modalWins">0V</span>
          <span>/</span>
          <span class="d-tag" id="modalLosses">0D</span>
        </div>
      </div>
      <div class="modal-actions" style="justify-content:center;">
        <button type="button" class="primary" id="playAgainBtn">Jogar Novamente</button>
        <button type="button" id="endMenuBtn">Voltar ao Menu</button>
      </div>
    </div>
  </div>

  <script>
    // --- Estado de Jogador, V/D e Menu ---
    const STORAGE_KEY = "gamehub_damas_profile_v1";

    function loadProfile() {
      try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (raw) return JSON.parse(raw);
      } catch (_) {}
      return { nickname: "Convidado", email: "", wins: 0, losses: 0 };
    }

    function saveProfile(p) {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(p));
      renderProfileHUD();
    }

    let profile = loadProfile();
    let botDifficulty = "medium"; // easy | medium | hard
    let gameMode = "bot"; // bot | pvp | online | private
    let activeRoomCode = null;

    const menuScreen = document.getElementById("menuScreen");
    const matchmakingScreen = document.getElementById("matchmakingScreen");
    const gameScreen = document.getElementById("gameScreen");

    const loginModal = document.getElementById("loginModal");
    const loginForm = document.getElementById("loginForm");
    const loginNickname = document.getElementById("loginNickname");
    const loginEmail = document.getElementById("loginEmail");

    const endModal = document.getElementById("endModal");
    const endIcon = document.getElementById("endIcon");
    const endTitle = document.getElementById("endTitle");
    const endReason = document.getElementById("endReason");

    function renderProfileHUD() {
      document.getElementById("sessionLabel").textContent =
        profile.email ? `Jogador: ${profile.nickname} (${profile.email})` : `Jogador: ${profile.nickname}`;
      document.getElementById("winsCount").textContent = `${profile.wins}V`;
      document.getElementById("lossesCount").textContent = `${profile.losses}D`;
      document.getElementById("modalWins").textContent = `${profile.wins}V`;
      document.getElementById("modalLosses").textContent = `${profile.losses}D`;
    }

    function showScreen(target) {
      [menuScreen, matchmakingScreen, gameScreen].forEach(el => {
        el.classList.add("hidden");
        el.classList.remove("anim-enter");
      });
      target.classList.remove("hidden");
      void target.offsetWidth;
      target.classList.add("anim-enter");
    }

    // Dificuldade do bot
    const diffLabels = { easy: "Fácil", medium: "Médio", hard: "Difícil" };
    document.querySelectorAll(".diff-btn").forEach(btn => {
      btn.addEventListener("click", () => {
        document.querySelectorAll(".diff-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        botDifficulty = btn.dataset.diff;
        document.getElementById("selectedDiffBadge").textContent = diffLabels[botDifficulty];
      });
    });

    // Login modal
    document.getElementById("openLoginBtn").addEventListener("click", () => {
      loginNickname.value = profile.nickname === "Convidado" ? "" : profile.nickname;
      loginEmail.value = profile.email || "";
      loginModal.classList.remove("hidden");
    });

    document.getElementById("closeLoginBtn").addEventListener("click", () => {
      loginModal.classList.add("hidden");
    });

    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const nick = loginNickname.value.trim();
      const mail = loginEmail.value.trim();
      if (!nick || !mail) return;
      profile = { ...profile, nickname: nick, email: mail };
      saveProfile(profile);
      loginModal.classList.add("hidden");
    });

    // Sala privada (código de 6 caracteres)
    function generateRoomCode() {
      const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
      let code = "";
      for (let i = 0; i < 6; i++) {
        code += chars[Math.floor(Math.random() * chars.length)];
      }
      return code;
    }

    const createdRoomBox = document.getElementById("createdRoomBox");
    const generatedCodeText = document.getElementById("generatedCodeText");
    const joinCodeInput = document.getElementById("joinCodeInput");

    document.getElementById("createPrivateRoomBtn").addEventListener("click", () => {
      activeRoomCode = generateRoomCode();
      generatedCodeText.textContent = activeRoomCode;
      createdRoomBox.classList.remove("hidden");
    });

    document.getElementById("copyCodeBtn").addEventListener("click", async () => {
      if (!activeRoomCode) return;
      try {
        await navigator.clipboard.writeText(activeRoomCode);
        document.getElementById("copyCodeBtn").textContent = "Copiado!";
        setTimeout(() => {
          document.getElementById("copyCodeBtn").textContent = "Copiar";
        }, 1400);
      } catch (_) {}
    });

    document.getElementById("enterCreatedRoomBtn").addEventListener("click", () => {
      if (!activeRoomCode) return;
      startMatch("private", activeRoomCode);
    });

    document.getElementById("joinPrivateRoomBtn").addEventListener("click", () => {
      const code = joinCodeInput.value.trim().toUpperCase();
      if (code.length < 4) {
        joinCodeInput.focus();
        return;
      }
      startMatch("private", code);
    });

    // Matchmaking online
    document.getElementById("startOnlineBtn").addEventListener("click", () => {
      showScreen(matchmakingScreen);
    });

    document.getElementById("cancelMatchBtn").addEventListener("click", () => {
      showScreen(menuScreen);
    });

    document.getElementById("simMatchFoundBtn").addEventListener("click", () => {
      startMatch("online", null);
    });

    // Iniciar modos diretos
    document.getElementById("startBotBtn").addEventListener("click", () => {
      startMatch("bot", null);
    });

    document.getElementById("startLocalBtn").addEventListener("click", () => {
      startMatch("pvp", null);
    });

    document.getElementById("backToMenuBtn").addEventListener("click", () => {
      endModal.classList.add("hidden");
      showScreen(menuScreen);
    });

    document.getElementById("resetGameBtn").addEventListener("click", () => {
      resetGame();
    });

    document.getElementById("playAgainBtn").addEventListener("click", () => {
      endModal.classList.add("hidden");
      resetGame();
    });

    document.getElementById("endMenuBtn").addEventListener("click", () => {
      endModal.classList.add("hidden");
      showScreen(menuScreen);
    });

    function startMatch(mode, roomCode) {
      gameMode = mode;
      activeRoomCode = roomCode;
      const badge = document.getElementById("currentModeBadge");

      if (mode === "bot") badge.textContent = `Bot • ${diffLabels[botDifficulty]}`;
      else if (mode === "pvp") badge.textContent = "2 Jogadores (Local)";
      else if (mode === "online") badge.textContent = "Online (Prévia)";
      else badge.textContent = `Sala Privada: ${roomCode}`;

      showScreen(gameScreen);
      resetGame();
    }

    // --- Lógica do Tabuleiro 8x8 ---
    const boardEl = document.getElementById("board");
    const statusTextEl = document.getElementById("statusText");
    const turnIndicatorEl = document.getElementById("turnIndicator");

    let board = [];
    let turn = "white";
    let selected = null;
    let validMoves = [];
    let forcedPiece = null;
    let gameOver = false;
    let resultRecorded = false;

    function createInitialBoard() {
      const grid = Array.from({ length: 8 }, () => Array(8).fill(null));
      for (let r = 0; r < 8; r++) {
        for (let c = 0; c < 8; c++) {
          if ((r + c) % 2 === 1) {
            if (r < 3) grid[r][c] = { color: "black", king: false };
            else if (r > 4) grid[r][c] = { color: "white", king: false };
          }
        }
      }
      return grid;
    }

    function cloneBoard(grid) {
      return grid.map(row => row.map(cell => (cell ? { ...cell } : null)));
    }

    function inBounds(r, c) {
      return r >= 0 && r < 8 && c >= 0 && c < 8;
    }

    function getMovesForPiece(grid, r, c, onlyCaptures = false) {
      const piece = grid[r][c];
      if (!piece) return [];

      const dirs = [];
      if (piece.color === "white" || piece.king) dirs.push([-1, -1], [-1, 1]);
      if (piece.color === "black" || piece.king) dirs.push([1, -1], [1, 1]);

      const captures = [];
      const steps = [];

      for (const [dr, dc] of dirs) {
        if (!piece.king) {
          const mr = r + dr, mc = c + dc;
          const jr = r + dr * 2, jc = c + dc * 2;
          if (inBounds(mr, mc) && grid[mr][mc] && grid[mr][mc].color !== piece.color) {
            if (inBounds(jr, jc) && !grid[jr][jc]) {
              captures.push({ toR: jr, toC: jc, capture: { r: mr, c: mc } });
            }
          }
          const sr = r + dr, sc = c + dc;
          if (!onlyCaptures && inBounds(sr, sc) && !grid[sr][sc]) {
            steps.push({ toR: sr, toC: sc, capture: null });
          }
        } else {
          let step = 1;
          let foundEnemy = null;
          while (true) {
            const nr = r + dr * step;
            const nc = c + dc * step;
            if (!inBounds(nr, nc)) break;
            const cell = grid[nr][nc];
            if (!foundEnemy) {
              if (!cell) {
                if (!onlyCaptures) steps.push({ toR: nr, toC: nc, capture: null });
              } else if (cell.color !== piece.color) {
                foundEnemy = { r: nr, c: nc };
              } else {
                break;
              }
            } else {
              if (!cell) {
                captures.push({ toR: nr, toC: nc, capture: foundEnemy });
              } else {
                break;
              }
            }
            step++;
          }
        }
      }

      return captures.length > 0 ? captures : (onlyCaptures ? [] : steps);
    }

    function getAllLegalMoves(grid, color, lockedPiece = null) {
      const all = [];
      let anyCapture = false;

      for (let r = 0; r < 8; r++) {
        for (let c = 0; c < 8; c++) {
          if (lockedPiece && (lockedPiece.r !== r || lockedPiece.c !== c)) continue;
          const p = grid[r][c];
          if (!p || p.color !== color) continue;
          const moves = getMovesForPiece(grid, r, c, Boolean(lockedPiece));
          for (const m of moves) {
            if (m.capture) anyCapture = true;
            all.push({ fromR: r, fromC: c, ...m });
          }
        }
      }

      if (lockedPiece) return all;
      return anyCapture ? all.filter(m => m.capture !== null) : all;
    }

    function simulateMove(grid, move) {
      const next = cloneBoard(grid);
      const piece = next[move.fromR][move.fromC];
      next[move.fromR][move.fromC] = null;
      next[move.toR][move.toC] = { ...piece };
      if (move.capture) {
        next[move.capture.r][move.capture.c] = null;
      }
      if (!piece.king && ((piece.color === "white" && move.toR === 0) || (piece.color === "black" && move.toR === 7))) {
        next[move.toR][move.toC].king = true;
      }
      return next;
    }

    function evaluateBoardForBlack(grid) {
      let score = 0;
      for (let r = 0; r < 8; r++) {
        for (let c = 0; c < 8; c++) {
          const p = grid[r][c];
          if (!p) continue;
          const base = p.king ? 5.2 : 3.0;
          const adv = p.color === "black" ? r * 0.08 : (7 - r) * 0.08;
          score += p.color === "black" ? (base + adv) : -(base + adv);
        }
      }
      return score;
    }

    function chooseBotMove(moves) {
      if (botDifficulty === "easy") {
        return moves[Math.floor(Math.random() * moves.length)];
      }

      if (botDifficulty === "medium") {
        const caps = moves.filter(m => m.capture);
        const pool = caps.length > 0 ? caps : moves;
        return pool[Math.floor(Math.random() * pool.length)];
      }

      // Difícil: avalia jogada e resposta imediata das brancas
      let bestScore = -Infinity;
      let bestMoves = [];

      for (const m of moves) {
        const afterBlack = simulateMove(board, m);
        const whiteReplies = getAllLegalMoves(afterBlack, "white", null);
        let score = evaluateBoardForBlack(afterBlack);
        if (m.capture) score += 2.2;

        if (whiteReplies.length > 0) {
          let worstAfterWhite = Infinity;
          for (const wm of whiteReplies) {
            const afterWhite = simulateMove(afterBlack, wm);
            const s = evaluateBoardForBlack(afterWhite);
            if (s < worstAfterWhite) worstAfterWhite = s;
          }
          score = worstAfterWhite;
        }

        if (score > bestScore + 0.001) {
          bestScore = score;
          bestMoves = [m];
        } else if (Math.abs(score - bestScore) <= 0.001) {
          bestMoves.push(m);
        }
      }

      return bestMoves[Math.floor(Math.random() * bestMoves.length)];
    }

    function checkGameOutcome() {
      let whiteCount = 0, blackCount = 0;
      for (let r = 0; r < 8; r++) {
        for (let c = 0; c < 8; c++) {
          const p = board[r][c];
          if (p?.color === "white") whiteCount++;
          if (p?.color === "black") blackCount++;
        }
      }
      if (whiteCount === 0) return { winner: "black", reason: "As peças brancas foram todas capturadas." };
      if (blackCount === 0) return { winner: "white", reason: "As peças pretas foram todas capturadas." };

      const legal = getAllLegalMoves(board, turn, forcedPiece);
      if (legal.length === 0) {
        return turn === "white"
          ? { winner: "black", reason: "As peças brancas ficaram sem movimentos válidos." }
          : { winner: "white", reason: "As peças pretas ficaram sem movimentos válidos." };
      }
      return null;
    }

    function handleMatchEnd(outcome) {
      gameOver = true;
      if (resultRecorded) return;
      resultRecorded = true;

      // Em modos contra o bot ou online, o jogador humano é 'white'
      const playerColor = "white";
      const isWin = outcome.winner === playerColor;

      if (gameMode === "bot" || gameMode === "online" || gameMode === "private") {
        if (isWin) profile.wins += 1;
        else profile.losses += 1;
        saveProfile(profile);
      }

      if (gameMode === "pvp") {
        endIcon.textContent = "♛";
        endTitle.className = "modal-title draw-text";
        endTitle.textContent = outcome.winner === "white" ? "Brancas Venceram!" : "Pretas Venceram!";
        endReason.textContent = outcome.reason;
      } else if (isWin) {
        endIcon.textContent = "🏆";
        endTitle.className = "modal-title win-text";
        endTitle.textContent = "Você Venceu!";
        endReason.textContent = outcome.reason;
      } else {
        endIcon.textContent = "💥";
        endTitle.className = "modal-title loss-text";
        endTitle.textContent = "Você Perdeu";
        endReason.textContent = outcome.reason;
      }

      statusTextEl.textContent = endTitle.textContent;
      endModal.classList.remove("hidden");
    }

    function applyMove(move) {
      const piece = board[move.fromR][move.fromC];
      board[move.fromR][move.fromC] = null;
      board[move.toR][move.toC] = { ...piece };

      if (move.capture) {
        board[move.capture.r][move.capture.c] = null;
      }

      const promoted =
        (!piece.king && ((piece.color === "white" && move.toR === 0) || (piece.color === "black" && move.toR === 7)));
      if (promoted) {
        board[move.toR][move.toC].king = true;
      }

      if (move.capture && !promoted) {
        const nextCaps = getMovesForPiece(board, move.toR, move.toC, true);
        if (nextCaps.length > 0) {
          forcedPiece = { r: move.toR, c: move.toC };
          selected = { r: move.toR, c: move.toC };
          validMoves = nextCaps;
          render();
          maybeBotMove();
          return;
        }
      }

      forcedPiece = null;
      selected = null;
      validMoves = [];
      turn = turn === "white" ? "black" : "white";

      const outcome = checkGameOutcome();
      if (outcome) {
        render();
        handleMatchEnd(outcome);
        return;
      }

      statusTextEl.textContent = turn === "white" ? "Vez das Brancas" : "Vez das Pretas";
      turnIndicatorEl.textContent = turn === "white" ? "Brancas ♛" : "Pretas ♚";
      render();
      maybeBotMove();
    }

    function maybeBotMove() {
      if (gameOver) return;
      if (gameMode !== "bot" || turn !== "black") return;

      setTimeout(() => {
        if (gameOver || gameMode !== "bot" || turn !== "black") return;
        const moves = getAllLegalMoves(board, "black", forcedPiece);
        if (moves.length === 0) return;
        const chosen = chooseBotMove(moves);
        applyMove(chosen);
      }, 340);
    }

    function onCellClick(r, c) {
      if (gameOver) return;
      if (gameMode === "bot" && turn === "black") return;

      const clickedMove = validMoves.find(m => m.toR === r && m.toC === c);
      if (clickedMove && selected) {
        applyMove({
          fromR: selected.r,
          fromC: selected.c,
          toR: clickedMove.toR,
          toC: clickedMove.toC,
          capture: clickedMove.capture
        });
        return;
      }

      if (forcedPiece) return;

      const piece = board[r][c];
      if (piece && piece.color === turn) {
        const legalAll = getAllLegalMoves(board, turn, null);
        const pieceLegal = legalAll.filter(m => m.fromR === r && m.fromC === c);
        selected = { r, c };
        validMoves = pieceLegal.map(m => ({ toR: m.toR, toC: m.toC, capture: m.capture }));
        render();
      } else {
        selected = null;
        validMoves = [];
        render();
      }
    }

    function render() {
      boardEl.innerHTML = "";
      for (let r = 0; r < 8; r++) {
        for (let c = 0; c < 8; c++) {
          const cell = document.createElement("div");
          const isDark = (r + c) % 2 === 1;
          cell.className = `cell ${isDark ? "dark" : "light"}`;

          if (selected && selected.r === r && selected.c === c) {
            cell.classList.add("selected");
          }
          if (validMoves.some(m => m.toR === r && m.toC === c)) {
            cell.classList.add("valid-move");
          }

          const piece = board[r][c];
          if (piece) {
            const pEl = document.createElement("div");
            pEl.className = `piece ${piece.color}${piece.king ? " king" : ""}`;
            cell.appendChild(pEl);
          }

          cell.addEventListener("click", () => onCellClick(r, c));
          boardEl.appendChild(cell);
        }
      }
    }

    function resetGame() {
      board = createInitialBoard();
      turn = "white";
      selected = null;
      validMoves = [];
      forcedPiece = null;
      gameOver = false;
      resultRecorded = false;
      statusTextEl.textContent = "Vez das Brancas";
      turnIndicatorEl.textContent = "Brancas ♛";
      render();
    }

    renderProfileHUD();
    resetGame();
  </script>
</body>
</html>
