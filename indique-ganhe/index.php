<?php require __DIR__ . '/../inc/captcha.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Indique e Ganhe | Grupo Meirelles</title>
<meta name="description" content="Indique servidores públicos e colaboradores CLT para o consignado do Grupo Meirelles e receba R$ 150 via PIX por cada contrato pago. Sem limite de indicações.">
<link rel="icon" href="https://grupomeirelles.com.br/img/favicon.webp" type="image/webp">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    /* Paleta oficial grupomeirelles.com.br */
    --bg: #f5f6fa;
    --superficie: #ffffff;
    --superficie-2: #eef0f5;
    --secao-clara: #e4ebf7;
    --escuro: #0d0f19;
    --acento: #1d3557;
    --acento-600: #27497c;
    --acento-400: #456599;
    --acento-200: #bcd0ec;
    --acento-100: #dbe6f6;
    --texto: #161826;
    --texto-2: #3d4152;
    --texto-3: #5b6072;
    --linha: rgba(22, 24, 38, .14);
    /* Azul de destaque */
    --destaque: #7ca3d8;
    --destaque-claro: #b9cfec;
    --erro: #c0392b;
    --r-sm: 4px; --r-md: 8px; --r-lg: 14px;
    --largura: 1180px;
    --pad-x: 20px; /* respiro lateral, igual à página principal */
    --poppins: "Poppins", sans-serif;
  }
  @media (min-width: 900px) { :root { --pad-x: 48px; } }
  @media (min-width: 1440px) { :root { --largura: 1280px; } }
  * { box-sizing: border-box; }
  html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }
  @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
  img, video, svg { max-width: 100%; }
  body {
    margin: 0; background: var(--bg); color: var(--texto);
    font: 400 15px/1.55 Inter, system-ui, -apple-system, sans-serif;
    -webkit-font-smoothing: antialiased;
    overflow-x: clip; /* nada passa da largura da tela (clip não quebra o position: sticky) */
    text-wrap: pretty;
  }
  h1, h2, h3 { font-family: var(--poppins); font-weight: 600; line-height: 1.12; letter-spacing: -.02em; margin: 0 0 14px; text-wrap: balance; overflow-wrap: break-word; }
  h2 { font-size: clamp(26px, 4vw, 36px); color: var(--acento); }
  h3 { font-size: 18px; }
  p { margin: 0 0 12px; }
  a { color: var(--acento-600); }
  .container { max-width: calc(var(--largura) + 2 * var(--pad-x)); margin: 0 auto; padding: 0 var(--pad-x); }
  section { padding: 88px 0; }
  .eyebrow {
    display: inline-block; font: 600 11px Inter, sans-serif; letter-spacing: .14em; text-transform: uppercase;
    color: var(--destaque); margin-bottom: 10px;
  }
  .centro { text-align: center; }
  .lead { font-size: 16px; color: var(--texto-2); max-width: 640px; }
  .centro .lead { margin: 0 auto 40px; }

  /* Botões */
  .btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 52px; padding: 0 28px; border: 1px solid transparent; border-radius: var(--r-md);
    font: 600 15px Inter, sans-serif; cursor: pointer; text-decoration: none;
    transition: background-color .15s, color .15s, transform .15s, box-shadow .15s;
  }
  .btn--destaque { background: var(--destaque); color: var(--escuro); box-shadow: 0 8px 24px rgba(124,163,216,.35); }
  .btn--destaque:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(124,163,216,.45); }
  .btn--primario { background: var(--acento); color: #fff; }
  .btn--primario:hover { background: var(--acento-600); }
  .btn--vazado { border-color: rgba(255,255,255,.35); color: #fff; background: transparent; }
  .btn--vazado:hover { background: rgba(255,255,255,.1); }

  /* Topo */
  header {
    position: sticky; top: 0; z-index: 50; background: rgba(13,15,25,.92);
    backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,.08);
  }
  .topo { display: flex; align-items: center; justify-content: space-between; height: 76px; gap: 16px; }
  .topo img { height: 42px; display: block; }
  .topo nav { display: flex; align-items: center; gap: 28px; }
  .topo nav a { color: rgba(255,255,255,.85); text-decoration: none; font-weight: 500; font-size: 15px; }
  .topo nav a:hover { color: var(--destaque-claro); }
  .topo nav .btn { min-height: 42px; padding: 0 18px; font-size: 14px; color: var(--escuro); }

  /* Hero */
  .hero { position: relative; overflow: hidden; color: #fff; padding: 88px 0 96px; background: var(--escuro); }
  .hero-grid { position: relative; z-index: 2; display: grid; grid-template-columns: 1.15fr .85fr; gap: 56px; align-items: center; }
  .selo {
    display: inline-block; margin-bottom: 22px; padding: 6px 12px; border: 1px solid rgba(124,163,216,.55); border-radius: var(--r-sm);
    color: var(--destaque); font: 600 12px Inter, sans-serif; letter-spacing: .1em; text-transform: uppercase;
  }
  .hero h1 { font-size: clamp(34px, 6vw, 56px); font-weight: 700; line-height: 1.05; letter-spacing: -.03em; }
  .hero h1 span { color: var(--destaque); }
  .hero p { font-size: 18px; color: rgba(255,255,255,.85); max-width: 520px; margin-bottom: 32px; }
  .hero-ctas { display: flex; flex-wrap: wrap; gap: 14px; }
  .cartao-premio { text-align: center; justify-self: center; width: 100%; max-width: 400px; }
  .cartao-premio small { display: block; font-size: 16px; color: rgba(255,255,255,.8); }
  .valor {
    font-family: var(--poppins); font-weight: 700; font-size: clamp(72px, 10vw, 112px); line-height: 1; letter-spacing: -.04em;
    color: #fff; margin: 14px 0 10px;
  }
  .valor sup { color: var(--destaque); }
  .valor sup { font-size: .3em; vertical-align: top; position: relative; top: .55em; margin-right: 6px; letter-spacing: 0; }
  .cartao-premio .linha-pix {
    display: inline-block; padding: 6px 14px; border-radius: 999px; background: var(--destaque);
    font: 600 15px var(--poppins); color: var(--escuro);
  }
  .cartao-premio hr { border: 0; border-top: 1px solid rgba(255,255,255,.18); margin: 28px 0 22px; }
  .mini-stats { display: flex; flex-wrap: wrap; justify-content: center; gap: 16px 40px; }
  .mini-stats b { display: block; font-family: var(--poppins); font-weight: 600; font-size: 20px; color: var(--destaque-claro); }
  .mini-stats span { font-size: 13px; color: rgba(255,255,255,.7); }

  /* Vídeo de fundo do topo + camada azul em degradê */
  .hero-fundo { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; }
  .hero::before {
    content: ""; position: absolute; inset: 0; z-index: 1;
    background: linear-gradient(160deg, rgba(22,44,78,.88) 0%, rgba(10,16,32,.94) 100%);
  }
  @media (prefers-reduced-motion: reduce) { .hero-fundo { display: none; } }

  /* Passos */
  .passos { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; counter-reset: passo; }
  .passo {
    background: var(--superficie); border: 1px solid var(--linha); border-radius: var(--r-lg);
    padding: 30px 24px; position: relative;
  }
  .passo::before {
    counter-increment: passo; content: counter(passo);
    display: grid; place-items: center; width: 46px; height: 46px; border-radius: 50%;
    background: var(--acento); color: var(--destaque-claro); font: 700 20px var(--poppins); margin-bottom: 18px;
  }
  .passo h3 { color: var(--acento); font-size: 18px; }
  .passo p { color: var(--texto-3); font-size: 14px; margin: 0; }

  /* Ganhos */
  .ganhos { background: var(--secao-clara); }
  .ganhos-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
  .ganho { background: var(--superficie); border-radius: var(--r-lg); padding: 32px 28px; border-top: 4px solid var(--destaque); }
  .ganho .ico { width: 52px; height: 52px; border-radius: 12px; background: var(--acento-100); display: grid; place-items: center; margin-bottom: 18px; }
  .ganho .ico svg { width: 26px; height: 26px; stroke: var(--acento); }
  .ganho h3 { color: var(--acento); }
  .ganho p { color: var(--texto-2); font-size: 14px; margin: 0; }
  .ganho strong { color: var(--acento); }

  /* Quem indicar */
  .publico-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; max-width: 960px; margin: 0 auto; }
  .publico {
    border-radius: 20px; padding: 40px 36px; color: #fff; position: relative; overflow: hidden;
    background: linear-gradient(160deg, var(--acento) 0%, var(--escuro) 100%);
  }
  .publico::after {
    content: ""; position: absolute; right: -60px; top: -60px; width: 200px; height: 200px; border-radius: 50%;
    background: radial-gradient(circle, rgba(124,163,216,.35), transparent 70%);
  }
  .publico .ico { width: 64px; height: 64px; border-radius: 16px; background: var(--destaque); display: grid; place-items: center; margin-bottom: 22px; }
  .publico .ico svg { width: 32px; height: 32px; stroke: var(--escuro); }
  .publico h3 { font-size: 22px; color: #fff; }
  .publico p { color: rgba(255,255,255,.85); font-size: 15px; }
  .publico ul { list-style: none; padding: 0; margin: 18px 0 0; }
  .publico li { display: flex; gap: 10px; padding: 6px 0; color: rgba(255,255,255,.92); font-size: 14px; }
  .publico li::before { content: "✓"; color: var(--destaque-claro); font-weight: 700; }

  /* Formulário */
  .form-secao { background: var(--escuro); color: #fff; }
  .form-secao h2 { color: #fff; }
  .form-secao .lead { color: rgba(255,255,255,.8); }
  .form-wrap { display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); gap: 56px; align-items: start; }
  .form-lado ul { list-style: none; padding: 0; margin: 28px 0 0; }
  .form-lado li { display: flex; gap: 14px; margin-bottom: 18px; color: rgba(255,255,255,.85); }
  .form-lado li b { color: var(--destaque-claro); display: block; }
  .form-lado .bolinha { flex: 0 0 34px; height: 34px; border-radius: 50%; background: rgba(124,163,216,.12); display: grid; place-items: center; color: var(--destaque-claro); font-weight: 700; }
  form { background: var(--superficie); color: var(--texto); border-radius: 20px; padding: 36px; box-shadow: 0 30px 60px rgba(0,0,0,.35); }
  fieldset { border: 0; padding: 0; margin: 0 0 26px; }
  legend { font: 600 16px var(--poppins); color: var(--acento); margin-bottom: 14px; display: flex; align-items: center; gap: 10px; }
  legend .tag { font: 600 11px Inter; letter-spacing: .08em; text-transform: uppercase; background: var(--acento-100); color: var(--acento); padding: 4px 8px; border-radius: 4px; }
  .campos { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
  .campo { display: flex; flex-direction: column; gap: 6px; }
  .campo.cheio { grid-column: 1 / -1; }
  label { font: 600 11px Inter, sans-serif; letter-spacing: .12em; text-transform: uppercase; color: var(--texto-3); }
  .tipo, .aceite { letter-spacing: normal; text-transform: none; }
  .tipo span { font-size: 15px; }
  input, select {
    font: 400 15px Inter, sans-serif; height: 48px; padding: 0 14px; border: 1px solid var(--linha);
    border-radius: var(--r-md); background: var(--bg); color: var(--texto); width: 100%;
  }
  input:focus, select:focus { outline: 2px solid var(--acento-400); outline-offset: 1px; background: #fff; }
  .invalido { border-color: var(--erro); background: #fdeceb; }
  .tipos { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; grid-column: 1 / -1; }
  .tipo { position: relative; }
  /* Rádio escondido: sem o tamanho fixo ele herdava width: 100% dos campos e criava rolagem horizontal */
  .tipo input { position: absolute; top: 0; left: 0; width: 1px; height: 1px; margin: 0; opacity: 0; pointer-events: none; }
  .tipo span {
    display: flex; align-items: center; gap: 10px; height: 56px; padding: 0 16px; border: 1.5px solid var(--linha);
    border-radius: var(--r-md); cursor: pointer; font-weight: 600; color: var(--texto-2); transition: all .15s; line-height: 1.2;
  }
  .tipo span::before { content: ""; width: 18px; height: 18px; border-radius: 50%; border: 2px solid var(--acento-200); flex: 0 0 18px; }
  .tipo input:checked + span { border-color: var(--acento); background: var(--acento-100); color: var(--acento); }
  .tipo input:checked + span::before { border: 5px solid var(--acento); }
  .tipo input:focus-visible + span { outline: 2px solid var(--acento-400); }
  .aceite { display: flex; gap: 10px; align-items: flex-start; font-weight: 400; font-size: 12px; line-height: 1.5; color: var(--texto-3); margin-bottom: 20px; }
  .aceite input { width: 18px; height: 18px; margin-top: 2px; flex: 0 0 18px; }
  form .btn { width: 100%; }
  .erro-msg { color: var(--erro); font-size: 14px; margin-top: 10px; display: none; }
  .sucesso { display: none; text-align: center; padding: 20px 0; }
  .sucesso .check { width: 72px; height: 72px; border-radius: 50%; background: var(--destaque); display: grid; place-items: center; margin: 0 auto 18px; font-size: 34px; color: var(--escuro); }
  .sucesso h3 { color: var(--acento); font-size: 24px; }

  /* FAQ */
  .faq { max-width: 820px; margin: 0 auto; }
  details { background: var(--superficie); border: 1px solid var(--linha); border-radius: var(--r-lg); margin-bottom: 12px; }
  summary {
    cursor: pointer; list-style: none; padding: 20px 24px; min-height: 48px; font: 500 17px Inter, sans-serif; color: var(--acento);
    display: flex; justify-content: space-between; align-items: center; gap: 16px;
  }
  summary::-webkit-details-marker { display: none; }
  summary::after { content: "+"; font-size: 24px; color: var(--destaque); transition: transform .2s; }
  details[open] summary::after { transform: rotate(45deg); }
  details p { padding: 0 24px 20px; margin: 0; font-size: 15px; line-height: 1.6; color: var(--texto-2); }

  /* Regulamento */
  .regras { background: var(--superficie-2); }
  .regras ol { max-width: 820px; margin: 0 auto; padding-left: 22px; color: var(--texto-2); font-size: 15px; }
  .regras li { margin-bottom: 10px; }
  .regras li::marker { color: var(--destaque); font-weight: 700; }

  /* CTA final */
  .cta-final { background: linear-gradient(160deg, var(--acento) 0%, var(--escuro) 100%); color: #fff; text-align: center; padding: 72px 0; }
  .cta-final h2 { color: #fff; font-size: clamp(26px, 4vw, 32px); line-height: 1.15; }
  .cta-final .btn { min-height: 52px; font-size: 16px; }
  .cta-final p { color: rgba(255,255,255,.85); margin-bottom: 28px; }

  /* Rodapé */
  footer { background: var(--escuro); color: rgba(255,255,255,.7); padding: 48px 0 32px; font-size: 13px; }
  .rodape { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 28px; align-items: flex-start; }
  .rodape img { height: 46px; }
  .rodape a { color: rgba(255,255,255,.85); text-decoration: none; }
  .rodape a:hover { color: var(--destaque-claro); }
  .rodape .links { display: flex; flex-direction: column; gap: 6px; }
  .legal { border-top: 1px solid rgba(255,255,255,.1); margin-top: 32px; padding-top: 20px; font-size: 12px; line-height: 1.6; color: rgba(255,255,255,.55); }

  /* Logo no hero */
  .hero-logo { display: block; width: fit-content; margin-bottom: 28px; }
  .hero-logo img { height: 38px; display: block; }


  /* Botão fixo no rodapé (só em telas menores, como na página principal) */
  .barra-fixa {
    display: none; position: fixed; z-index: 55;
    left: calc(12px + env(safe-area-inset-left)); right: calc(82px + env(safe-area-inset-right));
    bottom: calc(12px + env(safe-area-inset-bottom));
    transition: transform .25s ease, opacity .25s ease;
  }
  .barra-fixa .btn { width: 100%; min-height: 52px; padding: 0 20px; font-size: 15px; box-shadow: 0 10px 26px rgba(13,15,25,.28); }
  .barra-fixa.oculta { transform: translateY(140%); opacity: 0; pointer-events: none; }
  @media (prefers-reduced-motion: reduce) { .barra-fixa { transition: none; } }

  /* WhatsApp flutuante */
  .wpp {
    position: fixed; z-index: 60; width: 58px; height: 58px; border-radius: 50%; background: #25d366;
    right: calc(20px + env(safe-area-inset-right)); bottom: calc(20px + env(safe-area-inset-bottom));
    display: grid; place-items: center; box-shadow: 0 8px 24px rgba(0,0,0,.25);
  }
  .wpp svg { width: 30px; height: 30px; fill: #fff; }

  /* Telas grandes */
  @media (min-width: 1440px) {
    section { padding: 104px 0; }
    .hero { padding: 112px 0 120px; }
    .hero-grid { gap: 80px; }
    .form-wrap { gap: 80px; }
  }

  /* Tablets e notebooks pequenos */
  @media (max-width: 1100px) {
    .passos { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 960px) {
    .hero-grid, .form-wrap { grid-template-columns: minmax(0, 1fr); gap: 48px; }
    .hero-grid > div:first-child { max-width: 640px; }
    .cartao-premio { max-width: 520px; }
    .form-lado { max-width: 640px; }
    .ganhos-grid { grid-template-columns: minmax(0, 1fr); max-width: 640px; margin: 0 auto; }
    .ganho { display: grid; grid-template-columns: 52px minmax(0, 1fr); column-gap: 20px; align-items: start; }
    .ganho .ico { grid-row: span 2; margin-bottom: 0; }
  }
  @media (max-width: 899px) {
    .barra-fixa { display: block; }
    .wpp { width: 52px; height: 52px; right: calc(12px + env(safe-area-inset-right)); bottom: calc(12px + env(safe-area-inset-bottom)); }
    .wpp svg { width: 28px; height: 28px; }
    /* espaço para a barra fixa não cobrir o fim da página */
    footer { padding-bottom: calc(96px + env(safe-area-inset-bottom)); }
  }

  /* Celulares */
  @media (max-width: 640px) {
    section { padding: 64px 0; }
    .hero { padding: 48px 0 64px; }
    .hero-logo img { height: 32px; }
    .hero p { font-size: 16px; }
    .passos, .publico-grid, .campos, .tipos { grid-template-columns: minmax(0, 1fr); }
    .passo { padding: 24px 20px; }
    .publico { padding: 32px 24px; border-radius: 16px; }
    .ganho { padding: 26px 22px; }
    form { padding: 24px 20px; border-radius: 16px; }
    /* 16px evita o zoom automático do iPhone ao tocar nos campos */
    input, select { font-size: 16px; }
    .hero-ctas .btn { width: 100%; }
    .centro .lead { margin-bottom: 32px; }
    summary { padding: 18px 20px; font-size: 16px; }
    details p { padding: 0 20px 18px; }
    .rodape { flex-direction: column; gap: 20px; }
    .rodape img { height: 38px; }
  }
  @media (max-width: 380px) {
    .ganho { grid-template-columns: minmax(0, 1fr); }
    .ganho .ico { grid-row: auto; margin-bottom: 16px; }
    .cartao-premio .mini-stats { gap: 16px 24px; }
    .publico { padding: 28px 20px; }
    form { padding: 20px 16px; }
  }
</style>
</head>
<body>

<!-- HERO -->
<section class="hero">
  <video class="hero-fundo" src="bg-indique-ganhe.mp4" autoplay muted loop playsinline preload="auto" aria-hidden="true"></video>
  <div class="container hero-grid">
    <div>
      <a href="https://grupomeirelles.com.br/" class="hero-logo" aria-label="Grupo Meirelles"><img src="https://grupomeirelles.com.br/img/grupo_meirelles_logo.svg" alt="Grupo Meirelles"></a>
      <div class="selo">Programa Indique e Ganhe</div>
      <h1>Indicou, contratou,<br><span>ganhou.</span></h1>
      <p>Indique servidores públicos e colaboradores CLT para o consignado do Grupo Meirelles e receba uma bonificação via PIX por cada contrato pago.</p>
      <div class="hero-ctas">
        <a href="#indicar" class="btn btn--destaque">Quero indicar agora</a>
        <a href="#como-funciona" class="btn btn--vazado">Como funciona?</a>
      </div>
    </div>
    <div class="cartao-premio">
      <small>Por cada contrato pago, você recebe</small>
      <div class="valor"><sup>R$</sup>150</div>
      <div class="linha-pix">no PIX</div>
      <hr>
      <div class="mini-stats">
        <div><b>Sem limite</b><span>de indicações</span></div>
        <div><b>R$ 0</b><span>de custo pro indicado</span></div>
      </div>
    </div>
  </div>
</section>

<!-- COMO FUNCIONA -->
<section id="como-funciona">
  <div class="container">
    <div class="centro">
      <span class="eyebrow">Como funciona</span>
      <h2>Quatro passos. Simples assim.</h2>
      <p class="lead">Você indica, a gente cuida de todo o atendimento e você recebe quando o contrato é pago.</p>
    </div>
    <div class="passos">
      <div class="passo"><h3>Preencha seus dados</h3><p>Informe seu nome, CPF, WhatsApp e a chave PIX onde quer receber.</p></div>
      <div class="passo"><h3>Indique quem precisa</h3><p>Envie o nome e o WhatsApp de um servidor público ou colaborador CLT.</p></div>
      <div class="passo"><h3>Nós atendemos</h3><p>Nosso time entra em contato, simula e apresenta a melhor oferta ao seu indicado.</p></div>
      <div class="passo"><h3>Você recebe</h3><p>Contrato pago? Sua bonificação cai direto no seu PIX.</p></div>
    </div>
  </div>
</section>

<!-- GANHOS -->
<section class="ganhos">
  <div class="container">
    <div class="centro">
      <span class="eyebrow">Sua recompensa</span>
      <h2>Quanto mais você indica, mais você ganha</h2>
      <p class="lead">Transforme sua rede de contatos em renda extra todo mês.</p>
    </div>
    <div class="ganhos-grid">
      <div class="ganho">
        <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M15 9.5c-.5-1-1.6-1.5-3-1.5-1.7 0-3 .9-3 2s1.3 1.7 3 2 3 .9 3 2-1.3 2-3 2c-1.4 0-2.5-.5-3-1.5M12 6v2M12 16v2"/></svg></div>
        <h3>Quanto vou receber?</h3>
        <p><strong>R$ 150,00</strong> por cada contrato formalizado e pago a partir da sua indicação.</p>
      </div>
      <div class="ganho">
        <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg></div>
        <h3>Como vou receber?</h3>
        <p>Via <strong>PIX</strong>, direto na chave que você cadastrar, após o crédito ser liberado ao seu indicado.</p>
      </div>
      <div class="ganho">
        <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18.2 9.8a4 4 0 1 1 0 4.4L12 9.8a4 4 0 1 0 0 4.4"/></svg></div>
        <h3>Até quanto posso ganhar?</h3>
        <p><strong>Não há limite.</strong> Indique quantas pessoas quiser: cada contrato pago é uma nova bonificação.</p>
      </div>
    </div>
  </div>
</section>

<!-- QUEM INDICAR -->
<section id="quem-indicar">
  <div class="container">
    <div class="centro">
      <span class="eyebrow">Quem devo indicar?</span>
      <h2>Pense em quem pode economizar com o consignado</h2>
      <p class="lead">O programa é válido para indicações destes dois públicos:</p>
    </div>
    <div class="publico-grid">
      <div class="publico">
        <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V10M19 21V10M9 21v-7M15 21v-7M2 10l10-6 10 6"/></svg></div>
        <h3>Servidores Públicos</h3>
        <p>Colegas que atuam no serviço público e querem crédito com as menores taxas do mercado.</p>
        <ul>
          <li>Servidores federais e estaduais</li>
          <li>Militares das Forças Armadas e forças auxiliares</li>
          <li>Compra de dívida, portabilidade e refinanciamento</li>
        </ul>
      </div>
      <div class="publico">
        <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/></svg></div>
        <h3>Colaborador CLT</h3>
        <p>Trabalhadores com carteira assinada que podem usar o novo Consignado CLT, com desconto em folha.</p>
        <ul>
          <li>Funcionários de empresas privadas</li>
          <li>Empregados domésticos com carteira assinada</li>
          <li>Troca de dívidas caras por parcelas menores</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- FORMULÁRIO -->
<section class="form-secao" id="indicar">
  <div class="container form-wrap">
    <div class="form-lado">
      <span class="eyebrow">Faça sua indicação</span>
      <h2>Envie sua indicação e comece a ganhar</h2>
      <p class="lead">Leva menos de um minuto. Depois, é com a gente.</p>
      <ul>
        <li><span class="bolinha">1</span><div><b>Atendimento humano</b>Nosso time fala com seu indicado com todo cuidado e sem pressão.</div></li>
        <li><span class="bolinha">2</span><div><b>Sem custo para ninguém</b>Seu indicado tem as mesmas condições e taxas. A bonificação é por nossa conta.</div></li>
        <li><span class="bolinha">3</span><div><b>Acompanhamento</b>Você recebe atualizações sobre o andamento das suas indicações.</div></li>
      </ul>
    </div>

    <form id="form-indicacao" novalidate>
      <div id="form-corpo">
        <fieldset>
          <legend><span class="tag">Você</span> Seus dados</legend>
          <div class="campos">
            <div class="campo cheio"><label for="ind-nome">Nome completo</label><input id="ind-nome" name="ind_nome" autocomplete="name" required></div>
            <div class="campo"><label for="ind-cpf">CPF</label><input id="ind-cpf" name="ind_cpf" inputmode="numeric" placeholder="000.000.000-00" required data-mask="cpf"></div>
            <div class="campo"><label for="ind-tel">WhatsApp</label><input id="ind-tel" name="ind_tel" inputmode="tel" placeholder="(00) 00000-0000" autocomplete="tel" required data-mask="tel"></div>
            <div class="campo cheio"><label for="ind-pix">Chave PIX para receber</label><input id="ind-pix" name="ind_pix" placeholder="CPF, e-mail, celular ou chave aleatória" required></div>
          </div>
        </fieldset>

        <fieldset>
          <legend><span class="tag">Indicado</span> Quem você está indicando</legend>
          <div class="campos">
            <div class="tipos" role="radiogroup" aria-label="Perfil do indicado">
              <label class="tipo"><input type="radio" name="tipo" value="Servidor Público" required><span>Servidor Público</span></label>
              <label class="tipo"><input type="radio" name="tipo" value="Colaborador CLT"><span>Colaborador CLT</span></label>
            </div>
            <div class="campo cheio"><label for="indicado-nome">Nome do indicado</label><input id="indicado-nome" name="indicado_nome" required></div>
            <div class="campo cheio"><label for="indicado-tel">WhatsApp do indicado</label><input id="indicado-tel" name="indicado_tel" inputmode="tel" placeholder="(00) 00000-0000" required data-mask="tel"></div>
          </div>
        </fieldset>

        <label class="aceite"><input type="checkbox" id="aceite" required>
          <span>Declaro que li e aceito o <a href="#regulamento">regulamento</a> e que o indicado autorizou o compartilhamento do seu contato com o Grupo Meirelles, conforme a <a href="https://grupomeirelles.com.br/politica-de-privacidade/" target="_blank" rel="noopener">Política de Privacidade</a>.</span>
        </label>

        <?= captchaWidget() ?>

        <button type="submit" class="btn btn--primario">Enviar indicação</button>
        <p class="erro-msg" id="erro-msg">Confira os campos destacados e tente novamente.</p>
      </div>

      <div class="sucesso" id="sucesso">
        <div class="check">✓</div>
        <h3>Indicação enviada!</h3>
        <p>Obrigado por indicar o Grupo Meirelles. Nosso time vai entrar em contato com seu indicado em breve.</p>
        <button type="button" class="btn btn--primario" id="nova-indicacao">Indicar outra pessoa</button>
      </div>
    </form>
  </div>
</section>

<!-- FAQ -->
<section id="duvidas">
  <div class="container">
    <div class="centro">
      <span class="eyebrow">Dúvidas</span>
      <h2>Perguntas frequentes</h2>
      <p class="lead">Tudo o que você precisa saber antes de indicar.</p>
    </div>
    <div class="faq">
      <details><summary>Quem eu posso indicar?</summary><p>Servidores públicos federais e estaduais e colaboradores CLT, com carteira assinada, que tenham interesse em crédito consignado. Servidores municipais não participam do programa.</p></details>      <details><summary>Preciso ser cliente do Grupo Meirelles para participar?</summary><p>Não. Qualquer pessoa maior de 18 anos com CPF e chave PIX válidos pode indicar.</p></details>
      <details><summary>Quando eu recebo minha bonificação?</summary><p>Após o contrato do seu indicado ser formalizado e o crédito ser liberado na conta dele. O pagamento é feito via PIX na chave que você cadastrou.</p></details>
      <details><summary>Existe limite de indicações?</summary><p>Não. Você pode indicar quantas pessoas quiser. Cada contrato pago gera uma nova bonificação.</p></details>
      <details><summary>Meu indicado paga algo a mais por isso?</summary><p>Não. Ele recebe as mesmas taxas e condições de qualquer cliente. A bonificação é custeada integralmente pelo Grupo Meirelles.</p></details>
      <details><summary>Como acompanho minhas indicações?</summary><p>Pelo nosso WhatsApp. Nosso time informa se a indicação está em atendimento, em análise, aprovada ou paga.</p></details>
      <details><summary>E se a mesma pessoa for indicada por mais de um participante?</summary><p>Vale a primeira indicação registrada. Por isso, quanto antes você indicar, melhor.</p></details>
    </div>
  </div>
</section>

<!-- REGULAMENTO -->
<section class="regras" id="regulamento">
  <div class="container">
    <div class="centro">
      <span class="eyebrow">Regulamento</span>
      <h2>Regras do programa</h2>
      <p class="lead">Resumo das condições do Indique e Ganhe Grupo Meirelles.</p>
    </div>
    <ol>
      <li>Podem participar como indicadores pessoas físicas maiores de 18 anos, com CPF regular e chave PIX de sua titularidade.</li>
      <li>São válidas apenas indicações de <strong>servidores públicos federais e estaduais</strong> e <strong>colaboradores CLT</strong>. Indicações de servidores municipais não geram bonificação.</li>
      <li>A bonificação de R$ 150,00 é paga por contrato formalizado e pago (crédito liberado ao indicado), em até 30 dias após a liberação.</li>
      <li>Não é permitido indicar a si mesmo. Indicações duplicadas valem para o primeiro indicador registrado.</li>
      <li>Indicações de pessoas que já estejam em atendimento ou que já sejam clientes ativos do Grupo Meirelles não geram bonificação.</li>
      <li>Contratos cancelados, estornados ou não pagos não geram bonificação.</li>
      <li>O indicador declara ter autorização do indicado para compartilhar seus dados de contato, em conformidade com a LGPD.</li>
      <li>O Grupo Meirelles poderá alterar ou encerrar o programa a qualquer momento, sem prejuízo das bonificações já devidas.</li>
    </ol>
  </div>
</section>

<!-- CTA FINAL -->
<section class="cta-final">
  <div class="container">
    <h2>Conhece alguém que precisa de crédito?</h2>
    <p>Indique agora e receba R$ 150 por cada contrato pago.</p>
    <a href="#indicar" class="btn btn--destaque">Quero indicar agora</a>
  </div>
</section>

<div class="barra-fixa" id="barra-fixa">
  <a href="#indicar" class="btn btn--destaque">Indicar agora</a>
</div>

<footer>
  <div class="container">
    <div class="rodape">
      <img src="https://grupomeirelles.com.br/img/grupo_meirelles_logo.svg" alt="Grupo Meirelles">
      <div class="links">
        <a href="https://wa.me/5561982564974" target="_blank" rel="noopener">WhatsApp: (61) 98256-4974</a>
        <a href="mailto:contato@grupomeirelles.com.br">contato@grupomeirelles.com.br</a>
        <span>Av. das Araucárias, Sala 332, Águas Claras, Brasília/DF</span>
      </div>
      <div class="links">
        <a href="https://www.instagram.com/ogrupomeirelles/" target="_blank" rel="noopener">Instagram</a>
        <a href="https://www.facebook.com/ogrupomeirelles" target="_blank" rel="noopener">Facebook</a>
        <a href="https://www.linkedin.com/company/grupo-meirelles/" target="_blank" rel="noopener">LinkedIn</a>
      </div>
    </div>
    <div class="legal">
      Correspondente bancário. Não somos instituição financeira e não cobramos nada adiantado.<br>
      20.200.080/0001-36 — LINK SERVIÇOS DE INFORMAÇÕES CADASTRAIS LTDA · Copyright 2026 Grupo Meirelles ·
      <a href="https://grupomeirelles.com.br/politica-de-privacidade/" target="_blank" rel="noopener" style="color:inherit">Política de Privacidade</a>
    </div>
  </div>
</footer>

<a class="wpp" href="https://wa.me/5561982564974?text=Ol%C3%A1!%20Tenho%20d%C3%BAvidas%20sobre%20o%20Indique%20e%20Ganhe." target="_blank" rel="noopener" aria-label="Fale conosco no WhatsApp">
  <svg viewBox="0 0 32 32"><path d="M16 3C9 3 3.3 8.6 3.3 15.6c0 2.4.7 4.7 1.9 6.7L3 29l6.9-2.2c1.9 1 4 1.6 6.1 1.6 7 0 12.7-5.6 12.7-12.6S23 3 16 3zm0 23.1c-2 0-3.9-.6-5.5-1.6l-.4-.2-4.1 1.3 1.3-4-.3-.4c-1.1-1.7-1.7-3.6-1.7-5.6 0-5.8 4.8-10.5 10.7-10.5s10.7 4.7 10.7 10.5S21.9 26.1 16 26.1zm5.9-7.9c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.6-1.6-1-.9-1.6-1.9-1.8-2.2-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.3.3-.6.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.7s1.2 3.1 1.4 3.3c.2.2 2.3 3.5 5.6 4.9.8.3 1.4.5 1.9.7.8.3 1.5.2 2.1.1.6-.1 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.2-.3-.3-.6-.4z"/></svg>
</a>

<script>
  /* ====== CONFIGURAÇÃO ======
     WHATSAPP_DESTINO: número que recebe as indicações (formato 55 + DDD + número).
     WEBHOOK_URL: opcional. Se preenchido (ex.: CRM, Google Apps Script, Zapier/Make),
     os dados são enviados via POST em JSON em vez de abrir o WhatsApp. */
  const WHATSAPP_DESTINO = "5561982564974";
  const WEBHOOK_URL = "../api/indicacao.php";

  const form = document.getElementById("form-indicacao");
  // Captcha (Turnstile): só existe quando as chaves estão no .env.
  const captcha = form.querySelector(".cf-turnstile");
  const so = v => v.replace(/\D/g, "");

  const mascaras = {
    cpf: v => so(v).slice(0, 11).replace(/(\d{3})(\d)/, "$1.$2").replace(/(\d{3})(\d)/, "$1.$2").replace(/(\d{3})(\d{1,2})$/, "$1-$2"),
    tel: v => {
      const d = so(v).slice(0, 11);
      if (d.length <= 2) return d.length ? "(" + d : "";
      if (d.length <= 6) return `(${d.slice(0,2)}) ${d.slice(2)}`;
      if (d.length <= 10) return `(${d.slice(0,2)}) ${d.slice(2,6)}-${d.slice(6)}`;
      return `(${d.slice(0,2)}) ${d.slice(2,7)}-${d.slice(7)}`;
    }
  };
  form.querySelectorAll("[data-mask]").forEach(el =>
    el.addEventListener("input", () => { el.value = mascaras[el.dataset.mask](el.value); })
  );

  function cpfValido(cpf) {
    const c = so(cpf);
    if (c.length !== 11 || /^(\d)\1+$/.test(c)) return false;
    for (let t = 9; t < 11; t++) {
      let s = 0;
      for (let i = 0; i < t; i++) s += +c[i] * (t + 1 - i);
      if (((s * 10) % 11) % 10 !== +c[t]) return false;
    }
    return true;
  }

  function validar() {
    let ok = true;
    form.querySelectorAll(".invalido").forEach(el => el.classList.remove("invalido"));
    const marcar = el => { el.classList.add("invalido"); ok = false; };
    form.querySelectorAll("input[required]:not([type=radio]):not([type=checkbox])").forEach(el => {
      if (!el.value.trim()) marcar(el);
    });
    const cpf = form.ind_cpf; if (cpf.value && !cpfValido(cpf.value)) marcar(cpf);
    ["ind_tel", "indicado_tel"].forEach(n => { const el = form[n]; if (el.value && so(el.value).length < 10) marcar(el); });
    if (so(form.ind_tel.value) && so(form.ind_tel.value) === so(form.indicado_tel.value)) marcar(form.indicado_tel);
    if (!form.querySelector("input[name=tipo]:checked")) { form.querySelectorAll(".tipo span").forEach(s => s.classList.add("invalido")); ok = false; }
    if (!form.aceite.checked) { form.aceite.closest(".aceite").style.color = "var(--erro)"; ok = false; }
    else form.aceite.closest(".aceite").style.color = "";
    document.getElementById("erro-msg").textContent = "Confira os campos destacados e tente novamente.";
    document.getElementById("erro-msg").style.display = ok ? "none" : "block";
    return ok;
  }
  form.querySelectorAll("input[name=tipo]").forEach(r => r.addEventListener("change", () =>
    form.querySelectorAll(".tipo span").forEach(s => s.classList.remove("invalido"))));

  form.addEventListener("submit", async e => {
    e.preventDefault();
    if (!validar()) return;
    const tokenCaptcha = captcha ? (form.querySelector('[name="cf-turnstile-response"]') || {}).value : "";
    if (captcha && !tokenCaptcha) {
      document.getElementById("erro-msg").textContent = "Aguarde um instante: estamos confirmando que você não é um robô.";
      document.getElementById("erro-msg").style.display = "block";
      return;
    }
    const dados = {
      indicador_nome: form.ind_nome.value.trim(),
      indicador_cpf: form.ind_cpf.value,
      indicador_whatsapp: form.ind_tel.value,
      indicador_pix: form.ind_pix.value.trim(),
      indicado_perfil: form.querySelector("input[name=tipo]:checked").value,
      indicado_nome: form.indicado_nome.value.trim(),
      indicado_whatsapp: form.indicado_tel.value,
      data: new Date().toLocaleString("pt-BR"),
      captcha: tokenCaptcha
    };

    if (WEBHOOK_URL) {
      const botao = form.querySelector("button[type=submit]");
      if (botao) botao.disabled = true;
      try {
        const resposta = await fetch(WEBHOOK_URL, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(dados) });
        if (!resposta.ok) {
          const corpo = await resposta.json().catch(() => ({}));
          const erro = new Error(`HTTP ${resposta.status}`);
          // 403 (captcha) e 429 (muitas tentativas) têm mensagem própria
          if ([403, 429].includes(resposta.status) && corpo.erro) erro.mensagem = corpo.erro;
          throw erro;
        }
      } catch (err) {
        document.getElementById("erro-msg").textContent = err.mensagem || "Não foi possível enviar agora. Tente novamente em instantes ou fale com a gente pelo WhatsApp.";
        document.getElementById("erro-msg").style.display = "block";
        return;
      } finally {
        // O token vale para um envio só: pede um novo para a próxima tentativa.
        if (captcha && window.turnstile) window.turnstile.reset(captcha);
        if (botao) botao.disabled = false;
      }
    } else {
      const msg =
`*Nova indicação — Indique e Ganhe*

*Indicador*
Nome: ${dados.indicador_nome}
CPF: ${dados.indicador_cpf}
WhatsApp: ${dados.indicador_whatsapp}
Chave PIX: ${dados.indicador_pix}

*Indicado*
Perfil: ${dados.indicado_perfil}
Nome: ${dados.indicado_nome}
WhatsApp: ${dados.indicado_whatsapp}`;
      window.open(`https://wa.me/${WHATSAPP_DESTINO}?text=${encodeURIComponent(msg)}`, "_blank");
    }
    document.getElementById("form-corpo").style.display = "none";
    document.getElementById("sucesso").style.display = "block";
  });

  // Esconde o botão fixo enquanto o formulário está na tela
  const barra = document.getElementById("barra-fixa");
  new IntersectionObserver(([e]) => barra.classList.toggle("oculta", e.isIntersecting), { threshold: 0.2 })
    .observe(document.getElementById("indicar"));

  document.getElementById("nova-indicacao").addEventListener("click", () => {
    ["indicado_nome", "indicado_tel"].forEach(n => form[n].value = "");
    form.querySelectorAll("input[name=tipo]").forEach(r => r.checked = false);
    document.getElementById("sucesso").style.display = "none";
    document.getElementById("form-corpo").style.display = "block";
    form.indicado_nome.focus();
  });
</script>
</body>
</html>
