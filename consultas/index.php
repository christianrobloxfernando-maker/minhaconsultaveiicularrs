<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>veicularconsultorias — Revista Digital de Serviços Veiculares, Manutenção Automotiva &amp; Consultoria Técnica</title>
  <meta name="description" content="Revista digital gratuita de serviços veiculares, manutenção automotiva e consultoria técnica. Conteúdo educativo sobre NBR 16176, CONTRAN 1066, freios, geometria e NR-12." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg: #f4f1ea;
      --paper: #fbf9f5;
      --ink: #16181a;
      --muted: #525860;
      --line: #d8d2c5;
      --accent: #b84a27;
      --accent-2: #1f4e5f;
      --ok: #1e6b4b;
      --warn: #9a5b13;
      --radius: 2px;
      --font-serif: "Fraunces", Georgia, serif;
      --font-sans: "Inter", system-ui, -apple-system, sans-serif;
      --font-mono: "JetBrains Mono", ui-monospace, monospace;
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      margin: 0;
      background: var(--bg);
      color: var(--ink);
      font-family: var(--font-sans);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    a { color: inherit; text-decoration: none; }

    .container {
      max-width: 1180px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Header */
    header.site-header {
      position: sticky;
      top: 0;
      z-index: 40;
      background: rgba(244, 241, 234, 0.92);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--line);
    }

    .header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      min-height: 68px;
    }

    .brand {
      display: flex;
      align-items: baseline;
      gap: 10px;
      font-family: var(--font-serif);
      font-weight: 700;
      font-size: 1.2rem;
      letter-spacing: -0.02em;
    }

    .edition-tag {
      font-family: var(--font-mono);
      font-size: 0.72rem;
      color: var(--accent);
      border: 1px solid var(--accent);
      padding: 2px 7px;
      border-radius: var(--radius);
    }

    nav.top-nav {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      font-size: 0.88rem;
      font-weight: 500;
      color: var(--muted);
    }

    nav.top-nav a:hover { color: var(--ink); }

    /* Hero */
    .hero {
      padding: 52px 0 36px;
      border-bottom: 1px solid var(--line);
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.35fr 0.85fr;
      gap: 32px;
      align-items: start;
    }

    .kicker {
      font-family: var(--font-mono);
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--accent-2);
      margin-bottom: 12px;
    }

    h1 {
      margin: 0 0 16px;
      font-family: var(--font-serif);
      font-size: clamp(2.1rem, 4.4vw, 3.35rem);
      line-height: 1.07;
      letter-spacing: -0.03em;
      font-weight: 600;
    }

    .hero-lead {
      margin: 0 0 18px;
      font-size: 1.04rem;
      color: var(--muted);
      max-width: 62ch;
    }

    .hero-note {
      background: var(--paper);
      border-left: 3px solid var(--accent-2);
      padding: 14px 16px;
      font-size: 0.9rem;
      color: var(--muted);
      margin-bottom: 24px;
    }

    .cta-row {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 11px 18px;
      font-size: 0.9rem;
      font-weight: 600;
      border: 1px solid var(--ink);
      border-radius: var(--radius);
      cursor: pointer;
      transition: transform 0.12s ease, background 0.12s ease;
    }

    .btn-primary {
      background: var(--ink);
      color: var(--paper);
    }

    .btn-secondary {
      background: transparent;
      color: var(--ink);
    }

    .btn:hover { transform: translateY(-1px); }

    /* Instrument Card */
    .instrument-card {
      background: var(--paper);
      border: 1px solid var(--line);
      padding: 20px;
      border-radius: var(--radius);
    }

    .inst-head {
      display: flex;
      justify-content: space-between;
      font-family: var(--font-mono);
      font-size: 0.72rem;
      color: var(--muted);
      border-bottom: 1px solid var(--line);
      padding-bottom: 10px;
      margin-bottom: 14px;
    }

    .gauge-box {
      background: #14171a;
      color: #f4f1ea;
      padding: 18px;
      border-radius: var(--radius);
      margin-bottom: 16px;
    }

    .gauge-top {
      display: flex;
      justify-content: space-between;
      font-family: var(--font-mono);
      font-size: 0.72rem;
      color: #a9b2bc;
      margin-bottom: 10px;
    }

    .gauge-readout {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      margin-top: 12px;
    }

    .psi-value {
      font-family: var(--font-mono);
      font-size: 2rem;
      font-weight: 600;
      color: #7ee0b0;
    }

    .kpi-strip {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
    }

    .kpi {
      border: 1px solid var(--line);
      padding: 10px;
      background: var(--bg);
    }

    .kpi small {
      display: block;
      font-family: var(--font-mono);
      font-size: 0.68rem;
      color: var(--muted);
    }

    .kpi strong {
      font-family: var(--font-serif);
      font-size: 1rem;
    }

    /* Marquee */
    .marquee {
      overflow: hidden;
      border-bottom: 1px solid var(--line);
      background: var(--paper);
      padding: 11px 0;
    }

    .marquee-track {
      display: flex;
      gap: 28px;
      white-space: nowrap;
      font-family: var(--font-mono);
      font-size: 0.78rem;
      animation: marquee 28s linear infinite;
    }

    @keyframes marquee {
      from { transform: translateX(0); }
      to { transform: translateX(-50%); }
    }

    /* Sections */
    section.band {
      padding: 64px 0;
      border-bottom: 1px solid var(--line);
    }

    .sec-num {
      font-family: var(--font-mono);
      font-size: 0.78rem;
      color: var(--accent);
      margin-bottom: 6px;
    }

    h2 {
      margin: 0 0 14px;
      font-family: var(--font-serif);
      font-size: clamp(1.6rem, 3vw, 2.3rem);
      line-height: 1.15;
      letter-spacing: -0.02em;
    }

    .sec-lead {
      color: var(--muted);
      max-width: 68ch;
      margin: 0 0 28px;
    }

    .two-col {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }

    .panel {
      background: var(--paper);
      border: 1px solid var(--line);
      padding: 24px;
      border-radius: var(--radius);
    }

    .panel h3 {
      margin: 0 0 10px;
      font-family: var(--font-serif);
      font-size: 1.2rem;
    }

    /* Tabs / Modules */
    .tabs {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
      margin-bottom: 22px;
    }

    .tab-btn {
      text-align: left;
      padding: 14px 16px;
      background: var(--paper);
      border: 1px solid var(--line);
      cursor: pointer;
      border-radius: var(--radius);
      transition: border-color 0.15s, background 0.15s;
    }

    .tab-btn small {
      display: block;
      font-family: var(--font-mono);
      font-size: 0.72rem;
      color: var(--muted);
      margin-bottom: 4px;
    }

    .tab-btn.active {
      border-color: var(--ink);
      background: var(--ink);
      color: var(--paper);
    }

    .tab-btn.active small { color: #d8d2c5; }

    .module-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 24px;
      background: var(--paper);
      border: 1px solid var(--line);
      padding: 28px;
    }

    .module-list {
      list-style: none;
      padding: 0;
      margin: 14px 0 0;
      display: grid;
      gap: 10px;
    }

    .module-list li {
      padding-left: 16px;
      position: relative;
      color: var(--muted);
    }

    .module-list li::before {
      content: "▸";
      position: absolute;
      left: 0;
      color: var(--accent);
    }

    .diagram-box {
      background: var(--bg);
      border: 1px solid var(--line);
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 14px;
      font-family: var(--font-mono);
      font-size: 0.82rem;
    }

    /* Lab / Calculator */
    .lab-grid {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 24px;
    }

    .control { margin-bottom: 18px; }
    .control label {
      display: flex;
      justify-content: space-between;
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 6px;
    }

    .control output {
      font-family: var(--font-mono);
      color: var(--accent-2);
    }

    input[type="range"] { width: 100%; accent-color: var(--accent); }

    .chip-row {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .chip {
      padding: 7px 12px;
      border: 1px solid var(--line);
      background: var(--bg);
      font-size: 0.84rem;
      cursor: pointer;
      border-radius: var(--radius);
    }

    .chip.active {
      background: var(--accent-2);
      color: #fff;
      border-color: var(--accent-2);
    }

    .speedo-card {
      background: #14171a;
      color: #f4f1ea;
      padding: 24px;
      border-radius: var(--radius);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .total-dist {
      font-family: var(--font-mono);
      font-size: 3rem;
      font-weight: 600;
      color: #f7b267;
      line-height: 1;
    }

    .breakdown {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin-top: 18px;
    }

    .breakdown div {
      background: rgba(255, 255, 255, 0.06);
      padding: 12px;
      border-radius: var(--radius);
    }

    .breakdown small {
      display: block;
      font-family: var(--font-mono);
      font-size: 0.68rem;
      color: #b7c0c9;
    }

    /* Checklist */
    .progress-bar-wrap {
      background: var(--paper);
      border: 1px solid var(--line);
      padding: 16px 20px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }

    .progress-track {
      flex: 1;
      height: 10px;
      background: var(--line);
      border-radius: 999px;
      overflow: hidden;
    }

    .progress-fill {
      height: 100%;
      width: 0%;
      background: var(--ok);
      transition: width 0.25s ease;
    }

    .checklist {
      display: grid;
      gap: 10px;
    }

    .check-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      background: var(--paper);
      border: 1px solid var(--line);
      padding: 16px 18px;
      cursor: pointer;
    }

    .check-item input { margin-top: 4px; accent-color: var(--ok); width: 18px; height: 18px; }

    /* Articles */
    .articles-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .article-card {
      background: var(--paper);
      border: 1px solid var(--line);
      padding: 22px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 16px;
    }

    .article-meta {
      font-family: var(--font-mono);
      font-size: 0.72rem;
      color: var(--accent);
      margin-bottom: 8px;
    }

    .read-link {
      font-weight: 600;
      font-size: 0.9rem;
      color: var(--accent-2);
      background: none;
      border: none;
      padding: 0;
      text-align: left;
      cursor: pointer;
    }

    /* Expediente & Contato */
    .meta-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
      margin-top: 20px;
    }

    .meta-box {
      border: 1px solid var(--line);
      background: var(--bg);
      padding: 14px;
    }

    .meta-box small {
      display: block;
      font-family: var(--font-mono);
      font-size: 0.72rem;
      color: var(--muted);
    }

    /* Footer */
    footer.site-footer {
      background: var(--ink);
      color: var(--paper);
      padding: 48px 0 28px;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr 1fr 1fr;
      gap: 32px;
      padding-bottom: 32px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    }

    footer h4 {
      margin: 0 0 12px;
      font-family: var(--font-mono);
      font-size: 0.78rem;
      text-transform: uppercase;
      color: #c5bfb2;
    }

    footer ul {
      list-style: none;
      padding: 0;
      margin: 0;
      display: grid;
      gap: 8px;
      font-size: 0.9rem;
    }

    .footer-bottom {
      padding-top: 20px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 12px;
      font-family: var(--font-mono);
      font-size: 0.76rem;
      color: #b7c0c9;
    }

    /* Modal */
    dialog.reader-modal {
      max-width: 680px;
      width: calc(100% - 32px);
      border: 1px solid var(--line);
      background: var(--paper);
      color: var(--ink);
      padding: 28px;
      border-radius: var(--radius);
    }

    dialog::backdrop { background: rgba(22, 24, 26, 0.65); }

    @media (max-width: 900px) {
      .hero-grid, .two-col, .tabs, .module-grid, .lab-grid, .articles-grid, .meta-grid, .footer-grid {
        grid-template-columns: 1fr;
      }
      nav.top-nav { display: none; }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="#topo">
        <span>veicularconsultorias</span>
        <span class="edition-tag">Edição 2026</span>
      </a>
      <nav class="top-nav" aria-label="Navegação principal">
        <a href="#manifesto">Manifesto</a>
        <a href="#disciplinas">Disciplinas</a>
        <a href="#laboratorio">Laboratório</a>
        <a href="#protocolo">Protocolo</a>
        <a href="#artigos">Artigos</a>
        <a href="#contato">Contato</a>
      </nav>
    </div>
  </header>

  <main id="topo">
    <section class="hero">
      <div class="container hero-grid">
        <div>
          <div class="kicker">Caderno Técnico • Mecânica, Segurança &amp; Manutenção Veicular</div>
          <h1>Serviços veiculares, manutenção automotiva e consultoria técnica explicada.</h1>
          <p class="hero-lead">
            Publicação educativa gratuita dedicada aos fundamentos da manutenção preventiva, dos sistemas de freios, suspensão e direção, da inspeção de segurança veicular segundo a NBR 16176 e das emissões do Programa I/M — Resolução CONTRAN nº 1066/2019.
          </p>
          <div class="hero-note">
            <strong>Difusão Técnica &amp; Educação Veicular:</strong> iniciativa editorial mantida na região de Ipatinga/MG com caráter estritamente informativo e educativo, sem comercialização, intermediação, cotações ou vínculo governamental.
          </div>
          <div class="cta-row">
            <a class="btn btn-primary" href="#laboratorio">Calculadora de Frenagem &amp; Distâncias</a>
            <a class="btn btn-secondary" href="#disciplinas">Explorar Disciplinas Técnicas</a>
          </div>
        </div>

        <aside class="instrument-card" aria-label="Instrumento de referência de pneus">
          <div class="inst-head">
            <span>INST. 01 // VEÍCULO &amp; MANÔMETRO DE PNEUS</span>
            <span>ESCALA 0–50 psi</span>
          </div>
          <div class="gauge-box">
            <div class="gauge-top">
              <span>VEÍCULO LEVE — VISTA LATERAL</span>
              <span>MEDIÇÃO A FRIO</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-family:var(--font-mono);font-size:0.75rem;opacity:0.8;">
              <span>0 psi</span>
              <span>25</span>
              <span>50</span>
            </div>
            <div class="gauge-readout">
              <div>
                <div style="font-family:var(--font-mono);font-size:0.72rem;opacity:0.75;">PRESSÃO FRIA • ETIQUETA DO FABRICANTE</div>
                <div style="font-size:0.95rem;font-weight:600;">Pressão dos Pneus</div>
              </div>
              <div class="psi-value">32,0 psi</div>
            </div>
          </div>
          <div class="kpi-strip">
            <div class="kpi"><small>INSPEÇÃO</small><strong>NBR 16176</strong></div>
            <div class="kpi"><small>EMISSÕES I/M</small><strong>CONTRAN 1066</strong></div>
            <div class="kpi"><small>ACERVO</small><strong>100% Livre</strong></div>
          </div>
        </aside>
      </div>
    </section>

    <div class="marquee" aria-hidden="true">
      <div class="marquee-track">
        <span>Manutenção Preventiva ◆</span>
        <span>Sistema de Freios ◆</span>
        <span>Suspensão &amp; Direção ◆</span>
        <span>Diagnóstico Automotivo ◆</span>
        <span>Pneus &amp; Balanceamento ◆</span>
        <span>Injeção Eletrônica ◆</span>
        <span>NR-12 Oficinas ◆</span>
        <span>Inspeção Veicular ◆</span>
        <span>Manutenção Preventiva ◆</span>
        <span>Sistema de Freios ◆</span>
        <span>Suspensão &amp; Direção ◆</span>
        <span>Diagnóstico Automotivo ◆</span>
        <span>Pneus &amp; Balanceamento ◆</span>
        <span>Injeção Eletrônica ◆</span>
        <span>NR-12 Oficinas ◆</span>
        <span>Inspeção Veicular ◆</span>
      </div>
    </div>

    <section id="manifesto" class="band">
      <div class="container">
        <div class="sec-num">01 // Manifesto Editorial</div>
        <h2>Educação técnica e cultura de segurança nos serviços veiculares e na manutenção automotiva.</h2>
        <div class="two-col">
          <article class="panel">
            <h3>Conhecimento Aberto para Motoristas e Técnicos</h3>
            <p>
              O domínio da manutenção preventiva, do funcionamento dos sistemas de freios, suspensão e direção e da operação segura na oficina evita acidentes, desgaste prematuro e gastos desnecessários em garagens, frotas e oficinas de todo o país.
            </p>
          </article>
          <article class="panel">
            <h3>Compromisso Exclusivamente Educativo</h3>
            <p>
              O <strong>veicularconsultorias</strong> funciona como repositório gratuito de estudo técnico. Não há vendas, cotações, cobranças, emissões de documentos ou intermediações comerciais nesta página.
            </p>
          </article>
        </div>
      </div>
    </section>

    <section id="disciplinas" class="band">
      <div class="container">
        <div class="sec-num">02 // Núcleos de Conhecimento</div>
        <h2>Disciplinas Técnicas do Serviço Veicular &amp; da Manutenção</h2>
        <p class="sec-lead">
          Alterne entre as quatro áreas fundamentais abaixo para inspecionar o diagrama técnico, os parâmetros normativos e as recomendações práticas.
        </p>

        <div class="tabs" role="tablist" aria-label="Disciplinas técnicas">
          <button class="tab-btn active" role="tab" aria-selected="true" data-mod="0">
            <small>Módulo 01</small>
            <strong>Diagnóstico &amp; Manutenção Preventiva do Motor</strong>
          </button>
          <button class="tab-btn" role="tab" aria-selected="false" data-mod="1">
            <small>Módulo 02</small>
            <strong>Sistema de Freios &amp; Segurança Veicular</strong>
          </button>
          <button class="tab-btn" role="tab" aria-selected="false" data-mod="2">
            <small>Módulo 03</small>
            <strong>Suspensão, Direção &amp; Geometria</strong>
          </button>
          <button class="tab-btn" role="tab" aria-selected="false" data-mod="3">
            <small>Módulo 04</small>
            <strong>Segurança em Oficinas NR-12</strong>
          </button>
        </div>

        <div class="module-grid">
          <div>
            <div class="kicker" id="mod-kicker">MÓDULO 01 // INTERVALOS DE FABRICANTE &amp; LUBRIFICAÇÃO</div>
            <h3 id="mod-title">Diagnóstico &amp; Ciclo de Manutenção Preventiva</h3>
            <p id="mod-desc" style="color:var(--muted);">
              O ciclo preventivo substitui a correção pela antecipação: itens de desgaste controlado são renovados em intervalos definidos pelo fabricante, antes que a falha comprometa sistemas vizinhos ou a segurança do veículo.
            </p>
            <ul class="module-list" id="mod-points">
              <li>Óleo e filtros: o lubrificante perde aditivação com o uso; intervalos típicos entre 5.000 e 15.000 km conforme óleo e uso.</li>
              <li>Correias e velas: substituição programada evita ruptura em marcha, dano ao comando de válvulas e falhas de partida.</li>
              <li>Diagnóstico por scanner: a leitura de códigos OBD-II antecipa falhas elétricas e de injeção antes dos sintomas.</li>
            </ul>
          </div>
          <div class="diagram-box" id="mod-diagram">
            <div>INSPEÇÃO • ÓLEO &amp; FILTROS • CORREIAS • IGNIÇÃO • TORQUE</div>
            <div style="padding:14px;border:1px dashed var(--line);background:var(--paper);">
              <strong>DIAGNÓSTICO — SCANNER OBD-II</strong><br />
              LEITURA DE CÓDIGOS E PARÂMETROS AO VIVO
            </div>
            <div>RODAGEM DE TESTE &amp; REGISTRO</div>
          </div>
        </div>
      </div>
    </section>

    <section id="laboratorio" class="band">
      <div class="container">
        <div class="sec-num">03 // Laboratório Didático</div>
        <h2>Calculadora de Reação, Frenagem &amp; Parada</h2>
        <p class="sec-lead">
          Configure a velocidade do veículo, o tempo de reação do condutor e a condição do piso para estimar as distâncias de reação e de frenagem até a parada completa (ferramenta educativa).
        </p>

        <div class="lab-grid">
          <div class="panel">
            <div class="control">
              <label for="speedRange">Velocidade do Veículo (v) <output id="speedOut">80 km/h</output></label>
              <input id="speedRange" type="range" min="20" max="140" step="5" value="80" />
            </div>

            <div class="control">
              <label for="reactRange">Tempo de Reação do Condutor <output id="reactOut">1,0 s</output></label>
              <input id="reactRange" type="range" min="0.5" max="2.0" step="0.1" value="1.0" />
            </div>

            <div class="control">
              <label>Condição do Piso / Desaceleração (a) <output id="surfaceOut">Piso Seco (a ≈ 6,5 m/s²)</output></label>
              <div class="chip-row" id="surfaceChips">
                <button type="button" class="chip active" data-a="6.5" data-label="Piso Seco (a ≈ 6,5 m/s²)">Seco (6,5)</button>
                <button type="button" class="chip" data-a="3.9" data-label="Piso Molhado (a ≈ 3,9 m/s²)">Molhado (3,9)</button>
                <button type="button" class="chip" data-a="2.6" data-label="Terra/Óleo (a ≈ 2,6 m/s²)">Terra/Óleo (2,6)</button>
              </div>
            </div>

            <div class="control">
              <label>Carga do Veículo (fator de frenagem)</label>
              <div class="chip-row" id="loadChips">
                <button type="button" class="chip active" data-factor="1.0">Vazio</button>
                <button type="button" class="chip" data-factor="1.05">1 Passageiro</button>
                <button type="button" class="chip" data-factor="1.15">Lotado</button>
                <button type="button" class="chip" data-factor="1.28">Lotado + Carga</button>
              </div>
            </div>
          </div>

          <div class="speedo-card">
            <div>
              <div style="font-family:var(--font-mono);font-size:0.75rem;color:#b7c0c9;margin-bottom:8px;">
                LEITURA DO VELOCÍMETRO DE FRENAGEM • ESCALA 0–120 m
              </div>
              <div class="total-dist" id="totalDist">60,2 m</div>
              <div class="breakdown">
                <div><small>REAÇÃO</small><strong id="reactDist">22,2 m</strong></div>
                <div><small>FRENAGEM</small><strong id="brakeDist">38,0 m</strong></div>
                <div><small>TOTAL</small><strong id="totalDistSmall">60,2 m</strong></div>
              </div>
            </div>
            <p style="margin:18px 0 0;font-size:0.84rem;color:#d8d2c5;">
              Nota didática: a distância de frenagem cresce com o quadrado da velocidade — duplicar a velocidade quadruplica a distância percorrida até a parada.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section id="protocolo" class="band">
      <div class="container">
        <div class="sec-num">04 // Boas Práticas Operacionais</div>
        <h2>Protocolo de Inspeção Veicular &amp; Operacional</h2>
        <p class="sec-lead">
          Marque cada etapa de verificação antes de colocar um veículo em rota ou liberar a equipe de campo.
        </p>

        <div class="progress-bar-wrap">
          <strong id="checkStatus">Aguardando verificações de campo</strong>
          <div class="progress-track"><div class="progress-fill" id="checkFill"></div></div>
          <span id="checkCount" style="font-family:var(--font-mono);font-size:0.85rem;">0% (0/5)</span>
        </div>

        <div class="checklist" id="checklist">
          <label class="check-item"><input type="checkbox" /><span>Nível de óleo do motor, fluido de freio e líquido de arrefecimento verificados com o veículo frio e em superfície plana.</span></label>
          <label class="check-item"><input type="checkbox" /><span>Pressão dos pneus (incluindo estepe) conforme etiqueta do fabricante e sulco mínimo de 1,6 mm em toda a banda de rodagem.</span></label>
          <label class="check-item"><input type="checkbox" /><span>Ensaio de frenagem e curso do pedal verificados em via segura, sem ruídos, trepidações ou desvios no volante.</span></label>
          <label class="check-item"><input type="checkbox" /><span>Faróis, lanternas, luz de freio e sinalizadores em funcionamento — visibilidade e sinalização em dia.</span></label>
          <label class="check-item"><input type="checkbox" /><span>Registro de quilometragem, abastecimentos e revisões no caderno de bordo ou no aplicativo da frota.</span></label>
        </div>
      </div>
    </section>

    <section id="artigos" class="band">
      <div class="container">
        <div class="sec-num">05 // Artigos Aprofundados</div>
        <h2>Caderno de Manutenção &amp; Segurança Veicular</h2>

        <div class="articles-grid">
          <article class="article-card">
            <div>
              <div class="article-meta">Segurança Ativa • Leitura: 6 min</div>
              <h3>Pressão dos Pneus, Sulco e a Física da Aderência</h3>
              <p style="color:var(--muted);font-size:0.94rem;">
                Como a pressão de inflação e a profundidade do sulco determinam a aderência, a aquaplanagem e a distância de frenagem — e por que a etiqueta do fabricante é o parâmetro certo.
              </p>
            </div>
            <button type="button" class="read-link" data-article="0">Ler Artigo Completo →</button>
          </article>

          <article class="article-card">
            <div>
              <div class="article-meta">Manutenção Aplicada • Leitura: 5 min</div>
              <h3>Intervalo de Óleo e Filtros: o Intervalo Real de Troca</h3>
              <p style="color:var(--muted);font-size:0.94rem;">
                Do tipo de lubrificante ao uso urbano com congestionamento: como definir o intervalo de troca que protege o motor sem desperdício de óleo e filtros.
              </p>
            </div>
            <button type="button" class="read-link" data-article="1">Ler Artigo Completo →</button>
          </article>

          <article class="article-card">
            <div>
              <div class="article-meta">Segurança Operacional • Leitura: 6 min</div>
              <h3>Oficina Segura: Elevadores e NR-12 sem Improviso</h3>
              <p style="color:var(--muted);font-size:0.94rem;">
                Trava mecânica, proteções fixas e rotina de EPI: a rotina que protege mecânicos e eletroeletrônicos na manutenção sob o veículo suspenso.
              </p>
            </div>
            <button type="button" class="read-link" data-article="2">Ler Artigo Completo →</button>
          </article>
        </div>
      </div>
    </section>

    <section id="contato" class="band">
      <div class="container">
        <div class="sec-num">06 // Expediente &amp; Transparência Editorial</div>
        <h2>Entidade Mantenedora da Publicação</h2>
        <p class="sec-lead">
          O portal educativo <strong>veicularconsultorias</strong> mantém foco estritamente informativo e educacional sobre serviços veiculares, manutenção automotiva e consultoria técnica. Não realizamos vendas online, cotações comerciais, emissões de documentos ou intermediações.
        </p>

        <div class="two-col">
          <div class="panel">
            <h3>Canais Diretos de Contato</h3>
            <p><strong>E-mail Institucional:</strong> <a href="mailto:tatiane@arrobainformatica.com.br">tatiane@arrobainformatica.com.br</a></p>
            <p><strong>Telefones:</strong> <a href="tel:+553136175171">(31) 3617-5171</a> • Atendimento telefônico institucional</p>
          </div>
          <div class="panel">
            <h3>Localização &amp; Correspondência</h3>
            <p><strong>Logradouro:</strong> Avenida Brasil, 496</p>
            <p><strong>Bairro / CEP:</strong> Iguaçu — CEP 35162-036</p>
            <p><strong>Município / UF:</strong> Ipatinga — Minas Gerais (MG)</p>
          </div>
        </div>

        <div class="meta-grid">
          <div class="meta-box"><small>PUBLICAÇÃO</small><strong>veicularconsultorias</strong></div>
          <div class="meta-box"><small>ESCOPO</small><strong>Educação Técnica Veicular</strong></div>
          <div class="meta-box"><small>REGIÃO</small><strong>Ipatinga / MG — Brasil</strong></div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="brand" style="margin-bottom:10px;">
            <span>veicularconsultorias</span>
            <span class="edition-tag">Edição 2026</span>
          </div>
          <p style="color:#d8d2c5;font-size:0.9rem;margin:0;">
            Revista digital gratuita de serviços veiculares, manutenção automotiva e consultoria técnica. Conteúdo estritamente educativo, sem comercialização, intermediação ou vínculo governamental.
          </p>
        </div>
        <div>
          <h4>Navegação</h4>
          <ul>
            <li><a href="#manifesto">Manifesto Editorial</a></li>
            <li><a href="#disciplinas">Disciplinas Técnicas</a></li>
            <li><a href="#laboratorio">Calculadora de Frenagem</a></li>
            <li><a href="#protocolo">Protocolo de Inspeção</a></li>
            <li><a href="#artigos">Caderno de Artigos</a></li>
            <li><a href="#contato">Contato &amp; Localização</a></li>
          </ul>
        </div>
        <div>
          <h4>Transparência</h4>
          <ul>
            <li>Aviso Legal &amp; Finalidade Educativa</li>
            <li>Política de Privacidade</li>
            <li>Termos de Uso</li>
            <li>Ipatinga / MG</li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© 2026 veicularconsultorias — Todos os conteúdos são educativos.</span>
        <span>Serviços Veiculares • Manutenção Automotiva • Edição 2026</span>
      </div>
    </div>
  </footer>

  <dialog class="reader-modal" id="readerModal">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px;">
      <span id="modalMeta" style="font-family:var(--font-mono);font-size:0.76rem;color:var(--accent);"></span>
      <button type="button" class="btn btn-secondary" id="closeModal" style="padding:5px 10px;">Fechar ✕</button>
    </div>
    <h3 id="modalTitle" style="margin:0 0 12px;font-family:var(--font-serif);font-size:1.5rem;"></h3>
    <div id="modalBody" style="color:var(--muted);display:grid;gap:10px;"></div>
  </dialog>

  <script>
    const modules = [
      {
        kicker: "MÓDULO 01 // INTERVALOS DE FABRICANTE & LUBRIFICAÇÃO",
        title: "Diagnóstico & Ciclo de Manutenção Preventiva",
        desc: "O ciclo preventivo substitui a correção pela antecipação: itens de desgaste controlado são renovados em intervalos definidos pelo fabricante, antes que a falha comprometa sistemas vizinhos ou a segurança do veículo.",
        points: [
          "Óleo e filtros: o lubrificante perde aditivação com o uso; intervalos típicos entre 5.000 e 15.000 km conforme óleo e uso.",
          "Correias e velas: substituição programada evita ruptura em marcha, dano ao comando de válvulas e falhas de partida.",
          "Diagnóstico por scanner: a leitura de códigos OBD-II antecipa falhas elétricas e de injeção antes dos sintomas."
        ],
        diagram: `<div>INSPEÇÃO • ÓLEO &amp; FILTROS • CORREIAS • IGNIÇÃO • TORQUE</div>
          <div style="padding:14px;border:1px dashed var(--line);background:var(--paper);"><strong>DIAGNÓSTICO — SCANNER OBD-II</strong><br>LEITURA DE CÓDIGOS E PARÂMETROS AO VIVO</div>
          <div>RODAGEM DE TESTE &amp; REGISTRO</div>`
      },
      {
        kicker: "MÓDULO 02 // NBR 16176 — INSPEÇÃO DE SEGURANÇA VEICULAR",
        title: "Freios, Aderência & Distância de Parada",
        desc: "O sistema de freios converte a energia cinética do veículo em calor por atrito: a distância de parada soma o tempo de reação do condutor e a desaceleração real, limitada pela aderência dos pneus ao piso.",
        points: [
          "Pressão hidráulica: o princípio de Pascal distribui a força do pedal às pinças pelo fluido DOT, incompressível e higroscópico.",
          "A distância de frenagem cresce com o quadrado da velocidade: duplicar a velocidade quadruplica a distância.",
          "Pastilhas, discos e fluido: espessura mínima e ponto de ebulição do DOT devem ser verificados a cada revisão."
        ],
        diagram: `<div>CIRCUITO • PINÇAS • CILINDRO MESTRE</div>
          <div style="padding:14px;border:1px dashed var(--line);background:var(--paper);"><strong>P = F / A • PRINCÍPIO DE PASCAL</strong><br>PRESSÃO IGUAL EM TODOS OS PONTOS</div>
          <div>ENSAIO EM ROLOS &amp; VERIFICAÇÃO DOT</div>`
      },
      {
        kicker: "MÓDULO 03 // GEOMETRIA — ALINHAMENTO & BALANCEAMENTO",
        title: "Suspensão, Direção & Geometria das Rodas",
        desc: "A geometria define como cada pneu toca o solo: ângulos fora de especificação causam desgaste irregular, direção pesada ou instável e aumento do consumo de combustível.",
        points: [
          "Camber (cambagem): inclinação vertical da roda vista de frente; desgaste em uma só borda revela o desajuste.",
          "Convergência (toe): diferença entre as bordas dianteiras do pneu; errada, \"arrasta\" os pneus em linha reta.",
          "Balanceamento e amortecedores: vibração no volante e \"galope\" após lombadas indicam revisão imediata."
        ],
        diagram: `<div>RODA — VISTA FRONTAL • CAMBER • CASTER</div>
          <div style="padding:14px;border:1px dashed var(--line);background:var(--paper);"><strong>CONVERGÊNCIA (TOE) • 0° ± 10'</strong><br>ALINHAMENTO &amp; GEOMETRIA EM ELEVADOR</div>
          <div>BALANCEAMENTO DINÂMICO</div>`
      },
      {
        kicker: "MÓDULO 04 // NR-12 — MÁQUINAS & EQUIPAMENTOS NA OFICINA",
        title: "Segurança em Oficinas: Elevadores, EPIs e NR-12",
        desc: "Elevadores de coluna, prensas e ferramentas rotativas são máquinas e equipamentos sujeitos à NR-12: proteções fixas, trava mecânica e procedimento escrito valem mais do que a atenção do operador.",
        points: [
          "Trava mecânica do elevador acionada antes de qualquer trabalho sob o veículo suspenso.",
          "EPI conforme a tarefa: óculos, luvas nitrílicas e proteção auditiva — incluída a proteção contra respingos.",
          "Exaustão de gases e coleta de fluidos em funcionamento — sem improvisos com mangueiras e baldes abertos."
        ],
        diagram: `<div>ELEVADOR DE COLUNAS — VISTA LATERAL</div>
          <div style="padding:14px;border:1px dashed var(--line);background:var(--paper);"><strong>! NR-12 PROTEÇÕES FIXAS</strong><br>TRAVA MECÂNICA ENGATADA</div>
          <div>EPIs • EXAUSTÃO DE GASES ATIVA</div>`
      }
    ];

    const tabBtns = document.querySelectorAll(".tab-btn");
    tabBtns.forEach(btn => {
      btn.addEventListener("click", () => {
        tabBtns.forEach(b => { b.classList.remove("active"); b.setAttribute("aria-selected", "false"); });
        btn.classList.add("active");
        btn.setAttribute("aria-selected", "true");
        const m = modules[Number(btn.dataset.mod)];
        document.getElementById("mod-kicker").textContent = m.kicker;
        document.getElementById("mod-title").textContent = m.title;
        document.getElementById("mod-desc").textContent = m.desc;
        document.getElementById("mod-points").innerHTML = m.points.map(p => <li>${p}</li>).join("");
        document.getElementById("mod-diagram").innerHTML = m.diagram;
      });
    });

    // Calculadora de frenagem
    const speedRange = document.getElementById("speedRange");
    const reactRange = document.getElementById("reactRange");
    let surfaceA = 6.5;
    let surfaceLabel = "Piso Seco (a ≈ 6,5 m/s²)";
    let loadFactor = 1.0;

    function updateCalc() {
      const vKmh = Number(speedRange.value);
      const vMs = vKmh / 3.6;
      const t = Number(reactRange.value);
      const dReact = vMs * t;
      const dBrake = ((vMs * vMs) / (2 * surfaceA)) * loadFactor;
      const dTotal = dReact + dBrake;

      document.getElementById("speedOut").textContent = ${vKmh} km/h;
      document.getElementById("reactOut").textContent = ${t.toFixed(1).replace(".", ",")} s;
      document.getElementById("surfaceOut").textContent = surfaceLabel;
      document.getElementById("reactDist").textContent = ${dReact.toFixed(1).replace(".", ",")} m;
      document.getElementById("brakeDist").textContent = ${dBrake.toFixed(1).replace(".", ",")} m;
      document.getElementById("totalDist").textContent = ${dTotal.toFixed(1).replace(".", ",")} m;
      document.getElementById("totalDistSmall").textContent = ${dTotal.toFixed(1).replace(".", ",")} m;
    }

    speedRange.addEventListener("input", updateCalc);
    reactRange.addEventListener("input", updateCalc);

    document.querySelectorAll("#surfaceChips .chip").forEach(chip => {
      chip.addEventListener("click", () => {
        document.querySelectorAll("#surfaceChips .chip").forEach(c => c.classList.remove("active"));
        chip.classList.add("active");
        surfaceA = Number(chip.dataset.a);
        surfaceLabel = chip.dataset.label;
        updateCalc();
      });
    });

    document.querySelectorAll("#loadChips .chip").forEach(chip => {
      chip.addEventListener("click", () => {
        document.querySelectorAll("#loadChips .chip").forEach(c => c.classList.remove("active"));
        chip.classList.add("active");
        loadFactor = Number(chip.dataset.factor);
        updateCalc();
      });
    });

    updateCalc();

    // Checklist
    const checks = document.querySelectorAll('#checklist input[type="checkbox"]');
    function updateChecklist() {
      const done = [...checks].filter(c => c.checked).length;
      const total = checks.length;
      const pct = Math.round((done / total) * 100);
      document.getElementById("checkFill").style.width = ${pct}%;
      document.getElementById("checkCount").textContent = ${pct}% (${done}/${total});
      document.getElementById("checkStatus").textContent =
        done === 0 ? "Aguardando verificações de campo" :
        done === total ? "Protocolo concluído — pronto para liberação" :
        "Inspeção em andamento";
    }
    checks.forEach(c => c.addEventListener("change", updateChecklist));

    // Artigos
    const articles = [
      {
        meta: "Segurança Ativa • Leitura: 6 min",
        title: "Pressão dos Pneus, Sulco e a Física da Aderência",
        body: [
          "A pressão de inflação deve ser aferida sempre com os pneus frios, seguindo a etiqueta afixada pelo fabricante do veículo.",
          "Sulcos abaixo de 1,6 mm reduzem drasticamente a drenagem de água e elevam o risco de aquaplanagem mesmo em velocidades moderadas."
        ]
      },
      {
        meta: "Manutenção Aplicada • Leitura: 5 min",
        title: "Intervalo de Óleo e Filtros: o Intervalo Real de Troca",
        body: [
          "Trajetos curtos com partidas a frio e trânsito intenso aceleram a contaminação e a perda de viscosidade do lubrificante.",
          "Respeitar o prazo por quilometragem ou tempo (o que ocorrer primeiro) preserva bronzinas, turbina e comando de válvulas."
        ]
      },
      {
        meta: "Segurança Operacional • Leitura: 6 min",
        title: "Oficina Segura: Elevadores e NR-12 sem Improviso",
        body: [
          "Nunca permaneça sob o veículo sem o engate completo das travas mecânicas e o calçamento adequado dos braços.",
          "EPIs específicos, ventilação/exaustão de gases e descarte correto de fluidos fazem parte do padrão técnico da oficina."
        ]
      }
    ];

    const modal = document.getElementById("readerModal");
    document.querySelectorAll(".read-link").forEach(btn => {
      btn.addEventListener("click", () => {
        const art = articles[Number(btn.dataset.article)];
        document.getElementById("modalMeta").textContent = art.meta;
        document.getElementById("modalTitle").textContent = art.title;
        document.getElementById("modalBody").innerHTML = art.body.map(p => <p style="margin:0;">${p}</p>).join("");
        modal.showModal();
      });
    });
    document.getElementById("closeModal").addEventListener("click", () => modal.close());
  </script>
</body>
</html>
