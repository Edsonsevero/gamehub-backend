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
      .btn-danger {
      background: linear-gradient(135deg, #ef4444, #dc2626);
      color: #ffffff;
    }
    .player-chip {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(15, 23, 42, 0.72);
      border: 1px solid var(--border);
      padding: 4px 10px;
      border-radius: 999px;
    }
    .avatar-circle {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      object-fit: cover;
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      color: #07101d;
      font-weight: 800;
      font-size: 0.85rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .cell.last-move {
      box-shadow: inset 0 0 0 2px rgba(245, 158, 11, 0.9);
      background: rgba(245, 158, 11, 0.22) !important;
    }
    .match-players-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
      font-size: 0.85rem;
      color: var(--muted);
      background: rgba(15, 23, 42, 0.65);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 7px 11px;
    }
    .toast-msg {
      position: fixed;
      bottom: 18px;
      right: 18px;
      z-index: 60;
      background: #0f172a;
      color: #f8fafc;
      border: 1px solid rgba(56, 189, 248, 0.45);
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 0.88rem;
      box-shadow: 0 12px 28px rgba(0,0,0,0.45);
    }
      .timer-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 999px;
      background: rgba(15, 23, 42, 0.85);
      border: 1px solid var(--border);
      font-size: 0.84rem;
      font-weight: 700;
      color: var(--accent);
      font-variant-numeric: tabular-nums;
    }
    .photo-lock-note {
      font-size: 0.78rem;
      color: #fbbf24;
      margin-top: 4px;
    }
      .recent-card {
      margin-top: 16px;
      background: rgba(15, 23, 42, 0.78);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 14px;
    }
    .recent-list {
      display: flex;
      flex-direction: column;
      gap: 8px;
      max-height: 220px;
      overflow-y: auto;
    }
    .recent-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      padding: 8px 11px;
      border-radius: 10px;
      background: rgba(30, 41, 59, 0.72);
      border: 1px solid rgba(148, 163, 184, 0.16);
      font-size: 0.85rem;
    }
    .recent-win { color: #4ade80; font-weight: 700; }
    .recent-loss { color: #f87171; font-weight: 700; }
    .recent-info { color: #38bdf8; font-weight: 700; }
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
          <div class="player-chip"><span id="hudAvatar" class="avatar-circle">C</span><div class="brand-sub" id="sessionLabel">Jogador: Convidado</div></div>
        </div>
      </div>

      <div class="player-hud">
        <div class="vd-pill" title="Vitórias / Derrotas">
          <span>V/D:</span>
          <span class="v-tag" id="winsCount">0V</span>
          <span>/</span>
          <span class="d-tag" id="lossesCount">0D</span>
        </div>
        <button type="button" class="ghost" id="toggleNickOnlyBtn">Só Nick + Foto</button>
        <button type="button" class="ghost" id="toggleSoundBtn">🔊 Som</button>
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
            <p class="mode-desc">Pareia você com outro jogador disponível na fila online.</p>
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
          <div class="recent-card" id="recentMatchesCard">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;">
          <h3 style="margin:0;font-size:0.96rem;font-weight:700;">Últimas Partidas</h3>
          <button type="button" class="ghost" id="clearRecentBtn" style="padding:4px 9px;font-size:0.78rem;">Limpar</button>
        </div>
        <div class="recent-list" id="recentMatchesList">
          <div style="color:var(--muted);font-size:0.84rem;">Nenhuma partida registrada ainda.</div>
        </div>
      </div>
    </section>

    <!-- TELA DE BUSCA ONLINE -->
    <section id="matchmakingScreen" class="card anim-enter hidden">
      <div class="radar-wrap">
        <div class="radar-circle">📡</div>
        <h2 style="margin:0;" id="matchmakingTitle">Procurando adversário online...</h2>
        <p class="mode-desc" id="matchmakingStatus">
          Conectando à fila de partidas...
        </p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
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
          <button type="button" class="btn-danger" id="leaveMatchBtn">Sair da Partida</button>
      </div>

      <div class="status-bar">
        <span id="statusText">Vez das Brancas</span>
        <span class="timer-pill" id="matchTimer">⏱ 00:00</span>
          <span id="turnIndicator" style="font-size:0.82rem;color:var(--muted);">Brancas ♛</span>
      </div>

      <div class="board-stage">
        <div class="match-players-bar hidden" id="matchPlayersBar">
          <span>Brancas: <strong id="whitePlayerLabel">Aguardando...</strong></span>
          <span>Pretas: <strong id="blackPlayerLabel">Aguardando...</strong></span>
        </div>
        <div id="board" role="grid" aria-label="Tabuleiro de damas"></div>
      </div>
    </section>
  </div>

  <!-- MODAL DE LOGIN / PERFIL -->
  <div id="loginModal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="loginTitle">
    <div class="modal-card">
      <h2 class="modal-title" id="loginTitle">Conta do Jogador</h2>
      <p class="modal-desc" id="loginDesc">
        Entre com seu e-mail e senha ou mude para Criar Conta para cadastrar um novo jogador.
      </p>
      <div style="display:flex;gap:8px;margin-bottom:14px;">
        <button type="button" class="primary" id="tabLoginModeBtn" style="flex:1;padding:8px 12px;">Entrar</button>
        <button type="button" class="ghost" id="tabRegisterModeBtn" style="flex:1;padding:8px 12px;">Criar Conta</button>
      </div>
      <form id="loginForm">
        <div class="field" id="nicknameFieldGroup" style="display:none;">
          <label for="loginNickname">Nickname</label>
          <input id="loginNickname" type="text" placeholder="Ex.: edson_damas" />
        </div>
        <div class="field">
          <label for="loginEmail">E-mail</label>
          <input id="loginEmail" type="email" required placeholder="voce@exemplo.com" />
        </div>
        <div class="field">
          <label for="loginPassword">Senha</label>
          <input id="loginPassword" type="password" required minlength="6" placeholder="Mínimo de 6 caracteres" />
        </div>
        <div class="field">
          <label for="loginAvatarUrl">Foto do Perfil (URL da imagem)</label>
          <input id="loginAvatarUrl" type="url" placeholder="https://exemplo.com/minha-foto.jpg" />
        </div>
        <div class="field">
          <label for="loginAvatarFile">Ou enviar foto do dispositivo</label>
          <input id="loginAvatarFile" type="file" accept="image/*" />
          <div class="photo-lock-note hidden" id="photoEditLockNote">A edição da foto só é permitida na tela de Menu.</div>
        </div>
        <div class="field">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;text-transform:none;letter-spacing:0;color:var(--text);">
            <input id="onlyNickPhotoCheck" type="checkbox" style="width:auto;" />
            Exibir apenas Nickname + Foto no topo
          </label>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn-danger" id="logoutAccountBtn" style="margin-right:auto;">Sair da Conta</button>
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
    const API_PLAYERS_URL = "../api/players.php";

    function loadProfile() {
      try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (raw) return JSON.parse(raw);
      } catch (_) {}
      return { id: null, nickname: "Convidado", email: "", wins: 0, losses: 0 };
    }

    function saveProfile(p) {
      localStorage.setItem(STORAGE_KEY, JSON.stringify({
        id: p.id ?? null,
        nickname: p.nickname ?? "Convidado",
        email: p.email ?? "",
        wins: Number(p.wins ?? 0),
        losses: Number(p.losses ?? 0)
      }));
      renderProfileHUD();
    }

    let profile = loadProfile();

    async function refreshProfileFromDb() {
      if (!profile.id) return;
      try {
        const res = await fetch(`${API_PLAYERS_URL}?id=${encodeURIComponent(profile.id)}`);
        const json = await res.json();
        if (res.ok && json.ok && json.data) {
          profile = {
            ...profile,
            id: Number(json.data.id),
            nickname: json.data.nickname,
            email: json.data.email,
            wins: Number(json.data.wins ?? 0),
            losses: Number(json.data.losses ?? 0)
          };
          saveProfile(profile);
        }
      } catch (_) {}
    }

    async function persistResultToDb(result) {
      if (!profile.id) return;
      try {
        const res = await fetch(`${API_PLAYERS_URL}?id=${encodeURIComponent(profile.id)}`, {
          method: "PATCH",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ action: "record_result", result })
        });
        const json = await res.json();
        if (res.ok && json.ok && json.data) {
          profile = {
            ...profile,
            wins: Number(json.data.wins ?? profile.wins),
            losses: Number(json.data.losses ?? profile.losses)
          };
          saveProfile(profile);
        }
      } catch (_) {}
    }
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

    let authMode = "login";
    const tabLoginModeBtn = document.getElementById("tabLoginModeBtn");
    const tabRegisterModeBtn = document.getElementById("tabRegisterModeBtn");
    const nicknameFieldGroup = document.getElementById("nicknameFieldGroup");
    const loginPasswordInput = document.getElementById("loginPassword");
    const loginSubmitBtn = loginForm.querySelector("button[type=\"submit\"]");
    const loginDescEl = document.getElementById("loginDesc");

    function setAuthMode(mode) {
      authMode = mode === "register" ? "register" : "login";
      const isRegister = authMode === "register";
      if (nicknameFieldGroup) nicknameFieldGroup.style.display = isRegister ? "" : "none";
      if (loginNickname) loginNickname.required = isRegister;
      if (tabLoginModeBtn) {
        tabLoginModeBtn.className = isRegister ? "ghost" : "primary";
      }
      if (tabRegisterModeBtn) {
        tabRegisterModeBtn.className = isRegister ? "primary" : "ghost";
      }
      if (loginSubmitBtn) {
        loginSubmitBtn.textContent = isRegister ? "Criar Conta" : "Entrar";
      }
      if (loginDescEl) {
        loginDescEl.textContent = isRegister
          ? "Crie uma nova conta com nickname, e-mail e senha."
          : "Entre com o e-mail e a senha da sua conta existente.";
      }
    }

    if (tabLoginModeBtn) {
      tabLoginModeBtn.addEventListener("click", () => setAuthMode("login"));
    }
    if (tabRegisterModeBtn) {
      tabRegisterModeBtn.addEventListener("click", () => setAuthMode("register"));
    }
    setAuthMode("login");

    function readAvatarFileAsDataUrl(file) {
      return new Promise((resolve) => {
        if (!file) return resolve("");
        const reader = new FileReader();
        reader.onload = () => resolve(typeof reader.result === "string" ? reader.result : "");
        reader.onerror = () => resolve("");
        reader.readAsDataURL(file);
      });
    }

    loginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const nick = loginNickname ? loginNickname.value.trim() : "";
      const mail = loginEmail ? loginEmail.value.trim() : "";
      const pass = loginPasswordInput ? loginPasswordInput.value : "";

      if (!mail || !pass) return;
      if (authMode === "register" && !nick) {
        alert("Informe um nickname para criar a conta.");
        return;
      }

      if (loginSubmitBtn) loginSubmitBtn.disabled = true;

      try {
        const payload = authMode === "register"
          ? { action: "register", nickname: nick, email: mail, password: pass }
          : { action: "login", email: mail, password: pass };

        const res = await fetch(API_PLAYERS_URL, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (!res.ok || !json.ok || !json.data) {
          alert(json.error || "Não foi possível autenticar sua conta.");
          return;
        }

        const fileInput = document.getElementById("loginAvatarFile");
        const urlInput = document.getElementById("loginAvatarUrl");
        const onlyNickCheckbox = document.getElementById("onlyNickPhotoCheck");
        let avatarVal = profile.avatar || "";
        if (fileInput && fileInput.files && fileInput.files[0]) {
          avatarVal = await readAvatarFileAsDataUrl(fileInput.files[0]);
        } else if (urlInput && urlInput.value.trim()) {
          avatarVal = urlInput.value.trim();
        }

        profile = {
          ...profile,
          id: Number(json.data.id),
          nickname: json.data.nickname,
          email: json.data.email,
          wins: Number(json.data.wins ?? 0),
          losses: Number(json.data.losses ?? 0),
          avatar: avatarVal,
          onlyNickPhoto: onlyNickCheckbox ? Boolean(onlyNickCheckbox.checked) : Boolean(profile.onlyNickPhoto)
        };
        saveProfile(profile);
        if (typeof renderProfileHUD === "function") {
          renderProfileHUD();
        }
        if (loginPasswordInput) loginPasswordInput.value = "";
        loginModal.classList.add("hidden");
      } catch (_) {
        alert("Erro de rede ao conectar com api/players.php.");
      } finally {
        if (loginSubmitBtn) loginSubmitBtn.disabled = false;
      }
    });

    const API_MATCHES_URL = "../api/matches.php";
    const SOUND_KEY = "gamehub_damas_sound_v1";

    let soundEnabled = localStorage.getItem(SOUND_KEY) !== "0";
    let audioCtx = null;

    function getAudioCtx() {
      if (!soundEnabled) return null;
      const Ctx = window.AudioContext || window.webkitAudioContext;
      if (!Ctx) return null;
      if (!audioCtx) audioCtx = new Ctx();
      if (audioCtx.state === "suspended") {
        audioCtx.resume().catch(() => {});
      }
      return audioCtx;
    }

    function playTone(freq, duration = 0.08, type = "sine", gainVal = 0.08, delay = 0) {
      const ctx = getAudioCtx();
      if (!ctx) return;
      const now = ctx.currentTime + delay;
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = type;
      osc.frequency.setValueAtTime(freq, now);
      gain.gain.setValueAtTime(gainVal, now);
      gain.gain.exponentialRampToValueAtTime(0.001, now + duration);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start(now);
      osc.stop(now + duration);
    }

    function sfxMove() { playTone(340, 0.06, "triangle", 0.07); }
    function sfxCapture() {
      playTone(220, 0.07, "sawtooth", 0.08, 0);
      playTone(460, 0.08, "triangle", 0.08, 0.04);
    }
    function sfxKing() {
      playTone(523.25, 0.09, "triangle", 0.09, 0);
      playTone(659.25, 0.09, "triangle", 0.09, 0.07);
      playTone(783.99, 0.14, "triangle", 0.1, 0.14);
    }
    function sfxWin() {
      playTone(523.25, 0.11, "triangle", 0.1, 0);
      playTone(659.25, 0.11, "triangle", 0.1, 0.1);
      playTone(783.99, 0.11, "triangle", 0.1, 0.2);
      playTone(1046.5, 0.22, "triangle", 0.11, 0.3);
    }
    function sfxLoss() {
      playTone(320, 0.14, "sawtooth", 0.07, 0);
      playTone(230, 0.22, "sawtooth", 0.07, 0.12);
    }

    let toastTimer = null;
    function showToast(msg) {
      const box = document.getElementById("toastBox");
      if (!box) return;
      box.textContent = msg;
      box.classList.remove("hidden");
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        box.classList.add("hidden");
      }, 2400);
    }

    let activeMatchId = null;
    let playerColor = "white";
    let matchStatus = "local";
    let pollTimer = null;
    let pollInFlight = false;
    let lastBoardSig = "";
    let boardInitialized = false;
    let lastMoveCoords = null;
    let pendingAvatarDataUrl = "";

    const hudAvatar = document.getElementById("hudAvatar");
    const toggleNickOnlyBtn = document.getElementById("toggleNickOnlyBtn");
    const toggleSoundBtn = document.getElementById("toggleSoundBtn");
    const matchPlayersBar = document.getElementById("matchPlayersBar");
    const whitePlayerLabel = document.getElementById("whitePlayerLabel");
    const blackPlayerLabel = document.getElementById("blackPlayerLabel");

    function renderAvatar() {
      if (!hudAvatar) return;
      const nick = (profile.nickname || "Convidado").trim();
      const initial = (nick ? nick[0] : "C").toUpperCase();
      if (profile.avatar) {
        const safeSrc = String(profile.avatar).replace(/"/g, "&quot;");
        hudAvatar.innerHTML = `<img src="${safeSrc}" alt="${initial}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;" />`;
      } else {
        hudAvatar.textContent = initial;
      }
    }

    function applyHudDisplayMode() {
      const vdPill = document.querySelector(".topbar .vd-pill");
      const sessionEl = document.getElementById("sessionLabel");
      const onlyNick = Boolean(profile.onlyNickPhoto);
      const nick = profile.nickname || "Convidado";

      if (sessionEl) {
        if (onlyNick) {
          sessionEl.textContent = nick;
        } else {
          sessionEl.textContent = profile.email ? `Jogador: ${nick} (${profile.email})` : `Jogador: ${nick}`;
        }
      }
      if (vdPill) {
        vdPill.classList.toggle("hidden", onlyNick);
      }
      if (toggleNickOnlyBtn) {
        toggleNickOnlyBtn.textContent = onlyNick ? "Perfil Completo" : "Só Nick + Foto";
      }
      if (toggleSoundBtn) {
        toggleSoundBtn.textContent = soundEnabled ? "🔊 Som" : "🔇 Mudo";
      }
      renderAvatar();
    }

    const baseRenderProfileHUD = renderProfileHUD;
    renderProfileHUD = function () {
      baseRenderProfileHUD();
      applyHudDisplayMode();
    };

    if (toggleNickOnlyBtn) {
      toggleNickOnlyBtn.addEventListener("click", () => {
        profile.onlyNickPhoto = !profile.onlyNickPhoto;
        saveProfile(profile);
        showToast(profile.onlyNickPhoto ? "Mostrando apenas Nickname + Foto." : "Mostrando perfil completo.");
      });
    }

    if (toggleSoundBtn) {
      toggleSoundBtn.addEventListener("click", () => {
        soundEnabled = !soundEnabled;
        localStorage.setItem(SOUND_KEY, soundEnabled ? "1" : "0");
        applyHudDisplayMode();
        if (soundEnabled) sfxMove();
        showToast(soundEnabled ? "Som ativado." : "Som silenciado.");
      });
    }

    const avatarFileInput = document.getElementById("loginAvatarFile");
    const avatarUrlInput = document.getElementById("loginAvatarUrl");
    const onlyNickCheck = document.getElementById("onlyNickPhotoCheck");
    const logoutAccountBtn = document.getElementById("logoutAccountBtn");
    const openLoginBtnEl = document.getElementById("openLoginBtn");

    if (avatarFileInput) {
      avatarFileInput.addEventListener("change", () => {
        const file = avatarFileInput.files && avatarFileInput.files[0];
        if (!file) {
          pendingAvatarDataUrl = "";
          return;
        }
        const reader = new FileReader();
        reader.onload = () => {
          pendingAvatarDataUrl = typeof reader.result === "string" ? reader.result : "";
        };
        reader.readAsDataURL(file);
      });
    }

    if (openLoginBtnEl) {
      openLoginBtnEl.addEventListener("click", () => {
        pendingAvatarDataUrl = "";
        if (avatarFileInput) avatarFileInput.value = "";
        if (avatarUrlInput) {
          avatarUrlInput.value = (profile.avatar && !String(profile.avatar).startsWith("data:")) ? profile.avatar : "";
        }
        if (onlyNickCheck) {
          onlyNickCheck.checked = Boolean(profile.onlyNickPhoto);
        }
      });
    }

    if (logoutAccountBtn) {
      logoutAccountBtn.addEventListener("click", () => {
        profile = {
          id: null,
          nickname: "Convidado",
          email: "",
          avatar: "",
          onlyNickPhoto: Boolean(profile.onlyNickPhoto),
          wins: 0,
          losses: 0
        };
        saveProfile(profile);
        loginModal.classList.add("hidden");
        showToast("Você saiu da conta.");
      });
    }

    loginForm.addEventListener("submit", () => {
      const urlVal = avatarUrlInput ? avatarUrlInput.value.trim() : "";
      profile.avatar = pendingAvatarDataUrl || urlVal || profile.avatar || "";
      profile.onlyNickPhoto = onlyNickCheck ? Boolean(onlyNickCheck.checked) : Boolean(profile.onlyNickPhoto);
      saveProfile(profile);
    }, true);

    function stopPolling() {
      if (pollTimer) {
        clearInterval(pollTimer);
        pollTimer = null;
      }
      pollInFlight = false;
    }

    function isNetworkMode() {
      return gameMode === "online" || gameMode === "private";
    }

    function boardSignature(grid) {
      try {
        return JSON.stringify(grid);
      } catch (_) {
        return "";
      }
    }

    function updateMatchPlayersBar(matchData = null) {
      if (!matchPlayersBar) return;
      if (!isNetworkMode()) {
        matchPlayersBar.classList.add("hidden");
        return;
      }
      matchPlayersBar.classList.remove("hidden");
      if (matchData) {
        if (whitePlayerLabel) {
          whitePlayerLabel.textContent = matchData.white_nickname || (matchData.player_white_id ? `Jogador #${matchData.player_white_id}` : "Aguardando...");
        }
        if (blackPlayerLabel) {
          blackPlayerLabel.textContent = matchData.black_nickname || (matchData.player_black_id ? `Jogador #${matchData.player_black_id}` : "Aguardando...");
        }
      }
    }

    function updateModeAndTurnLabels() {
      const badge = document.getElementById("currentModeBadge");
      const roleSuffix = isNetworkMode() ? ` • Você: ${playerColor === "white" ? "Brancas" : "Pretas"}` : "";

      if (badge) {
        if (gameMode === "bot") badge.textContent = `Bot • ${diffLabels[botDifficulty]}`;
        else if (gameMode === "pvp") badge.textContent = "2 Jogadores (Local)";
        else if (gameMode === "online") badge.textContent = `Online${roleSuffix}`;
        else badge.textContent = `Sala Privada: ${activeRoomCode}${roleSuffix}`;
      }

      if (isNetworkMode() && matchStatus === "waiting") {
        statusTextEl.textContent = "Aguardando o segundo jogador entrar na sala...";
      } else {
        statusTextEl.textContent = turn === "white" ? "Vez das Brancas" : "Vez das Pretas";
      }
      turnIndicatorEl.textContent = turn === "white" ? "Brancas ♛" : "Pretas ♚";
      updateMatchPlayersBar();
    }

    async function syncMatchToServer(outcome = null) {
      if (!isNetworkMode() || !activeMatchId) return;

      lastBoardSig = boardSignature(board);
      const payload = {
        match_id: activeMatchId,
        board_state: board,
        current_turn: turn,
        status: outcome ? "finished" : (matchStatus === "waiting" ? "waiting" : "playing"),
        winner: outcome ? outcome.winner : null
      };

      try {
        const res = await fetch(API_MATCHES_URL, {
          method: "PATCH",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (res.ok && json.ok && json.data) {
          matchStatus = json.data.status;
          updateMatchPlayersBar(json.data);
          if (json.data.status === "finished") {
            await refreshProfileFromDb();
          }
        }
      } catch (_) {}
    }

    async function pollMatchState() {
      if (!isNetworkMode() || !activeMatchId || pollInFlight) return;
      if (document.hidden) return;
      pollInFlight = true;

      try {
        const res = await fetch(`${API_MATCHES_URL}?action=state&match_id=${encodeURIComponent(activeMatchId)}`, {
          cache: "no-store"
        });
        const json = await res.json();
        if (!res.ok || !json.ok || !json.data) return;

        const m = json.data;
        const prevStatus = matchStatus;
        matchStatus = m.status;
        updateMatchPlayersBar(m);

        if (m.status === "playing" && !matchmakingScreen.classList.contains("hidden")) {
          showScreen(gameScreen);
          board = Array.isArray(m.board_state) ? m.board_state : createInitialBoard();
          lastBoardSig = boardSignature(board);
          turn = m.current_turn || "white";
          selected = null;
          validMoves = [];
          forcedPiece = null;
          lastMoveCoords = null;
          gameOver = false;
          resultRecorded = false;
          updateModeAndTurnLabels();
          updateMatchPlayersBar(m);
          render();
          startPolling();
          return;
        }

        const nextSig = Array.isArray(m.board_state) ? boardSignature(m.board_state) : lastBoardSig;
        const turnChanged = (m.current_turn || "white") !== turn;
        const boardChanged = nextSig !== lastBoardSig;

        if (boardChanged && Array.isArray(m.board_state)) {
          board = m.board_state;
          lastBoardSig = nextSig;
          selected = null;
          validMoves = [];
          forcedPiece = null;
          sfxMove();
        }

        if (turnChanged) {
          turn = m.current_turn || "white";
        }

        if (boardChanged || turnChanged || prevStatus !== m.status) {
          updateModeAndTurnLabels();
          updateMatchPlayersBar(m);
          render();
        }

        if (m.status === "finished" && prevStatus !== "finished" && !gameOver) {
          stopPolling();
          const winnerSide =
            (Number(m.winner_id) === Number(m.player_white_id)) ? "white" : "black";
          await refreshProfileFromDb();
          handleMatchEnd({
            winner: winnerSide,
            reason: "Partida encerrada no servidor."
          });
        }
      } catch (_) {} finally {
        pollInFlight = false;
      }
    }

    function getDesiredPollInterval() {
      if (matchStatus === "waiting") return 450;
      if (turn !== playerColor) return 350;
      return 1500;
    }

    function startPolling(intervalMs = null) {
      const ms = intervalMs ?? getDesiredPollInterval();
      if (pollTimer && pollTimer._ms === ms) return;
      stopPolling();
      pollTimer = setInterval(() => {
        pollMatchState();
        const nextMs = getDesiredPollInterval();
        if (pollTimer && pollTimer._ms !== nextMs) {
          startPolling(nextMs);
        }
      }, ms);
      pollTimer._ms = ms;
    }

    document.addEventListener("visibilitychange", () => {
      if (!document.hidden && isNetworkMode() && activeMatchId && !gameOver) {
        pollMatchState();
      }
    });

    async function cancelWaitingMatchIfAny() {
      if (matchStatus === "waiting" && activeMatchId) {
        try {
          await fetch(API_MATCHES_URL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ action: "cancel_waiting", match_id: activeMatchId })
          });
        } catch (_) {}
      }
      activeMatchId = null;
      matchStatus = "local";
      lastBoardSig = "";
      updateMatchPlayersBar();
    }

    async function leaveCurrentMatch() {
      stopPolling();
      endModal.classList.add("hidden");

      if (!gameOver && (gameMode === "bot" || isNetworkMode())) {
        if (matchStatus === "waiting") {
          await cancelWaitingMatchIfAny();
          showScreen(menuScreen);
          showToast("Sala cancelada.");
          return;
        }
        const forfeitWinner = playerColor === "white" ? "black" : "white";
        if (isNetworkMode() && activeMatchId) {
          await syncMatchToServer({ winner: forfeitWinner, reason: "Jogador saiu da partida." });
          await refreshProfileFromDb();
        } else if (gameMode === "bot") {
          if (profile.id) await persistResultToDb("loss");
          else {
            profile.losses += 1;
            saveProfile(profile);
          }
        }
        showToast("Você saiu da partida (derrota registrada).");
      } else {
        await cancelWaitingMatchIfAny();
        showToast("Você saiu da partida.");
      }

      activeMatchId = null;
      matchStatus = "local";
      updateMatchPlayersBar();
      showScreen(menuScreen);
    }

    // Sala privada (código de 6 caracteres no servidor)
    const createdRoomBox = document.getElementById("createdRoomBox");
    const generatedCodeText = document.getElementById("generatedCodeText");
    const joinCodeInput = document.getElementById("joinCodeInput");

    document.getElementById("createPrivateRoomBtn").addEventListener("click", async () => {
      const btn = document.getElementById("createPrivateRoomBtn");
      btn.disabled = true;
      try {
        const res = await fetch(API_MATCHES_URL, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            action: "create_private",
            player_id: profile.id || null
          })
        });
        const json = await res.json();
        if (!res.ok || !json.ok || !json.data) {
          showToast(json.error || "Não foi possível criar a sala privada.");
          return;
        }
        activeMatchId = Number(json.data.id);
        activeRoomCode = json.data.room_code;
        playerColor = json.role || "white";
        matchStatus = json.data.status || "waiting";
        generatedCodeText.textContent = activeRoomCode;
        createdRoomBox.classList.remove("hidden");
        showToast(`Sala ${activeRoomCode} criada!`);
      } catch (_) {
        showToast("Erro de rede ao criar sala privada.");
      } finally {
        btn.disabled = false;
      }
    });

    document.getElementById("copyCodeBtn").addEventListener("click", async () => {
      if (!activeRoomCode) return;
      try {
        await navigator.clipboard.writeText(activeRoomCode);
        document.getElementById("copyCodeBtn").textContent = "Copiado!";
        showToast("Código copiado!");
        setTimeout(() => {
          document.getElementById("copyCodeBtn").textContent = "Copiar";
        }, 1200);
      } catch (_) {}
    });

    document.getElementById("enterCreatedRoomBtn").addEventListener("click", () => {
      if (!activeRoomCode || !activeMatchId) return;
      gameMode = "private";
      showScreen(gameScreen);
      resetGame();
      startPolling();
    });

    document.getElementById("joinPrivateRoomBtn").addEventListener("click", async () => {
      const code = joinCodeInput.value.trim().toUpperCase();
      if (code.length < 4) {
        joinCodeInput.focus();
        return;
      }
      const btn = document.getElementById("joinPrivateRoomBtn");
      btn.disabled = true;
      try {
        const res = await fetch(API_MATCHES_URL, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            action: "join_private",
            room_code: code,
            player_id: profile.id || null
          })
        });
        const json = await res.json();
        if (!res.ok || !json.ok || !json.data) {
          showToast(json.error || "Sala não encontrada.");
          return;
        }
        activeMatchId = Number(json.data.id);
        activeRoomCode = json.data.room_code;
        playerColor = json.role || "black";
        matchStatus = json.data.status || "playing";
        gameMode = "private";
        showScreen(gameScreen);
        resetGame();
        if (Array.isArray(json.data.board_state)) {
          board = json.data.board_state;
          lastBoardSig = boardSignature(board);
        }
        turn = json.data.current_turn || "white";
        updateModeAndTurnLabels();
        updateMatchPlayersBar(json.data);
        render();
        startPolling();
      } catch (_) {
        showToast("Erro de rede ao entrar na sala.");
      } finally {
        btn.disabled = false;
      }
    });

    // Matchmaking online
    document.getElementById("startOnlineBtn").addEventListener("click", async () => {
      stopPolling();
      gameMode = "online";
      document.getElementById("matchmakingTitle").textContent = "Procurando adversário online...";
      document.getElementById("matchmakingStatus").textContent = "Consultando salas abertas no servidor...";
      showScreen(matchmakingScreen);

      try {
        const res = await fetch(API_MATCHES_URL, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            action: "find_online",
            player_id: profile.id || null
          })
        });
        const json = await res.json();
        if (!res.ok || !json.ok || !json.data) {
          document.getElementById("matchmakingStatus").textContent = json.error || "Falha ao buscar partida.";
          return;
        }

        activeMatchId = Number(json.data.id);
        activeRoomCode = null;
        playerColor = json.role || "white";
        matchStatus = json.data.status || "waiting";

        if (matchStatus === "playing") {
          showScreen(gameScreen);
          resetGame();
          if (Array.isArray(json.data.board_state)) {
            board = json.data.board_state;
            lastBoardSig = boardSignature(board);
          }
          turn = json.data.current_turn || "white";
          updateModeAndTurnLabels();
          updateMatchPlayersBar(json.data);
          render();
          startPolling();
        } else {
          document.getElementById("matchmakingStatus").textContent =
            "Sala criada na fila! Aguardando outro jogador entrar...";
          startPolling();
        }
      } catch (_) {
        document.getElementById("matchmakingStatus").textContent = "Erro de rede ao conectar à fila online.";
      }
    });

    document.getElementById("cancelMatchBtn").addEventListener("click", async () => {
      stopPolling();
      await cancelWaitingMatchIfAny();
      showScreen(menuScreen);
    });

    // Iniciar modos diretos
    document.getElementById("startBotBtn").addEventListener("click", () => {
      stopPolling();
      activeMatchId = null;
      playerColor = "white";
      matchStatus = "local";
      startMatch("bot", null);
    });

    document.getElementById("startLocalBtn").addEventListener("click", () => {
      stopPolling();
      activeMatchId = null;
      playerColor = "white";
      matchStatus = "local";
      startMatch("pvp", null);
    });

    document.getElementById("backToMenuBtn").addEventListener("click", async () => {
      stopPolling();
      endModal.classList.add("hidden");
      await cancelWaitingMatchIfAny();
      showScreen(menuScreen);
    });

    const leaveMatchBtnEl = document.getElementById("leaveMatchBtn");
    if (leaveMatchBtnEl) {
      leaveMatchBtnEl.addEventListener("click", () => {
        leaveCurrentMatch();
      });
    }

    document.getElementById("resetGameBtn").addEventListener("click", () => {
      if (isNetworkMode()) {
        pollMatchState();
        return;
      }
      resetGame();
    });

    document.getElementById("playAgainBtn").addEventListener("click", () => {
      endModal.classList.add("hidden");
      if (isNetworkMode()) {
        stopPolling();
        showScreen(menuScreen);
        return;
      }
      resetGame();
    });

    document.getElementById("endMenuBtn").addEventListener("click", () => {
      stopPolling();
      endModal.classList.add("hidden");
      showScreen(menuScreen);
    });

    function startMatch(mode, roomCode) {
      gameMode = mode;
      activeRoomCode = roomCode;
      showScreen(gameScreen);
      resetGame();
      updateModeAndTurnLabels();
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
      stopPolling();
      if (resultRecorded) return;
      resultRecorded = true;

      const isWin = outcome.winner === playerColor;

      if (gameMode === "bot") {
        if (profile.id) {
          persistResultToDb(isWin ? "win" : "loss");
        } else {
          if (isWin) profile.wins += 1;
          else profile.losses += 1;
          saveProfile(profile);
        }
      } else if (isNetworkMode()) {
        refreshProfileFromDb();
      }

      if (gameMode === "pvp") {
        sfxWin();
        endIcon.textContent = "♛";
        endTitle.className = "modal-title draw-text";
        endTitle.textContent = outcome.winner === "white" ? "Brancas Venceram!" : "Pretas Venceram!";
        endReason.textContent = outcome.reason;
      } else if (isWin) {
        sfxWin();
        endIcon.textContent = "🏆";
        endTitle.className = "modal-title win-text";
        endTitle.textContent = "Você Venceu!";
        endReason.textContent = outcome.reason;
      } else {
        sfxLoss();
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
      lastMoveCoords = { fromR: move.fromR, fromC: move.fromC, toR: move.toR, toC: move.toC };

      if (move.capture) {
        board[move.capture.r][move.capture.c] = null;
      }

      const promoted =
        (!piece.king && ((piece.color === "white" && move.toR === 0) || (piece.color === "black" && move.toR === 7)));
      if (promoted) {
        board[move.toR][move.toC].king = true;
      }

      if (promoted) sfxKing();
      else if (move.capture) sfxCapture();
      else sfxMove();

      if (move.capture && !promoted) {
        const nextCaps = getMovesForPiece(board, move.toR, move.toC, true);
        if (nextCaps.length > 0) {
          forcedPiece = { r: move.toR, c: move.toC };
          selected = { r: move.toR, c: move.toC };
          validMoves = nextCaps;
          render();
          syncMatchToServer(null);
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
        syncMatchToServer(outcome);
        handleMatchEnd(outcome);
        return;
      }

      updateModeAndTurnLabels();
      render();
      syncMatchToServer(null);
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
      }, 120);
    }

    function onCellClick(r, c) {
      if (gameOver) return;
      if (gameMode === "bot" && turn === "black") return;
      if (isNetworkMode()) {
        if (matchStatus !== "playing") return;
        if (turn !== playerColor) return;
      }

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
        sfxMove();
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

    function initBoardDomOnce() {
      if (boardInitialized) return;
      boardEl.innerHTML = "";
      for (let r = 0; r < 8; r++) {
        for (let c = 0; c < 8; c++) {
          const cell = document.createElement("div");
          const isDark = (r + c) % 2 === 1;
          cell.className = `cell ${isDark ? "dark" : "light"}`;
          cell.dataset.r = String(r);
          cell.dataset.c = String(c);
          cell.addEventListener("click", () => onCellClick(r, c));
          boardEl.appendChild(cell);
        }
      }
      boardInitialized = true;
    }

    function render() {
      initBoardDomOnce();
      const cells = boardEl.children;
      for (let r = 0; r < 8; r++) {
        for (let c = 0; c < 8; c++) {
          const idx = r * 8 + c;
          const cell = cells[idx];
          const isSelected = Boolean(selected && selected.r === r && selected.c === c);
          const isValidMove = validMoves.some(m => m.toR === r && m.toC === c);
          const isLastMove = Boolean(
            lastMoveCoords &&
            ((lastMoveCoords.fromR === r && lastMoveCoords.fromC === c) ||
             (lastMoveCoords.toR === r && lastMoveCoords.toC === c))
          );

          cell.classList.toggle("selected", isSelected);
          cell.classList.toggle("valid-move", isValidMove);
          cell.classList.toggle("last-move", isLastMove);

          const piece = board[r][c];
          const existingPiece = cell.firstElementChild;

          if (!piece) {
            if (existingPiece) cell.removeChild(existingPiece);
          } else {
            const desiredClass = `piece ${piece.color}${piece.king ? " king" : ""}`;
            if (existingPiece) {
              if (existingPiece.className !== desiredClass) {
                existingPiece.className = desiredClass;
              }
            } else {
              const pEl = document.createElement("div");
              pEl.className = desiredClass;
              cell.appendChild(pEl);
            }
          }
        }
      }
    }

    function resetGame() {
      board = createInitialBoard();
      lastBoardSig = boardSignature(board);
      turn = "white";
      selected = null;
      validMoves = [];
      forcedPiece = null;
      lastMoveCoords = null;
      gameOver = false;
      resultRecorded = false;
      updateModeAndTurnLabels();
      render();
    }

    renderProfileHUD();
    refreshProfileFromDb();
    resetGame();
  
const matchTimerEl = document.getElementById("matchTimer");
const photoEditLockNote = document.getElementById("photoEditLockNote");
let matchSeconds = 0;
let matchClockInterval = null;

function formatClock(totalSec) {
  const s = Math.max(0, Number(totalSec) || 0);
  const mins = String(Math.floor(s / 60)).padStart(2, "0");
  const secs = String(s % 60).padStart(2, "0");
  return `${mins}:${secs}`;
}

function renderClock() {
  if (matchTimerEl) matchTimerEl.textContent = `⏱ ${formatClock(matchSeconds)}`;
}

function stopMatchClock() {
  if (matchClockInterval) {
    clearInterval(matchClockInterval);
    matchClockInterval = null;
  }
}

function shouldClockRun() {
  if (typeof gameOver !== "undefined" && gameOver) return false;
  if (typeof gameScreen !== "undefined" && gameScreen && gameScreen.classList.contains("hidden")) return false;
  if (typeof isNetworkMode === "function" && isNetworkMode() && typeof matchStatus !== "undefined" && matchStatus !== "playing") return false;
  return true;
}

function startMatchClock(resetSeconds = false) {
  if (resetSeconds) {
    matchSeconds = 0;
    renderClock();
  }
  stopMatchClock();
  matchClockInterval = setInterval(() => {
    if (shouldClockRun()) {
      matchSeconds += 1;
      renderClock();
    }
  }, 1000);
}

function isOnMenuScreen() {
  return typeof menuScreen !== "undefined" && menuScreen && !menuScreen.classList.contains("hidden");
}

function syncPhotoEditPermission() {
  const canEditPhoto = isOnMenuScreen();
  const urlInp = document.getElementById("loginAvatarUrl");
  const fileInp = document.getElementById("loginAvatarFile");
  if (urlInp) urlInp.disabled = !canEditPhoto;
  if (fileInp) fileInp.disabled = !canEditPhoto;
  if (photoEditLockNote) photoEditLockNote.classList.toggle("hidden", canEditPhoto);
}

const openLoginTrigger = document.getElementById("openLoginBtn");
if (openLoginTrigger) {
  openLoginTrigger.addEventListener("click", syncPhotoEditPermission);
}

if (typeof resetGame === "function") {
  const origResetGame = resetGame;
  resetGame = function () {
    origResetGame();
    startMatchClock(true);
  };
}

if (typeof handleMatchEnd === "function") {
  const origHandleMatchEnd = handleMatchEnd;
  handleMatchEnd = function (outcome) {
    stopMatchClock();
    origHandleMatchEnd(outcome);
  };
}

if (typeof leaveCurrentMatch === "function") {
  const origLeaveMatch = leaveCurrentMatch;
  leaveCurrentMatch = async function () {
    stopMatchClock();
    await origLeaveMatch();
    matchSeconds = 0;
    renderClock();
  };
}

renderClock();
startMatchClock(false);
  
(function () {
  const formEl = document.getElementById("loginForm");
  const urlEl = document.getElementById("loginAvatarUrl");
  const fileEl = document.getElementById("loginAvatarFile");
  const onlyNickEl = document.getElementById("onlyNickPhotoCheck");
  const avatarBox = document.getElementById("hudAvatar");

  function paintAvatarNow(src) {
    if (!avatarBox) return;
    const nick = (typeof profile !== "undefined" && profile.nickname ? profile.nickname : "C").trim();
    const initial = (nick ? nick[0] : "C").toUpperCase();
    if (src && String(src).trim() !== "") {
      const safeSrc = String(src).trim().replace(/"/g, "&quot;");
      avatarBox.innerHTML = `<img src="${safeSrc}" alt="${initial}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;" />`;
    } else {
      avatarBox.textContent = initial;
    }
  }

  if (typeof renderAvatar === "function") {
    const origRenderAvatar = renderAvatar;
    renderAvatar = function () {
      origRenderAvatar();
      if (typeof profile !== "undefined" && profile && profile.avatar) {
        paintAvatarNow(profile.avatar);
      }
    };
  }

  if (fileEl) {
    fileEl.addEventListener("change", async () => {
      const f = fileEl.files && fileEl.files[0];
      if (!f) return;
      const dataUrl = await new Promise((resolve) => {
        const r = new FileReader();
        r.onload = () => resolve(typeof r.result === "string" ? r.result : "");
        r.onerror = () => resolve("");
        r.readAsDataURL(f);
      });
      if (dataUrl) {
        pendingAvatarDataUrl = dataUrl;
        paintAvatarNow(dataUrl);
      }
    });
  }

  if (formEl) {
    formEl.addEventListener("submit", async () => {
      let chosenAvatar = "";
      if (fileEl && fileEl.files && fileEl.files[0]) {
        chosenAvatar = await new Promise((resolve) => {
          const r = new FileReader();
          r.onload = () => resolve(typeof r.result === "string" ? r.result : "");
          r.onerror = () => resolve("");
          r.readAsDataURL(fileEl.files[0]);
        });
      }
      if (!chosenAvatar && typeof pendingAvatarDataUrl === "string" && pendingAvatarDataUrl) {
        chosenAvatar = pendingAvatarDataUrl;
      }
      if (!chosenAvatar && urlEl && urlEl.value.trim()) {
        chosenAvatar = urlEl.value.trim();
      }
      if (!chosenAvatar && typeof profile !== "undefined" && profile && profile.avatar) {
        chosenAvatar = profile.avatar;
      }

      if (typeof profile !== "undefined" && profile) {
        profile.avatar = chosenAvatar;
        if (onlyNickEl) profile.onlyNickPhoto = Boolean(onlyNickEl.checked);
        if (typeof saveProfile === "function") saveProfile(profile);
      }
      paintAvatarNow(chosenAvatar);
    }, true);
  }

  if (typeof profile !== "undefined" && profile && profile.avatar) {
    paintAvatarNow(profile.avatar);
  }
})();
  
(function () {
  const f = document.getElementById("loginForm");
  const u = document.getElementById("loginAvatarUrl");
  const i = document.getElementById("loginAvatarFile");
  const c = document.getElementById("onlyNickPhotoCheck");
  const box = document.getElementById("hudAvatar");

  function renderFoto(src) {
    if (!box) return;
    const nick = (typeof profile !== "undefined" && profile.nickname ? profile.nickname : "C").trim();
    const inicial = (nick ? nick[0] : "C").toUpperCase();
    if (src && String(src).trim() !== "") {
      const limpa = String(src).trim().replace(/"/g, "&quot;");
      box.innerHTML = `<img src="${limpa}" alt="${inicial}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;" />`;
    } else {
      box.textContent = inicial;
    }
  }

  if (i) {
    i.addEventListener("change", () => {
      const file = i.files && i.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = () => {
        if (typeof reader.result === "string") {
          window.__damasTempAvatar = reader.result;
          renderFoto(reader.result);
        }
      };
      reader.readAsDataURL(file);
    });
  }

  if (f) {
    f.addEventListener("submit", () => {
      const urlVal = u ? u.value.trim() : "";
      const finalImg = window.__damasTempAvatar || urlVal || (typeof profile !== "undefined" ? profile.avatar : "");
      if (typeof profile !== "undefined" && profile) {
        profile.avatar = finalImg || "";
        if (c) profile.onlyNickPhoto = Boolean(c.checked);
        if (typeof saveProfile === "function") saveProfile(profile);
      }
      renderFoto(finalImg);
    }, true);
  }

  document.addEventListener("DOMContentLoaded", () => {
    if (typeof profile !== "undefined" && profile && profile.avatar) {
      renderFoto(profile.avatar);
    }
  });

  if (typeof profile !== "undefined" && profile && profile.avatar) {
    renderFoto(profile.avatar);
  }
})();
  
    (function () {
      const RECENT_STORAGE_KEY = "gamehub_damas_recent_v1";

      function getAvatarEl() {
        return document.getElementById("hudAvatar");
      }

      function paintUserAvatar(src) {
        const box = getAvatarEl();
        if (!box) return;
        const nick = (typeof profile !== "undefined" && profile && profile.nickname ? profile.nickname : "C").trim();
        const initial = (nick ? nick[0] : "C").toUpperCase();
        if (src && String(src).trim() !== "") {
          const safeUrl = String(src).trim().replace(/"/g, "&quot;");
          box.innerHTML = `<img src="${safeUrl}" alt="${initial}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;" />`;
        } else {
          box.textContent = initial;
        }
      }

      if (typeof saveProfile === "function") {
        const origSave = saveProfile;
        saveProfile = function (p) {
          const merged = {
            ...(typeof profile !== "undefined" ? profile : {}),
            ...p,
            avatar: (p && p.avatar !== undefined) ? p.avatar : (typeof profile !== "undefined" ? (profile.avatar || "") : ""),
            onlyNickPhoto: (p && p.onlyNickPhoto !== undefined) ? Boolean(p.onlyNickPhoto) : Boolean(typeof profile !== "undefined" && profile.onlyNickPhoto)
          };
          try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify({
              id: merged.id ?? null,
              nickname: merged.nickname ?? "Convidado",
              email: merged.email ?? "",
              avatar: merged.avatar ?? "",
              onlyNickPhoto: Boolean(merged.onlyNickPhoto),
              wins: Number(merged.wins ?? 0),
              losses: Number(merged.losses ?? 0)
            }));
          } catch (_) {}
          if (typeof profile !== "undefined" && profile) {
            Object.assign(profile, merged);
          }
          if (typeof renderProfileHUD === "function") {
            renderProfileHUD();
          }
          paintUserAvatar(merged.avatar);
        };
      }

      const fileInput = document.getElementById("loginAvatarFile");
      const urlInput = document.getElementById("loginAvatarUrl");
      const onlyNickCheckbox = document.getElementById("onlyNickPhotoCheck");
      const formEl = document.getElementById("loginForm");
      const modalEl = document.getElementById("loginModal");

      function readFileAsDataUrl(file) {
        return new Promise((resolve) => {
          if (!file) return resolve("");
          const fr = new FileReader();
          fr.onload = () => resolve(typeof fr.result === "string" ? fr.result : "");
          fr.onerror = () => resolve("");
          fr.readAsDataURL(file);
        });
      }

      if (fileInput) {
        fileInput.addEventListener("change", async () => {
          const f = fileInput.files && fileInput.files[0];
          if (!f) return;
          const dataUrl = await readFileAsDataUrl(f);
          if (dataUrl) {
            window.__damasPickedAvatar = dataUrl;
            paintUserAvatar(dataUrl);
          }
        });
      }

      if (formEl) {
        formEl.addEventListener("submit", async (e) => {
          e.preventDefault();
          const nickInput = document.getElementById("loginNickname");
          const mailInput = document.getElementById("loginEmail");
          const nick = nickInput ? nickInput.value.trim() : "";
          const mail = mailInput ? mailInput.value.trim() : "";
          if (!nick || !mail) return;

          let finalAvatar = "";
          if (fileInput && fileInput.files && fileInput.files[0]) {
            finalAvatar = await readFileAsDataUrl(fileInput.files[0]);
          }
          if (!finalAvatar && window.__damasPickedAvatar) {
            finalAvatar = window.__damasPickedAvatar;
          }
          if (!finalAvatar && urlInput && urlInput.value.trim()) {
            finalAvatar = urlInput.value.trim();
          }
          if (!finalAvatar && typeof profile !== "undefined" && profile && profile.avatar) {
            finalAvatar = profile.avatar;
          }

          const onlyNickVal = onlyNickCheckbox ? Boolean(onlyNickCheckbox.checked) : Boolean(profile && profile.onlyNickPhoto);

          try {
            const res = await fetch(API_PLAYERS_URL, {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({ nickname: nick, email: mail })
            });
            const json = await res.json();
            if (res.ok && json.ok && json.data) {
              saveProfile({
                id: Number(json.data.id),
                nickname: json.data.nickname,
                email: json.data.email,
                avatar: finalAvatar,
                onlyNickPhoto: onlyNickVal,
                wins: Number(json.data.wins ?? 0),
                losses: Number(json.data.losses ?? 0)
              });
            } else {
              saveProfile({
                nickname: nick,
                email: mail,
                avatar: finalAvatar,
                onlyNickPhoto: onlyNickVal
              });
            }
          } catch (_) {
            saveProfile({
              nickname: nick,
              email: mail,
              avatar: finalAvatar,
              onlyNickPhoto: onlyNickVal
            });
          }

          window.__damasPickedAvatar = "";
          if (modalEl) modalEl.classList.add("hidden");
          if (typeof showToast === "function") showToast("Perfil atualizado!");
        });
      }

      // Histórico de Últimas Partidas
      function readHistory() {
        try {
          const raw = localStorage.getItem(RECENT_STORAGE_KEY);
          return raw ? JSON.parse(raw) : [];
        } catch (_) {
          return [];
        }
      }

      function writeHistory(items) {
        try {
          localStorage.setItem(RECENT_STORAGE_KEY, JSON.stringify(items.slice(0, 10)));
        } catch (_) {}
        renderHistoryList();
      }

      function addHistoryEntry(entry) {
        const list = readHistory();
        list.unshift(entry);
        writeHistory(list);
      }

      function renderHistoryList() {
        const listEl = document.getElementById("recentMatchesList");
        if (!listEl) return;
        const items = readHistory();
        if (!items.length) {
          listEl.innerHTML = `<div style="color:var(--muted);font-size:0.84rem;">Nenhuma partida registrada ainda.</div>`;
          return;
        }
        listEl.innerHTML = items.map(it => {
          const cls = it.type === "win" ? "recent-win" : (it.type === "loss" ? "recent-loss" : "recent-info");
          const txt = it.type === "win" ? "Vitória" : (it.type === "loss" ? "Derrota" : (it.resultLabel || "Encerrada"));
          return `
            <div class="recent-item">
              <div>
                <strong>${it.mode}</strong>
                <div style="font-size:0.76rem;color:var(--muted);">${it.time || ""}</div>
              </div>
              <span class="${cls}">${txt}</span>
            </div>
          `;
        }).join("");
      }

      const clearBtn = document.getElementById("clearRecentBtn");
      if (clearBtn) {
        clearBtn.addEventListener("click", () => {
          writeHistory([]);
          if (typeof showToast === "function") showToast("Histórico limpo.");
        });
      }

      if (typeof handleMatchEnd === "function") {
        const origEnd = handleMatchEnd;
        handleMatchEnd = function (outcome) {
          origEnd(outcome);
          const modeName =
            gameMode === "bot" ? `Bot (${diffLabels[botDifficulty] || botDifficulty})` :
            gameMode === "pvp" ? "2 Jogadores (Local)" :
            gameMode === "online" ? "Online" :
            `Sala ${activeRoomCode || ""}`;
          const won = outcome && outcome.winner === playerColor;
          const nowTime = new Date().toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
          addHistoryEntry({
            mode: modeName,
            type: gameMode === "pvp" ? "info" : (won ? "win" : "loss"),
            resultLabel: gameMode === "pvp" ? (outcome.winner === "white" ? "Brancas" : "Pretas") : "",
            time: nowTime
          });
        };
      }

      if (typeof profile !== "undefined" && profile && profile.avatar) {
        paintUserAvatar(profile.avatar);
      }
      renderHistoryList();
    })();
  
    (function () {
      function applyAvatarToHud() {
        const box = document.getElementById("hudAvatar");
        if (!box || typeof profile === "undefined" || !profile) return;
        const nick = (profile.nickname || "C").trim();
        const initial = (nick ? nick[0] : "C").toUpperCase();
        const src = (profile.avatar || "").trim();
        if (src) {
          const safeUrl = src.replace(/"/g, "&quot;");
          box.innerHTML = `<img src="${safeUrl}" alt="${initial}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;" />`;
        } else {
          box.textContent = initial;
        }
      }

      if (typeof refreshProfileFromDb === "function" && !refreshProfileFromDb.__avatarPatched) {
        const prevRefresh = refreshProfileFromDb;
        refreshProfileFromDb = async function () {
          const prevAvatar = (typeof profile !== "undefined" && profile) ? (profile.avatar || "") : "";
          const prevOnlyNick = (typeof profile !== "undefined" && profile) ? Boolean(profile.onlyNickPhoto) : false;
          await prevRefresh();
          if (typeof profile !== "undefined" && profile) {
            if (!profile.avatar && prevAvatar) profile.avatar = prevAvatar;
            if (profile.onlyNickPhoto === undefined) profile.onlyNickPhoto = prevOnlyNick;
          }
          applyAvatarToHud();
        };
        refreshProfileFromDb.__avatarPatched = true;
      }

      window.addEventListener("load", applyAvatarToHud);
      applyAvatarToHud();
    })();
  </script>
</body>
</html>
