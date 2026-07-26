<?php
require_once __DIR__ . '/auth.php';
require_login_page();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0E2436">
<title>Roteiro · Europa Ago 2026</title>
<style>
  :root{
    --paper:#F4F6F8; --card:#FFFFFF; --ink:#0E2436; --ink-soft:#4A5A6A;
    --line:#DCE3EA; --amber:#E39A16; --amber-soft:#FBEFD3;
    --teal:#0E8A6B; --teal-soft:#D9F0E8; --red:#C0432E; --red-soft:#F7E1DC;
    --mono:ui-monospace,"SF Mono",Menlo,Consolas,monospace;
    --sans:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
    --sh:0 1px 2px rgba(14,36,54,.06),0 8px 24px rgba(14,36,54,.06);
  }
  *{box-sizing:border-box}
  html,body{margin:0;padding:0}
  body{
    font-family:var(--sans); background:var(--paper); color:var(--ink);
    -webkit-font-smoothing:antialiased; line-height:1.45;
    padding-bottom:calc(80px + env(safe-area-inset-bottom));
  }

  /* ---- header ---- */
  header{
    position:sticky; top:0; z-index:20; background:var(--ink); color:#fff;
    padding:calc(14px + env(safe-area-inset-top)) 18px 12px;
  }
  .header-inner{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
  header .eyebrow{font-family:var(--mono);font-size:11px;letter-spacing:.22em;text-transform:uppercase;color:#8FA6B8}
  header h1{margin:2px 0 0;font-size:20px;font-weight:800;letter-spacing:-.01em}
  header .meta{font-family:var(--mono);font-size:11px;color:#B7C6D2;margin-top:3px}
  .header-actions{display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex-shrink:0}
  .btn-hdr{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);color:#fff;
    padding:6px 11px;border-radius:8px;font-size:11.5px;cursor:pointer;font-family:var(--mono);
    white-space:nowrap;transition:background .15s}
  .btn-hdr:hover{background:rgba(255,255,255,.2)}
  .btn-hdr.save{background:var(--teal);border-color:var(--teal)}
  @keyframes pulse{0%,100%{opacity:1}50%{opacity:.6}}

  /* ---- views ---- */
  main{max-width:640px;margin:0 auto;padding:16px 14px 24px}
  .view{display:none} .view.active{display:block;animation:fade .25s ease}
  @keyframes fade{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
  @media(prefers-reduced-motion:reduce){.view.active{animation:none}}

  /* ---- day card ---- */
  .day{background:var(--card);border:1px solid var(--line);border-radius:14px;margin-bottom:12px;box-shadow:var(--sh);overflow:hidden}
  .day.today{border-color:var(--amber);box-shadow:0 0 0 2px var(--amber-soft),var(--sh)}
  .day-head{display:flex;align-items:center;gap:12px;padding:14px 16px;cursor:pointer;user-select:none}
  .datechip{flex:none;width:52px;text-align:center;line-height:1}
  .datechip .d{font-size:22px;font-weight:800;letter-spacing:-.02em}
  .datechip .m{font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.12em;color:var(--ink-soft)}
  .datechip .wd{font-family:var(--mono);font-size:9px;color:var(--ink-soft);text-transform:uppercase;letter-spacing:.1em;margin-top:2px}
  .day-head .city{flex:1;min-width:0}
  .day-head .city b{display:block;font-size:16px;font-weight:700;letter-spacing:-.01em;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .day-head .city span{font-size:12.5px;color:var(--ink-soft)}
  .chev{flex:none;color:var(--ink-soft);transition:transform .2s}
  .day.open .chev{transform:rotate(90deg)}
  .badge{display:inline-block;font-family:var(--mono);font-size:9.5px;letter-spacing:.06em;text-transform:uppercase;padding:2px 6px;border-radius:5px;vertical-align:middle;margin-left:6px}
  .badge.hoje{background:var(--amber);color:#fff}
  .badge.feriado{background:var(--red-soft);color:var(--red)}
  .day-body{display:none;padding:0 16px 16px;border-top:1px dashed var(--line)}
  .day.open .day-body{display:block}

  /* ---- leg ---- */
  .leg{position:relative;background:var(--paper);border:1px solid var(--line);border-radius:12px;margin:14px 0 0;padding:12px 14px}
  .leg .kind{font-family:var(--mono);font-size:10px;letter-spacing:.14em;text-transform:uppercase;color:var(--ink-soft);display:flex;align-items:center;gap:6px}
  .leg .route{display:flex;align-items:center;gap:10px;margin:7px 0 4px}
  .leg .pt{flex:1;min-width:0}
  .leg .pt .place{font-weight:700;font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .leg .pt .time{font-family:var(--mono);font-size:12px;color:var(--ink-soft)}
  .leg .pt.to{text-align:right}
  .leg .dash{flex:none;color:var(--amber);font-size:13px}
  .leg .foot{display:flex;justify-content:space-between;align-items:center;font-family:var(--mono);font-size:11px;color:var(--ink-soft);border-top:1px dashed var(--line);margin-top:8px;padding-top:7px}
  .leg .foot .code{color:var(--ink);font-weight:600}

  /* ---- hotel + row ---- */
  .row{display:flex;align-items:flex-start;gap:9px;margin-top:12px;font-size:14px}
  .row .ic{flex:none;width:20px;text-align:center;color:var(--teal)}
  .row .tx{flex:1;min-width:0}
  .row .tx b{font-weight:600}
  .row .tx small{display:block;color:var(--ink-soft);font-size:12px}

  /* ---- city guide ---- */
  .guide{margin-top:14px}
  .guide h4{font-family:var(--mono);font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:var(--ink-soft);margin:0 0 8px}
  .act{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid var(--line)}
  .act:last-child{border-bottom:0}
  .act input[type=checkbox]{flex:none;width:20px;height:20px;accent-color:var(--teal);margin:0}
  .act .n{flex:1;font-size:14px}
  .act.done .n{text-decoration:line-through;color:var(--ink-soft)}
  .act .map{flex:none;font-family:var(--mono);font-size:11px;color:var(--amber);text-decoration:none;border:1px solid var(--line);padding:4px 8px;border-radius:7px;white-space:nowrap}
  .act .map:active{background:var(--amber-soft)}

  /* ---- checklist / docs ---- */
  .sec{background:var(--card);border:1px solid var(--line);border-radius:14px;box-shadow:var(--sh);margin-bottom:14px;overflow:hidden}
  .sec > h3{margin:0;padding:13px 16px;font-size:14px;font-weight:700;background:var(--ink);color:#fff;display:flex;align-items:center;gap:8px}
  .sec.warn > h3{background:var(--red)}
  .sec-body{padding:6px 16px 10px}
  .chk{display:flex;align-items:flex-start;gap:11px;padding:11px 0;border-bottom:1px solid var(--line)}
  .chk:last-child{border-bottom:0}
  .chk input[type=checkbox]{flex:none;width:21px;height:21px;accent-color:var(--teal);margin:2px 0 0}
  .chk .l{flex:1;font-size:14px}
  .chk .l small{display:block;color:var(--ink-soft);font-size:12px;margin-top:2px}
  .chk.on .l b{text-decoration:line-through;color:var(--ink-soft)}
  .doc{padding:11px 0;border-bottom:1px solid var(--line);font-size:14px}
  .doc:last-child{border-bottom:0}
  .doc .h{display:flex;justify-content:space-between;gap:8px;align-items:baseline}
  .doc .h b{font-weight:700}
  .doc .h .cd{font-family:var(--mono);font-size:12px;color:var(--amber)}
  .doc small{color:var(--ink-soft);font-family:var(--mono);font-size:11.5px}

  /* ---- anexos ---- */
  .attachments{margin-top:8px;display:flex;flex-wrap:wrap;gap:6px}
  .attach-item{display:flex;align-items:center;gap:5px;background:var(--paper);border:1px solid var(--line);border-radius:7px;padding:4px 8px;font-size:12px;font-family:var(--mono);max-width:100%}
  .attach-item a{color:var(--teal);text-decoration:none;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:180px}
  .attach-item a:hover{text-decoration:underline}
  .attach-del{background:none;border:none;color:var(--red);cursor:pointer;font-size:14px;padding:0 2px;line-height:1}
  .btn-attach{display:flex;align-items:center;gap:5px;font-size:11.5px;padding:5px 10px;
    border:1px dashed var(--teal);color:var(--teal);background:var(--teal-soft);
    border-radius:7px;cursor:pointer;font-family:var(--mono);margin-top:8px;white-space:nowrap}

  /* ---- budget ---- */
  .kpi{background:var(--ink);color:#fff;border-radius:14px;padding:18px;margin-bottom:14px}
  .kpi .lab{font-family:var(--mono);font-size:11px;letter-spacing:.16em;text-transform:uppercase;color:#8FA6B8}
  .kpi .big{font-size:30px;font-weight:800;letter-spacing:-.02em;margin-top:2px}
  .kpi .sub{font-family:var(--mono);font-size:12px;color:#B7C6D2;margin-top:3px}
  .bar{display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid var(--line);font-size:14px;gap:8px}
  .bar:last-child{border-bottom:0}
  .bar .v{font-family:var(--mono);font-weight:600}
  .note{font-size:12px;color:var(--ink-soft);margin:10px 2px 0;line-height:1.5}

  /* ---- nav ---- */
  nav{position:fixed;bottom:0;left:0;right:0;z-index:30;background:rgba(255,255,255,.92);
    backdrop-filter:blur(10px);border-top:1px solid var(--line);
    display:flex;padding:6px 4px calc(6px + env(safe-area-inset-bottom))}
  nav button{flex:1;background:none;border:0;padding:6px 2px;cursor:pointer;color:var(--ink-soft);
    display:flex;flex-direction:column;align-items:center;gap:3px;font-family:var(--sans);font-size:10.5px;font-weight:600}
  nav button .i{font-size:19px;line-height:1}
  nav button.active{color:var(--amber)}
  .reset{display:block;margin:20px auto 4px;background:none;border:1px solid var(--line);color:var(--ink-soft);
    font-family:var(--mono);font-size:11px;padding:8px 14px;border-radius:8px;cursor:pointer}

  /* ---- edit controls (sempre visíveis — sem senha) ---- */
  .edit-ctrl{display:flex;align-items:center;gap:4px;flex-shrink:0}
  .eb{background:none;border:1px solid var(--line);color:var(--ink-soft);padding:3px 7px;
    border-radius:6px;font-size:11px;cursor:pointer;font-family:var(--mono);white-space:nowrap;line-height:1.4}
  .eb:hover{background:var(--paper);color:var(--ink)}
  .eb.del{color:var(--red);border-color:var(--red-soft)}
  .eb.del:hover{background:var(--red-soft)}
  .eb.add{color:var(--teal);border-color:var(--teal-soft);background:var(--teal-soft)}
  .add-row{display:flex;justify-content:center;padding:10px 0 2px}

  /* ---- modal ---- */
  #modal-ov{display:none;position:fixed;inset:0;z-index:100;
    background:rgba(14,36,54,.55);backdrop-filter:blur(3px);
    align-items:flex-end;justify-content:center}
  #modal-ov.open{display:flex}
  @media(min-width:640px){#modal-ov{align-items:center;padding:20px}}
  .modal-box{background:#fff;border-radius:20px 20px 0 0;max-height:90vh;overflow-y:auto;
    width:100%;max-width:580px;padding:20px 20px calc(20px + env(safe-area-inset-bottom));
    box-shadow:0 -8px 32px rgba(14,36,54,.18)}
  @media(min-width:640px){.modal-box{border-radius:16px;padding:24px}}
  .modal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
  .modal-head h2{margin:0;font-size:17px;font-weight:800}
  .modal-head .close-btn{background:var(--paper);border:1px solid var(--line);color:var(--ink-soft);
    width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:16px;display:flex;
    align-items:center;justify-content:center;flex-shrink:0}
  .field{margin-bottom:13px}
  .field label{display:block;font-size:11px;font-weight:700;color:var(--ink-soft);
    margin-bottom:5px;font-family:var(--mono);letter-spacing:.08em;text-transform:uppercase}
  .field input,.field select,.field textarea{width:100%;padding:9px 12px;border:1px solid var(--line);
    border-radius:8px;font-family:var(--sans);font-size:14px;color:var(--ink);background:var(--paper);outline:none}
  .field input:focus,.field select:focus,.field textarea:focus{border-color:var(--teal);background:#fff}
  .field textarea{resize:vertical;min-height:70px}
  .row2{display:grid;grid-template-columns:1fr 1fr;gap:10px}
  .modal-foot{display:flex;gap:8px;margin-top:18px;padding-top:14px;border-top:1px solid var(--line);flex-wrap:wrap}
  .btn-primary{flex:1;min-width:120px;padding:11px;background:var(--teal);color:#fff;border:none;
    border-radius:10px;font-size:14px;font-weight:700;cursor:pointer}
  .btn-secondary{padding:11px 14px;background:none;color:var(--ink-soft);border:1px solid var(--line);
    border-radius:10px;font-size:14px;cursor:pointer}
  .btn-danger{padding:11px 14px;background:var(--red-soft);color:var(--red);border:1px solid var(--red-soft);
    border-radius:10px;font-size:14px;cursor:pointer}

  /* ---- upload progress ---- */
  .upload-progress{font-family:var(--mono);font-size:11px;color:var(--ink-soft);padding:4px 0;display:none}
  .upload-progress.show{display:block}

  /* ---- responsividade extra para mobile ---- */
  @media(max-width:400px){
    header{padding:calc(10px + env(safe-area-inset-top)) 14px 10px}
    header h1{font-size:17px}
    main{padding:12px 10px 20px}
    .day-head{padding:12px 12px;gap:8px}
    .datechip .d{font-size:19px}
    .day-body{padding:0 12px 12px}
    .leg{padding:10px 11px}
    .modal-box{padding:16px 14px calc(16px + env(safe-area-inset-bottom))}
    .row2{grid-template-columns:1fr}
    .attach-item a,.attach-item button{max-width:140px}
  }
</style>
</head>
<body>

<header>
  <div class="header-inner">
    <div>
      <div class="eyebrow" id="hd-eyebrow">Leste Europeu + Grécia · 17 dias</div>
      <h1 id="hd-title">Roteiro da Viagem</h1>
      <div class="meta" id="hd-meta">07 ago &rarr; 24 ago 2026 &middot; Porto Alegre &middot; grupo</div>
    </div>
    <div class="header-actions">
      <button class="btn-hdr save" onclick="handleSave()">&#128190; Salvar</button>
      <a class="btn-hdr" href="logout.php" style="text-decoration:none;box-sizing:border-box">&#128274; Sair</a>
    </div>
  </div>
</header>

<main>
  <section id="v-roteiro"   class="view active"></section>
  <section id="v-checklist" class="view"></section>
  <section id="v-docs"      class="view"></section>
  <section id="v-gastos"    class="view"></section>
</main>

<!-- Modal overlay -->
<div id="modal-ov" onclick="if(event.target===this)closeModal()">
  <div class="modal-box" id="modal-box"></div>
</div>

<!-- Hidden file input for uploads -->
<input type="file" id="file-input" style="display:none" accept=".pdf,.jpg,.jpeg,.png,.webp,.gif">

<nav>
  <button data-go="roteiro" class="active"><span class="i">&#127915;</span>Roteiro</button>
  <button data-go="checklist"><span class="i">&#10003;</span>Checklist</button>
  <button data-go="docs"><span class="i">&#128193;</span>Docs</button>
  <button data-go="gastos"><span class="i">&euro;</span>Gastos</button>
</nav>

<script>
/* =====================================================================
   DADOS PADRAO (usados quando o servidor nao tem JSON salvo ainda)
   ===================================================================== */
const DEFAULT_DATA = {
  meta: {
    eyebrow: 'Leste Europeu + Grécia · 17 dias',
    title:   'Roteiro da Viagem',
    subtitle: '07 ago → 24 ago 2026 · Porto Alegre · grupo',
  },
  rate: 5.85,
  days: [
    {date:'2026-08-07',wd:'Sex',city:null,title:'Porto Alegre → Madri',sub:'Voo noturno, escala em GRU',
     legs:[{k:'voo',from:'Porto Alegre',fromT:'17:50',to:'São Paulo',toT:'19:35',code:'LA3219',co:'Latam'},
           {k:'voo',from:'São Paulo',fromT:'21:15',to:'Madri',toT:'12:15 +1',code:'LA8076',co:'Latam'}]},
    {date:'2026-08-08',wd:'Sáb',city:'Viena',title:'Madri → Viena',sub:'Chega ~23h · Hampton by Hilton',
     legs:[{k:'voo',from:'Madri',fromT:'19:55',to:'Viena',toT:'22:55',code:'LA1635',co:'Ibéria'}],
     hotel:{name:'Hampton by Hilton',info:'Check-in 15h · noites 08–10/08'}},
    {date:'2026-08-09',wd:'Dom',city:'Viena',title:'Viena',sub:'Dia inteiro na cidade',
     hotel:{name:'Hampton by Hilton',info:'Viena'}},
    {date:'2026-08-10',wd:'Seg',city:'Viena',title:'Viena + Bratislava',sub:'Bate-e-volta de FlixBus',
     legs:[{k:'bus',from:'Viena',fromT:'manhã',to:'Bratislava',toT:'~1h',code:'FlixBus',co:'ida'},
           {k:'bus',from:'Bratislava',fromT:'tarde',to:'Viena',toT:'~1h',code:'REX 6 / bus',co:'volta via Parndorf'}],
     hotel:{name:'Hampton by Hilton',info:'Viena'}},
    {date:'2026-08-11',wd:'Ter',city:'Praga',title:'Viena → Praga',sub:'Trem ÖBB · check-in 14h',
     legs:[{k:'trem',from:'Viena',fromT:'08:10',to:'Praga',toT:'12:23',code:'EC 1181',co:'ÖBB'}],
     hotel:{name:'La Fenice',info:'Check-out Viena · check-in Praga 14h'}},
    {date:'2026-08-12',wd:'Qua',city:'Praga',title:'Praga',sub:'Dia inteiro na cidade',
     hotel:{name:'La Fenice',info:'Praga'}},
    {date:'2026-08-13',wd:'Qui',city:'Budapeste',title:'Praga → Budapeste',sub:'RegioJet · check-out 11h',
     legs:[{k:'trem',from:'Praga',fromT:'13:01',to:'Budapeste',toT:'20:14',code:'RegioJet',co:''}],
     hotel:{name:'Hotel Benczur',info:'Check-in Budapeste · noites 13–14/08'}},
    {date:'2026-08-14',wd:'Sex',city:'Budapeste',title:'Budapeste',sub:'Dia inteiro na cidade',
     hotel:{name:'Hotel Benczur',info:'Budapeste'}},
    {date:'2026-08-15',wd:'Sáb',city:'Corfu',title:'Budapeste → Corfu',sub:'Ryanair',feriado:true,
     legs:[{k:'voo',from:'Budapeste',fromT:'16:10',to:'Corfu',toT:'18:50',code:'FR8054',co:'Ryanair'}],
     hotel:{name:'1ª noite Corfu — a confirmar',info:'Reserva pendente (sheet: Hotel Atlantis)'}},
    {date:'2026-08-16',wd:'Dom',city:'Sarande',title:'Corfu → Sarandë',sub:'Ferry · Albânia (passaporte)',
     legs:[{k:'ferry',from:'Corfu',fromT:'~09:00',to:'Sarandë',toT:'~45 min',code:'Ferry',co:'€60/pp'}],
     hotel:{name:'Armar Hotel',info:'Sarandë · levar cash em Lek'}},
    {date:'2026-08-17',wd:'Seg',city:'Corfu',title:'Sarandë → Corfu',sub:'Ferry de volta',
     legs:[{k:'ferry',from:'Sarandë',fromT:'—',to:'Corfu',toT:'~45 min',code:'Ferry',co:'€60/pp'}],
     hotel:{name:'Dimitra Apartments G',info:'Corfu · noites 17–20/08 · aluguel de carro'}},
    {date:'2026-08-18',wd:'Ter',city:'Corfu',title:'Corfu',sub:'Explorar de carro',
     hotel:{name:'Dimitra Apartments G',info:'Corfu'}},
    {date:'2026-08-19',wd:'Qua',city:'Corfu',title:'Corfu',sub:'Explorar de carro',
     hotel:{name:'Dimitra Apartments G',info:'Corfu'}},
    {date:'2026-08-20',wd:'Qui',city:'Corfu',title:'Corfu',sub:'Explorar de carro',
     hotel:{name:'Dimitra Apartments G',info:'Corfu'}},
    {date:'2026-08-21',wd:'Sex',city:'Atenas',title:'Corfu → Atenas',sub:'Aegean · chega 09h15',
     legs:[{k:'voo',from:'Corfu',fromT:'08:15',to:'Atenas',toT:'09:15',code:'A3283',co:'Aegean'}],
     hotel:{name:'Athenaeum Eridanus',info:'Check-in 15h · noites 21–22/08'}},
    {date:'2026-08-22',wd:'Sáb',city:'Atenas',title:'Atenas',sub:'Dia inteiro na cidade',
     hotel:{name:'Athenaeum Eridanus',info:'Atenas'}},
    {date:'2026-08-23',wd:'Dom',city:null,title:'Atenas → Viena',sub:'Ryanair · noite no aeroporto',
     legs:[{k:'voo',from:'Atenas',fromT:'16:00',to:'Viena',toT:'17:20',code:'FR44',co:'Ryanair'}],
     hotel:{name:'Moxy Vienna Airport',info:'Passarela coberta até o terminal'}},
    {date:'2026-08-24',wd:'Seg',city:null,title:'Viena → Porto Alegre',sub:'Saída ~07h · volta pra casa',
     legs:[{k:'voo',from:'Viena',fromT:'07:00',to:'Madri',toT:'10:10',code:'LA1782',co:'Ibéria'},
           {k:'voo',from:'Madri',fromT:'11:50',to:'São Paulo',toT:'17:50',code:'LA1525',co:'Ibéria'},
           {k:'voo',from:'São Paulo',fromT:'21:40',to:'Porto Alegre',toT:'23:25',code:'LA3418',co:'Latam'}]},
  ],
  guides: {
    Viena:[{id:'gv1',name:'Palácio de Schönbrunn e jardins',mapQ:'Schönbrunn Palace Vienna'},
           {id:'gv2',name:'Catedral de Santo Estêvão (Stephansdom)',mapQ:'Stephansdom Vienna'},
           {id:'gv3',name:'Belvedere — "O Beijo" de Klimt',mapQ:'Belvedere Museum Vienna'},
           {id:'gv4',name:'Hofburg e centro histórico',mapQ:'Hofburg Vienna'},
           {id:'gv5',name:'Naschmarkt (mercado)',mapQ:'Naschmarkt Vienna'},
           {id:'gv6',name:'Café vienense (Central / Demel)',mapQ:'Cafe Central Vienna'},
           {id:'gv7',name:'Compras On + tax-free',mapQ:'Designer Outlet Parndorf'}],
    Bratislava:[{id:'gb1',name:'Castelo de Bratislava',mapQ:'Bratislava Castle'},
                {id:'gb2',name:'Cidade Velha e Portão de São Miguel',mapQ:"Michael's Gate Bratislava"},
                {id:'gb3',name:'Ponte UFO (mirante)',mapQ:'UFO Observation Deck Bratislava'},
                {id:'gb4',name:'Estátua Čumil',mapQ:'Cumil statue Bratislava'}],
    Praga:[{id:'gp1',name:'Castelo de Praga e Catedral de São Vito',mapQ:'Prague Castle'},
           {id:'gp2',name:'Ponte Carlos',mapQ:'Charles Bridge Prague'},
           {id:'gp3',name:'Relógio Astronômico + Praça da Cidade Velha',mapQ:'Prague Astronomical Clock'},
           {id:'gp4',name:'Bairro Judeu (Josefov)',mapQ:'Josefov Prague'},
           {id:'gp5',name:'Colina Petřín e mirante',mapQ:'Petrin Hill Prague'},
           {id:'gp6',name:'Malá Strana e Muro do John Lennon',mapQ:'Lennon Wall Prague'}],
    Budapeste:[{id:'gbu1',name:'Parlamento Húngaro',mapQ:'Hungarian Parliament Building'},
               {id:'gbu2',name:'Bastião dos Pescadores + Castelo de Buda',mapQ:'Fishermans Bastion Budapest'},
               {id:'gbu3',name:'Termas Széchenyi',mapQ:'Szechenyi Thermal Bath'},
               {id:'gbu4',name:'Ponte das Correntes',mapQ:'Chain Bridge Budapest'},
               {id:'gbu5',name:'Basílica de Santo Estêvão',mapQ:'St Stephens Basilica Budapest'},
               {id:'gbu6',name:'Ruin bar Szimpla Kert',mapQ:'Szimpla Kert Budapest'}],
    Sarande:[{id:'gs1',name:'Orla e praia de Sarandë',mapQ:'Sarande beach Albania'},
             {id:'gs2',name:'Ksamil — praias e ilhotas',mapQ:'Ksamil Albania'},
             {id:'gs3',name:'Butrint (sítio UNESCO)',mapQ:'Butrint National Park'},
             {id:'gs4',name:'Olho Azul (Blue Eye)',mapQ:'Blue Eye Albania'}],
    Corfu:[{id:'gc1',name:'Cidade Velha de Corfu (UNESCO)',mapQ:'Corfu Old Town'},
           {id:'gc2',name:'Fortaleza Velha + Spianada/Liston',mapQ:'Old Fortress Corfu'},
           {id:'gc3',name:'Achilleion',mapQ:'Achilleion Palace Corfu'},
           {id:'gc4',name:'Paleokastritsa (baías)',mapQ:'Paleokastritsa Corfu'},
           {id:'gc5',name:"Canal d'Amour, Sidari",mapQ:"Canal d'Amour Sidari"},
           {id:'gc6',name:'Cape Drastis',mapQ:'Cape Drastis Corfu'},
           {id:'gc7',name:'Monte Pantokrator (mirante)',mapQ:'Mount Pantokrator Corfu'}],
    Atenas:[{id:'ga1',name:'Acrópole e Partenon',mapQ:'Acropolis Athens'},
            {id:'ga2',name:'Museu da Acrópole',mapQ:'Acropolis Museum Athens'},
            {id:'ga3',name:'Plaka e Monastiraki',mapQ:'Plaka Athens'},
            {id:'ga4',name:'Ágora Antiga',mapQ:'Ancient Agora Athens'},
            {id:'ga5',name:'Colina Lycabettus (pôr do sol)',mapQ:'Lycabettus Hill Athens'},
            {id:'ga6',name:'Templo de Zeus Olímpico',mapQ:'Temple of Olympian Zeus'}],
  },
  checklist: {
    'Antes de viajar — pendências': {warn:true, items:[
      {id:'c01',label:'Confirmar 1ª noite em Corfu (16→17/08)',sub:'Reserva pendente. 15/08 é feriado grego — reservar já, tarifa reembolsável.'},
      {id:'c02',label:'Cancelar noite não usada em Budapeste',sub:'Se a tarifa permitir, para resolver o conflito com a chegada em Corfu.'},
      {id:'c03',label:'Levar cash em Lek para a Albânia',sub:'Wise não segura Lek. Evitar ATMs Euronet (taxa alta). Sacar/trocar antes.'},
      {id:'c04',label:'Checar obras na ÖBB (trecho Parndorf–Kittsee)',sub:'Verificar em oebb.at perto de agosto + horário do ônibus B10.'},
      {id:'c05',label:'On Running: comprar no fim de Viena',sub:'Designer Outlet Parndorf ou RUNINC/WEMOVE/Gigasport/Hervis.'},
      {id:'c06',label:'Tax-free: pegar formulário na compra (passaporte)',sub:'Validação na saída do Schengen em Madri, dia 24/08 — não em Viena.'},
    ]},
    'Documentos': {warn:false, items:[
      {id:'c07',label:'Passaporte válido (+ Albânia fora do Schengen)',sub:''},
      {id:'c08',label:'Cartão Wise + cartão reserva',sub:''},
      {id:'c09',label:'Reservas de hotel (offline/print)',sub:''},
      {id:'c10',label:'Bilhetes: voos, trens, ferries',sub:''},
      {id:'c11',label:'Seguro viagem',sub:''},
      {id:'c12',label:'Comprovante de aluguel de carro (Corfu)',sub:''},
    ]},
    'Mala & essenciais': {warn:false, items:[
      {id:'c13',label:'Adaptador de tomada (Europa tipo C/F)',sub:''},
      {id:'c14',label:'Carregador + power bank',sub:''},
      {id:'c15',label:'Roupa leve (verão) + 1 casaco fino',sub:''},
      {id:'c16',label:'Protetor solar / óculos (Grécia/Albânia)',sub:''},
      {id:'c17',label:'Sapato confortável de caminhada',sub:''},
      {id:'c18',label:'Remédios pessoais',sub:''},
    ]},
  },
  docs: {
    'Voos': [
      {id:'dv1',name:'POA → GRU → MAD',date:'07/08',info:'LA3219 17:50 · LA8076 21:15 (Latam)'},
      {id:'dv2',name:'MAD → Viena',date:'08/08',info:'LA1635 19:55→22:55 (Ibéria)'},
      {id:'dv3',name:'Budapeste → Corfu',date:'15/08',info:'FR8054 16:10→18:50 (Ryanair) · €214,56'},
      {id:'dv4',name:'Corfu → Atenas',date:'21/08',info:'A3283 08:15→09:15 (Aegean) · €153,48'},
      {id:'dv5',name:'Atenas → Viena',date:'23/08',info:'FR44 16:00→17:20 (Ryanair) · €237,28'},
      {id:'dv6',name:'Viena → MAD → GRU → POA',date:'24/08',info:'LA1782 07:00 · LA1525 · LA3418 →23:25'},
    ],
    'Hotéis': [
      {id:'dh1',name:'Hampton by Hilton',date:'08–10/08',info:'Viena · R$250/noite · check-in 15h'},
      {id:'dh2',name:'La Fenice',date:'11–12/08',info:'Praga · R$259/noite · out 12h / in 14h'},
      {id:'dh3',name:'Hotel Benczur',date:'13–14/08',info:'Budapeste · R$330/noite'},
      {id:'dh4',name:'Armar Hotel',date:'16/08',info:'Sarandë · R$252/noite'},
      {id:'dh5',name:'1ª noite Corfu',date:'16→17/08',info:'A CONFIRMAR'},
      {id:'dh6',name:'Dimitra Apartments G',date:'17–20/08',info:'Corfu · R$536/noite'},
      {id:'dh7',name:'Athenaeum Eridanus',date:'21–22/08',info:'Atenas · R$390/noite · in 15h/out 11h'},
      {id:'dh8',name:'Moxy Vienna Airport',date:'23/08',info:'Passarela coberta ao terminal'},
    ],
    'Transporte terrestre / mar': [
      {id:'dt1',name:'Viena ↔ Bratislava',date:'10/08',info:'FlixBus ~1h · ~R$36/trecho'},
      {id:'dt2',name:'Viena → Praga',date:'11/08',info:'ÖBB EC 1181 · ~R$204/pp · comprar em obb.at'},
      {id:'dt3',name:'Praga → Budapeste',date:'13/08',info:'RegioJet · comprar em cd.cz ou omio'},
      {id:'dt4',name:'Corfu ↔ Sarandë',date:'16–17/08',info:'Ferry €60/pp · ferryhopper.com'},
      {id:'dt5',name:'Aluguel de carro',date:'17–21/08',info:'Corfu · €292,75'},
    ],
  },
  budget: [
    {id:'bg1',name:'Voos',       value:15774},
    {id:'bg2',name:'Transportes',value:204},
    {id:'bg3',name:'Hospedagem', value:9206},
    {id:'bg4',name:'Gastos extras',value:211},
    {id:'bg5',name:'Aluguel carro',value:1714},
  ],
  attachments: {},
};

/* =====================================================================
   ESTADO GLOBAL
   ===================================================================== */
let DATA      = JSON.parse(JSON.stringify(DEFAULT_DATA));
let EDIT_MODE = true;  // login do site já garante o acesso — edição sempre liberada
let DIRTY     = false;

const STORE_KEY = 'roteiro_euro_2026_v3';
let checks = {};
try { checks = JSON.parse(localStorage.getItem(STORE_KEY) || '{}'); } catch(e) { checks = {}; }
function saveChecks() { try { localStorage.setItem(STORE_KEY, JSON.stringify(checks)); } catch(e) {} }
const isOn = id => !!checks[id];
function toggleCheck(id, on) { checks[id] = on; saveChecks(); }

const KIND = {voo:'✈ Voo', trem:'🚆 Trem', ferry:'⛴ Ferry', bus:'🚌 Ônibus'};

/* =====================================================================
   API
   ===================================================================== */
async function apiLoad() {
  try {
    const r = await fetch('api.php?action=load', {signal: AbortSignal.timeout(5000)});
    if (r.ok) { DATA = await r.json(); return; }
  } catch(_) {}
  // Tentar localStorage
  try {
    const s = localStorage.getItem('travel_data_server');
    if (s) { DATA = JSON.parse(s); return; }
  } catch(_) {}
  DATA = JSON.parse(JSON.stringify(DEFAULT_DATA));
}

async function apiSave() {
  // Sempre salvar localStorage como fallback
  try { localStorage.setItem('travel_data_server', JSON.stringify(DATA)); } catch(_) {}

  try {
    const r = await fetch('api.php?action=save', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({data: DATA}),
    });
    if (r.status === 401) { location.href = 'login.php'; return false; }
    const res = await r.json();
    if (!res.ok) { alert('Erro ao salvar: ' + res.error); return false; }
    return true;
  } catch(e) {
    // Servidor indisponível — apenas localStorage
    return true;
  }
}

/* ---- IndexedDB (armazenamento local de arquivos) ---- */
function openDB() {
  return new Promise((resolve, reject) => {
    const req = indexedDB.open('travel_files_v1', 1);
    req.onupgradeneeded = e => e.target.result.createObjectStore('files', {keyPath:'filename'});
    req.onsuccess = e => resolve(e.target.result);
    req.onerror = reject;
  });
}
async function idbSave(filename, file) {
  const buf = await file.arrayBuffer();
  const db = await openDB();
  return new Promise((resolve, reject) => {
    const tx = db.transaction('files','readwrite');
    tx.objectStore('files').put({filename, type: file.type, data: buf});
    tx.oncomplete = resolve; tx.onerror = reject;
  });
}
async function idbGetUrl(filename) {
  const db = await openDB();
  return new Promise((resolve) => {
    const req = db.transaction('files').objectStore('files').get(filename);
    req.onsuccess = e => {
      if (!e.target.result) { resolve(null); return; }
      const blob = new Blob([e.target.result.data], {type: e.target.result.type});
      resolve(URL.createObjectURL(blob));
    };
    req.onerror = () => resolve(null);
  });
}
async function idbDelete(filename) {
  const db = await openDB();
  return new Promise((resolve) => {
    const tx = db.transaction('files','readwrite');
    tx.objectStore('files').delete(filename);
    tx.oncomplete = resolve; tx.onerror = resolve;
  });
}

async function apiUpload(file, docId) {
  // Tentar servidor primeiro
  try {
    const fd = new FormData();
    fd.append('file', file);
    const r = await fetch('api.php?action=upload', {
      method:'POST', body:fd, signal: AbortSignal.timeout(15000)
    });
    if (r.status === 401) { location.href = 'login.php'; return; }
    const res = await r.json();
    if (!res.ok) throw new Error(res.error || 'Erro no upload');
    if (!DATA.attachments) DATA.attachments = {};
    if (!DATA.attachments[docId]) DATA.attachments[docId] = [];
    DATA.attachments[docId].push({filename: res.filename, url: res.url, label: file.name, local: false});
    await apiSave();
    return;
  } catch(e) {
    if (!e.message.includes('fetch') && !e.message.includes('timeout') && !e.message.includes('Failed')) {
      throw e; // erro real do servidor (ex: tipo inválido)
    }
  }

  // Fallback: IndexedDB local
  const filename = 'local_' + mkId() + '_' + file.name.replace(/[^a-zA-Z0-9._-]/g,'_').slice(0,60);
  await idbSave(filename, file);
  if (!DATA.attachments) DATA.attachments = {};
  if (!DATA.attachments[docId]) DATA.attachments[docId] = [];
  DATA.attachments[docId].push({filename, label: file.name, local: true});
  await apiSave();
}

async function apiDeleteFile(docId, filename) {
  const att = (DATA.attachments[docId]||[]).find(a => a.filename === filename);
  if (att && att.local) {
    await idbDelete(filename);
  } else {
    try {
      await fetch('api.php?action=delete_file', {
        method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify({filename}),
      });
    } catch(_) {}
  }
  if (DATA.attachments && DATA.attachments[docId]) {
    DATA.attachments[docId] = DATA.attachments[docId].filter(a => a.filename !== filename);
    if (DATA.attachments[docId].length === 0) delete DATA.attachments[docId];
  }
  await apiSave();
}

/* =====================================================================
   HELPERS
   ===================================================================== */
/* Cria elemento de anexos reutilizável para qualquer item (doc, leg, hotel...) */
function makeAttachmentsEl(attachId) {
  const atts = (DATA.attachments || {})[attachId] || [];
  const wrap = document.createElement('div');

  if (atts.length > 0) {
    const attDiv = document.createElement('div');
    attDiv.className = 'attachments';
    atts.forEach(att => {
      const item = document.createElement('div');
      item.className = 'attach-item';
      const label = att.label || att.filename;
      const icon = /\.pdf$/i.test(label) ? '📄' : '🖼️';
      item.appendChild(Object.assign(document.createElement('span'), {textContent: icon}));

      if (att.local) {
        // Arquivo no IndexedDB — abrir via blob URL
        const btn = document.createElement('button');
        btn.style.cssText = 'background:none;border:none;color:var(--teal);cursor:pointer;font-size:12px;font-family:var(--mono);padding:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:180px;text-align:left';
        btn.title = 'Local (sem servidor)';
        btn.textContent = label;
        btn.onclick = async () => {
          const url = await idbGetUrl(att.filename);
          if (url) window.open(url, '_blank');
          else alert('Arquivo não encontrado no armazenamento local do navegador.');
        };
        item.appendChild(btn);
        // Indicador "(local)"
        item.appendChild(Object.assign(document.createElement('span'), {
          textContent:'local', style:'font-size:9px;color:var(--ink-soft);border:1px solid var(--line);border-radius:3px;padding:1px 4px;font-family:var(--mono)'
        }));
      } else {
        const a = document.createElement('a');
        a.href = att.url; a.target = '_blank'; a.rel = 'noopener';
        a.textContent = label;
        item.appendChild(a);
      }

      const delBtn = document.createElement('button');
      delBtn.className = 'attach-del'; delBtn.textContent = '✕'; delBtn.title = 'Remover';
      delBtn.onclick = () => {
        if (confirm('Remover este arquivo?')) {
          apiDeleteFile(attachId, att.filename).then(() => renderAll());
        }
      };
      item.appendChild(delBtn);
      attDiv.appendChild(item);
    });
    wrap.appendChild(attDiv);
  }

  if (EDIT_MODE) {
    const btn = document.createElement('button');
    btn.className = 'btn-attach';
    btn.innerHTML = '📎 Anexar arquivo';
    btn.onclick = () => triggerUpload(attachId);
    wrap.appendChild(btn);
  }
  return wrap;
}
const esc = s => String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
const mapUrl = q => 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(q);
const fmt = n => 'R$ ' + Number(n).toLocaleString('pt-BR');
function mkId(p='x') { return p + Math.random().toString(36).slice(2,9); }
function dparts(iso) {
  const [,m,d] = iso.split('-');
  return {d, m:['JAN','FEV','MAR','ABR','MAI','JUN','JUL','AGO','SET','OUT','NOV','DEZ'][+m-1]};
}
function todayISO() { return new Date().toISOString().slice(0,10); }

/* =====================================================================
   MODAL
   ===================================================================== */
function showModal(html) {
  document.getElementById('modal-box').innerHTML = html;
  document.getElementById('modal-ov').classList.add('open');
  const first = document.querySelector('#modal-box input, #modal-box select, #modal-box textarea');
  if (first) setTimeout(() => first.focus(), 50);
}
function closeModal() { document.getElementById('modal-ov').classList.remove('open'); }

function readForm() {
  const out = {};
  document.querySelectorAll('#modal-box input, #modal-box select, #modal-box textarea').forEach(el => {
    if (!el.name) return;
    out[el.name] = el.type === 'checkbox' ? el.checked : el.value.trim();
  });
  return out;
}

function field(label, name, value, type='text', extra='') {
  return `<div class="field"><label>${label}</label><input type="${type}" name="${name}" value="${esc(value||'')}" ${extra}></div>`;
}
function textarea(label, name, value) {
  return `<div class="field"><label>${label}</label><textarea name="${name}">${esc(value||'')}</textarea></div>`;
}
function select(label, name, value, options) {
  const opts = options.map(([v,l]) => `<option value="${v}"${v===value?' selected':''}>${l}</option>`).join('');
  return `<div class="field"><label>${label}</label><select name="${name}">${opts}</select></div>`;
}

/* =====================================================================
   EDIT MODE (sempre ativo)
   ===================================================================== */
function setDirty() { DIRTY = true; }

async function handleSave() {
  const btn = document.querySelector('.btn-hdr.save');
  btn.textContent = '⏳ Salvando...'; btn.disabled = true;
  const ok = await apiSave();
  btn.textContent = ok ? '✅ Salvo!' : '❌ Erro';
  btn.disabled = false;
  DIRTY = false;
  setTimeout(() => { btn.textContent = '💾 Salvar'; }, 2500);
}

/* =====================================================================
   RENDER: ROTEIRO
   ===================================================================== */
function renderRoteiro() {
  const root = document.getElementById('v-roteiro'); root.innerHTML = '';
  const today = todayISO();

  DATA.days.forEach((day, di) => {
    const dp = dparts(day.date);
    const isToday = day.date === today;
    const card = document.createElement('div');
    card.className = 'day' + (isToday ? ' today open' : '');

    // HEAD
    const head = document.createElement('div');
    head.className = 'day-head';
    head.innerHTML = `
      <div class="datechip"><div class="d">${dp.d}</div><div class="m">${dp.m}</div><div class="wd">${esc(day.wd)}</div></div>
      <div class="city" style="flex:1;min-width:0">
        <b>${esc(day.title)}${isToday ? '<span class="badge hoje">hoje</span>' : ''}${day.feriado ? '<span class="badge feriado">feriado</span>' : ''}</b>
        <span>${esc(day.sub || '')}</span>
      </div>`;

    // edit controls in head
    const ctrl = document.createElement('div');
    ctrl.className = 'edit-ctrl';
    const btnEdit = document.createElement('button');
    btnEdit.className = 'eb'; btnEdit.textContent = '✏️';
    btnEdit.title = 'Editar dia';
    btnEdit.onclick = e => { e.stopPropagation(); editDay(di); };
    const btnDel = document.createElement('button');
    btnDel.className = 'eb del'; btnDel.textContent = '🗑';
    btnDel.title = 'Remover dia';
    btnDel.onclick = e => { e.stopPropagation(); if(confirm('Remover este dia?')) { DATA.days.splice(di,1); setDirty(); renderAll(); } };
    ctrl.append(btnEdit, btnDel);
    head.appendChild(ctrl);

    const chev = document.createElement('div');
    chev.className = 'chev'; chev.textContent = '▸';
    head.appendChild(chev);

    head.onclick = ev => { if (!ev.target.closest('.edit-ctrl')) card.classList.toggle('open'); };
    card.appendChild(head);

    // BODY
    const body = document.createElement('div');
    body.className = 'day-body';

    // Legs
    (day.legs || []).forEach((leg, li) => {
      const legEl = document.createElement('div');
      legEl.className = 'leg';
      const dash = leg.k==='trem' ? '●—●' : leg.k==='ferry' ? '≈≈≈' : leg.k==='bus' ? '▭—▭' : '✈—›';
      legEl.innerHTML = `
        <div class="kind">${esc(KIND[leg.k] || leg.k)}</div>
        <div class="route">
          <div class="pt"><div class="place">${esc(leg.from)}</div><div class="time">${esc(leg.fromT)}</div></div>
          <div class="dash" style="color:var(--amber);font-size:13px">${dash}</div>
          <div class="pt to"><div class="place">${esc(leg.to)}</div><div class="time">${esc(leg.toT)}</div></div>
        </div>
        <div class="foot">
          <span class="code">${esc(leg.code||'')}</span>
          <span>${esc(leg.co||'')}</span>
        </div>`;
      // edit controls for leg
      const lctrl = document.createElement('div');
      lctrl.className = 'edit-ctrl';
      lctrl.style.cssText = 'position:absolute;top:8px;right:8px';
      const bel = document.createElement('button'); bel.className='eb'; bel.textContent='✏️';
      bel.onclick = () => editLeg(di, li);
      const bdl = document.createElement('button'); bdl.className='eb del'; bdl.textContent='🗑';
      bdl.onclick = () => { if(confirm('Remover trecho?')) { DATA.days[di].legs.splice(li,1); setDirty(); renderAll(); } };
      lctrl.append(bel, bdl);
      legEl.style.position = 'relative';
      legEl.appendChild(lctrl);

      // Anexos no trecho — chave: "leg_d{di}_l{li}"
      const legAttachId = 'leg_d' + di + '_l' + li;
      const legAttsEl = makeAttachmentsEl(legAttachId);
      if (legAttsEl.children.length > 0) {
        legAttsEl.style.borderTop = '1px dashed var(--line)';
        legAttsEl.style.paddingTop = '8px';
        legAttsEl.style.marginTop = '8px';
        legEl.appendChild(legAttsEl);
      }
      body.appendChild(legEl);
    });

    // Add leg button
    if (EDIT_MODE) {
      const addLegBtn = document.createElement('button');
      addLegBtn.className = 'eb add';
      addLegBtn.style.cssText = 'margin-top:10px;display:block';
      addLegBtn.textContent = '+ Adicionar trecho de transporte';
      addLegBtn.onclick = () => addLeg(di);
      body.appendChild(addLegBtn);
    }

    // Hotel
    if (day.hotel) {
      const r = document.createElement('div');
      r.className = 'row';
      r.innerHTML = `<div class="ic">🛏️</div><div class="tx" style="flex:1"><b>${esc(day.hotel.name)}</b><small>${esc(day.hotel.info||'')}</small></div>`;
      const hctrl = document.createElement('div');
      hctrl.className = 'edit-ctrl';
      const beh = document.createElement('button'); beh.className='eb'; beh.textContent='✏️';
      beh.onclick = () => editHotel(di);
      const bdhh = document.createElement('button'); bdhh.className='eb del'; bdhh.textContent='🗑';
      bdhh.onclick = () => { if(confirm('Remover hotel?')) { delete DATA.days[di].hotel; setDirty(); renderAll(); } };
      hctrl.append(beh, bdhh);
      r.appendChild(hctrl);
      body.appendChild(r);
    } else if (EDIT_MODE) {
      const addHotel = document.createElement('button');
      addHotel.className = 'eb add';
      addHotel.style.cssText = 'margin-top:10px;display:block';
      addHotel.textContent = '+ Adicionar hospedagem';
      addHotel.onclick = () => editHotel(di);
      body.appendChild(addHotel);
    }

    // City guide
    if (day.city && DATA.guides[day.city]) {
      const g = document.createElement('div');
      g.className = 'guide';
      const h4 = document.createElement('h4');
      h4.textContent = 'O que fazer em ' + day.city;
      g.appendChild(h4);

      DATA.guides[day.city].forEach((act, ai) => {
        const row = document.createElement('div');
        row.className = 'act' + (isOn(act.id) ? ' done' : '');
        const cb = document.createElement('input'); cb.type='checkbox'; cb.checked=isOn(act.id);
        cb.onchange = () => { toggleCheck(act.id, cb.checked); row.classList.toggle('done', cb.checked); };
        const n = document.createElement('div'); n.className='n'; n.textContent = act.name;
        const mp = document.createElement('a'); mp.className='map'; mp.textContent='Mapa';
        mp.href = mapUrl(act.mapQ); mp.target='_blank'; mp.rel='noopener';

        const actCtrl = document.createElement('div');
        actCtrl.className = 'edit-ctrl';
        const bea = document.createElement('button'); bea.className='eb'; bea.textContent='✏️';
        bea.onclick = () => editActivity(day.city, ai);
        const bda = document.createElement('button'); bda.className='eb del'; bda.textContent='🗑';
        bda.onclick = () => { if(confirm('Remover?')) { DATA.guides[day.city].splice(ai,1); setDirty(); renderAll(); } };
        actCtrl.append(bea, bda);

        row.append(cb, n, mp, actCtrl);
        g.appendChild(row);
      });

      if (EDIT_MODE) {
        const addAct = document.createElement('button');
        addAct.className = 'eb add';
        addAct.style.cssText = 'margin-top:10px;display:block';
        addAct.textContent = '+ Adicionar lugar / atividade';
        addAct.onclick = () => addActivity(day.city);
        g.appendChild(addAct);
      }
      body.appendChild(g);
    }

    card.appendChild(body);
    root.appendChild(card);
  });

  // Add day button
  if (EDIT_MODE) {
    const addDay = document.createElement('button');
    addDay.className = 'eb add';
    addDay.style.cssText = 'display:block;margin:0 auto;padding:10px 20px;font-size:13px';
    addDay.textContent = '+ Adicionar dia';
    addDay.onclick = () => editNewDay();
    root.appendChild(addDay);
  }
}

/* =====================================================================
   EDIT: ROTEIRO
   ===================================================================== */
function editDay(di) {
  const d = DATA.days[di];
  showModal(`
    <div class="modal-head"><h2>Editar Dia ${di+1}</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    <div class="row2">${field('Data','date',d.date)}</div>
    <div class="row2">
      ${field('Dia da semana','wd',d.wd)}
      ${field('Cidade (guia)','city',d.city||'')}
    </div>
    ${field('Título','title',d.title)}
    ${field('Subtítulo','sub',d.sub||'')}
    <div class="field"><label><input type="checkbox" name="feriado" ${d.feriado?'checked':''}> Marcar como feriado</label></div>
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveDay(${di})">Salvar</button>
    </div>`);
}

function saveDay(di) {
  const f = readForm();
  const d = DATA.days[di];
  DATA.days[di] = {...d, date:f.date, wd:f.wd, city:f.city||null, title:f.title, sub:f.sub, feriado:f.feriado||undefined};
  if (!DATA.days[di].feriado) delete DATA.days[di].feriado;
  if (!DATA.days[di].city) DATA.days[di].city = null;
  closeModal(); setDirty(); renderAll();
}

function editNewDay() {
  showModal(`
    <div class="modal-head"><h2>Novo Dia</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Data (AAAA-MM-DD)','date','')}
    <div class="row2">
      ${field('Dia da semana','wd','')}
      ${field('Cidade (guia)','city','')}
    </div>
    ${field('Título','title','')}
    ${field('Subtítulo','sub','')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveNewDay()">Adicionar</button>
    </div>`);
}

function saveNewDay() {
  const f = readForm();
  DATA.days.push({date:f.date, wd:f.wd, city:f.city||null, title:f.title, sub:f.sub, legs:[], hotel:null});
  DATA.days.sort((a,b) => a.date.localeCompare(b.date));
  closeModal(); setDirty(); renderAll();
}

const LEG_TYPES = [['voo','✈ Voo'],['trem','🚆 Trem'],['ferry','⛴ Ferry'],['bus','🚌 Ônibus']];

function editLeg(di, li) {
  const l = DATA.days[di].legs[li];
  showModal(`
    <div class="modal-head"><h2>Editar Trecho</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${select('Tipo','k',l.k, LEG_TYPES)}
    <div class="row2">${field('Origem','from',l.from)}${field('Horário saída','fromT',l.fromT)}</div>
    <div class="row2">${field('Destino','to',l.to)}${field('Horário chegada','toT',l.toT)}</div>
    <div class="row2">${field('Código / linha','code',l.code||'')}${field('Companhia','co',l.co||'')}</div>
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveLeg(${di},${li})">Salvar</button>
    </div>`);
}

function saveLeg(di, li) {
  const f = readForm();
  DATA.days[di].legs[li] = f;
  closeModal(); setDirty(); renderAll();
}

function addLeg(di) {
  showModal(`
    <div class="modal-head"><h2>Novo Trecho</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${select('Tipo','k','voo', LEG_TYPES)}
    <div class="row2">${field('Origem','from','')}${field('Horário saída','fromT','')}</div>
    <div class="row2">${field('Destino','to','')}${field('Horário chegada','toT','')}</div>
    <div class="row2">${field('Código / linha','code','')}${field('Companhia','co','')}</div>
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveNewLeg(${di})">Adicionar</button>
    </div>`);
}

function saveNewLeg(di) {
  const f = readForm();
  if (!DATA.days[di].legs) DATA.days[di].legs = [];
  DATA.days[di].legs.push(f);
  closeModal(); setDirty(); renderAll();
}

function editHotel(di) {
  const h = DATA.days[di].hotel || {name:'', info:''};
  showModal(`
    <div class="modal-head"><h2>Hospedagem</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Nome do hotel / acomodação','name',h.name)}
    ${field('Informações (datas, preço, check-in...)','info',h.info)}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveHotel(${di})">Salvar</button>
    </div>`);
}

function saveHotel(di) {
  const f = readForm();
  DATA.days[di].hotel = {name: f.name, info: f.info};
  closeModal(); setDirty(); renderAll();
}

function editActivity(city, ai) {
  const a = DATA.guides[city][ai];
  showModal(`
    <div class="modal-head"><h2>Editar Atividade</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Nome do lugar / atividade','name',a.name)}
    ${field('Pesquisa no mapa (Google Maps)','mapQ',a.mapQ)}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveActivity('${esc(city)}',${ai})">Salvar</button>
    </div>`);
}

function saveActivity(city, ai) {
  const f = readForm();
  DATA.guides[city][ai] = {...DATA.guides[city][ai], name:f.name, mapQ:f.mapQ};
  closeModal(); setDirty(); renderAll();
}

function addActivity(city) {
  showModal(`
    <div class="modal-head"><h2>Nova Atividade em ${esc(city)}</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Nome do lugar / atividade','name','')}
    ${field('Pesquisa no mapa (Google Maps)','mapQ','')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveNewActivity('${esc(city)}')">Adicionar</button>
    </div>`);
}

function saveNewActivity(city) {
  const f = readForm();
  if (!DATA.guides[city]) DATA.guides[city] = [];
  DATA.guides[city].push({id: mkId('g'), name:f.name, mapQ:f.mapQ});
  closeModal(); setDirty(); renderAll();
}

/* =====================================================================
   RENDER: CHECKLIST
   ===================================================================== */
function renderChecklist() {
  const root = document.getElementById('v-checklist'); root.innerHTML = '';

  Object.entries(DATA.checklist).forEach(([title, def]) => {
    const sec = document.createElement('div');
    sec.className = 'sec' + (def.warn ? ' warn' : '');

    const h3 = document.createElement('h3');
    h3.innerHTML = (def.warn ? '⚠️ ' : '') + esc(title);
    if (EDIT_MODE) {
      const ctrl = document.createElement('div');
      ctrl.className = 'edit-ctrl';
      ctrl.style.marginLeft = 'auto';
      const bAdd = document.createElement('button'); bAdd.className='eb add'; bAdd.style.border='1px solid rgba(255,255,255,.3)'; bAdd.style.color='#fff'; bAdd.style.background='rgba(255,255,255,.1)'; bAdd.textContent='+';
      bAdd.onclick = () => addCheckItem(title);
      const bDel = document.createElement('button'); bDel.className='eb del'; bDel.style.border='1px solid rgba(255,255,255,.3)'; bDel.style.color='#ffb3a7'; bDel.style.background='rgba(255,0,0,.1)'; bDel.textContent='🗑 Seção';
      bDel.onclick = () => { if(confirm('Remover toda a seção "'+ title +'"?')) { delete DATA.checklist[title]; setDirty(); renderAll(); } };
      ctrl.append(bAdd, bDel);
      h3.appendChild(ctrl);
    }
    sec.appendChild(h3);

    const b = document.createElement('div'); b.className='sec-body';
    def.items.forEach((it, idx) => {
      const row = document.createElement('div');
      row.className = 'chk' + (isOn(it.id) ? ' on' : '');
      const cb = document.createElement('input'); cb.type='checkbox'; cb.checked=isOn(it.id);
      cb.onchange = () => { toggleCheck(it.id, cb.checked); row.classList.toggle('on', cb.checked); };
      const l = document.createElement('div');
      l.className='l';
      l.innerHTML = `<b>${esc(it.label)}</b>${it.sub ? '<small>' + esc(it.sub) + '</small>' : ''}`;

      row.append(cb, l);

      if (EDIT_MODE) {
        const ictrl = document.createElement('div'); ictrl.className='edit-ctrl';
        const bei = document.createElement('button'); bei.className='eb'; bei.textContent='✏️';
        bei.onclick = () => editCheckItem(title, idx);
        const bdi = document.createElement('button'); bdi.className='eb del'; bdi.textContent='🗑';
        bdi.onclick = () => { DATA.checklist[title].items.splice(idx,1); setDirty(); renderAll(); };
        ictrl.append(bei, bdi);
        row.appendChild(ictrl);
      }
      b.appendChild(row);
    });
    sec.appendChild(b);
    root.appendChild(sec);
  });

  if (EDIT_MODE) {
    const addSec = document.createElement('button');
    addSec.className = 'eb add';
    addSec.style.cssText = 'display:block;margin:0 auto;padding:10px 20px;font-size:13px';
    addSec.textContent = '+ Nova seção de checklist';
    addSec.onclick = () => addCheckSection();
    root.appendChild(addSec);
  }

  const rb = document.createElement('button');
  rb.className = 'reset'; rb.textContent = 'Zerar todos os checks';
  rb.onclick = () => { if(confirm('Desmarcar tudo?')) { checks={}; saveChecks(); renderAll(); } };
  root.appendChild(rb);
}

function editCheckItem(section, idx) {
  const it = DATA.checklist[section].items[idx];
  showModal(`
    <div class="modal-head"><h2>Editar Item</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Descrição','label',it.label)}
    ${textarea('Detalhe (opcional)','sub',it.sub||'')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveCheckItem('${esc(section)}',${idx})">Salvar</button>
    </div>`);
}

function saveCheckItem(section, idx) {
  const f = readForm();
  DATA.checklist[section].items[idx] = {...DATA.checklist[section].items[idx], label:f.label, sub:f.sub};
  closeModal(); setDirty(); renderAll();
}

function addCheckItem(section) {
  showModal(`
    <div class="modal-head"><h2>Novo Item</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Descrição','label','')}
    ${textarea('Detalhe (opcional)','sub','')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveNewCheckItem('${esc(section)}')">Adicionar</button>
    </div>`);
}

function saveNewCheckItem(section) {
  const f = readForm();
  DATA.checklist[section].items.push({id: mkId('c'), label: f.label, sub: f.sub});
  closeModal(); setDirty(); renderAll();
}

function addCheckSection() {
  showModal(`
    <div class="modal-head"><h2>Nova Seção</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Nome da seção','title','')}
    <div class="field"><label><input type="checkbox" name="warn"> Marcar como urgente (vermelho)</label></div>
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveNewCheckSection()">Criar</button>
    </div>`);
}

function saveNewCheckSection() {
  const f = readForm();
  if (!f.title) return;
  DATA.checklist[f.title] = {warn: !!f.warn, items: []};
  closeModal(); setDirty(); renderAll();
}

/* =====================================================================
   RENDER: DOCS
   ===================================================================== */
function renderDocs() {
  const root = document.getElementById('v-docs'); root.innerHTML = '';

  Object.entries(DATA.docs).forEach(([title, entries]) => {
    const sec = document.createElement('div'); sec.className='sec';
    const h3 = document.createElement('h3'); h3.textContent = title;

    if (EDIT_MODE) {
      const ctrl = document.createElement('div'); ctrl.className='edit-ctrl'; ctrl.style.marginLeft='auto';
      const bAdd = document.createElement('button'); bAdd.className='eb add'; bAdd.style.cssText='border:1px solid rgba(255,255,255,.3);color:#fff;background:rgba(255,255,255,.1)'; bAdd.textContent='+';
      bAdd.onclick = () => addDocEntry(title);
      const bDel = document.createElement('button'); bDel.className='eb del'; bDel.style.cssText='border:1px solid rgba(255,255,255,.3);color:#ffb3a7;background:rgba(255,0,0,.1)'; bDel.textContent='🗑 Seção';
      bDel.onclick = () => { if(confirm('Remover seção "' + title + '"?')) { delete DATA.docs[title]; setDirty(); renderAll(); } };
      ctrl.append(bAdd, bDel);
      h3.appendChild(ctrl);
    }
    sec.appendChild(h3);

    const b = document.createElement('div'); b.className='sec-body';
    entries.forEach((entry, ei) => {
      const docEl = document.createElement('div'); docEl.className='doc';
      const hRow = document.createElement('div'); hRow.className='h';
      hRow.innerHTML = `<b>${esc(entry.name)}</b><span class="cd">${esc(entry.date)}</span>`;

      if (EDIT_MODE) {
        const dctrl = document.createElement('div'); dctrl.className='edit-ctrl';
        const bed = document.createElement('button'); bed.className='eb'; bed.textContent='✏️';
        bed.onclick = () => editDocEntry(title, ei);
        const bdd = document.createElement('button'); bdd.className='eb del'; bdd.textContent='🗑';
        bdd.onclick = () => { if(confirm('Remover?')) { DATA.docs[title].splice(ei,1); setDirty(); renderAll(); } };
        dctrl.append(bed, bdd);
        hRow.appendChild(dctrl);
      }
      docEl.appendChild(hRow);

      const small = document.createElement('small'); small.textContent = entry.info || '';
      docEl.appendChild(small);

      // Anexos do documento
      docEl.appendChild(makeAttachmentsEl(entry.id));

      b.appendChild(docEl);
    });
    sec.appendChild(b);
    root.appendChild(sec);
  });

  if (EDIT_MODE) {
    const addSec = document.createElement('button');
    addSec.className = 'eb add';
    addSec.style.cssText = 'display:block;margin:0 auto;padding:10px 20px;font-size:13px';
    addSec.textContent = '+ Nova categoria de documentos';
    addSec.onclick = () => addDocSection();
    root.appendChild(addSec);
  }
}

function editDocEntry(section, idx) {
  const e = DATA.docs[section][idx];
  showModal(`
    <div class="modal-head"><h2>Editar Documento</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Nome','name',e.name)}
    ${field('Data','date',e.date)}
    ${textarea('Informações','info',e.info||'')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveDocEntry('${esc(section)}',${idx})">Salvar</button>
    </div>`);
}

function saveDocEntry(section, idx) {
  const f = readForm();
  DATA.docs[section][idx] = {...DATA.docs[section][idx], name:f.name, date:f.date, info:f.info};
  closeModal(); setDirty(); renderAll();
}

function addDocEntry(section) {
  showModal(`
    <div class="modal-head"><h2>Novo Documento</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Nome','name','')}
    ${field('Data','date','')}
    ${textarea('Informações','info','')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveNewDocEntry('${esc(section)}')">Adicionar</button>
    </div>`);
}

function saveNewDocEntry(section) {
  const f = readForm();
  DATA.docs[section].push({id: mkId('d'), name:f.name, date:f.date, info:f.info});
  closeModal(); setDirty(); renderAll();
}

function addDocSection() {
  showModal(`
    <div class="modal-head"><h2>Nova Categoria</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Nome da categoria','title','')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveNewDocSection()">Criar</button>
    </div>`);
}

function saveNewDocSection() {
  const f = readForm();
  if (!f.title) return;
  DATA.docs[f.title] = [];
  closeModal(); setDirty(); renderAll();
}

/* =====================================================================
   FILE UPLOAD
   ===================================================================== */
let _uploadDocId = null;

function triggerUpload(docId) {
  _uploadDocId = docId;
  const fi = document.getElementById('file-input');
  fi.value = '';
  fi.click();
}

document.getElementById('file-input').onchange = async function() {
  const file = this.files[0];
  if (!file || !_uploadDocId) return;

  // Toast de progresso
  const toast = document.createElement('div');
  toast.style.cssText = 'position:fixed;bottom:90px;left:50%;transform:translateX(-50%);background:var(--ink);color:#fff;padding:10px 18px;border-radius:10px;font-size:13px;z-index:200;font-family:var(--mono)';
  toast.textContent = '⏳ Enviando ' + file.name + '...';
  document.body.appendChild(toast);

  try {
    await apiUpload(file, _uploadDocId);
    toast.textContent = '✅ Arquivo enviado!';
    setTimeout(() => toast.remove(), 2000);
    renderAll();
  } catch(e) {
    toast.style.background = 'var(--red)';
    toast.textContent = '❌ ' + e.message;
    setTimeout(() => toast.remove(), 4000);
  }
};

/* =====================================================================
   RENDER: GASTOS
   ===================================================================== */
function renderGastos() {
  const root = document.getElementById('v-gastos'); root.innerHTML = '';
  const total = DATA.budget.reduce((s, x) => s + Number(x.value), 0);
  const rate  = Number(DATA.rate) || 5.85;

  // KPI
  const k = document.createElement('div'); k.className='kpi';
  k.innerHTML = `
    <div class="lab">Orçamento estimado</div>
    <div class="big">${fmt(total)}</div>
    <div class="sub">≈ € ${Math.round(total/rate).toLocaleString('pt-BR')} · cotação R$ ${rate.toFixed(2)}
      ${EDIT_MODE ? `<button onclick="editRate()" style="margin-left:10px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);color:#fff;padding:2px 8px;border-radius:6px;font-size:11px;cursor:pointer;font-family:var(--mono)">✏️ Cotação</button>` : ''}
    </div>`;
  root.appendChild(k);

  const sec = document.createElement('div'); sec.className='sec';
  const h3 = document.createElement('h3'); h3.textContent = 'Por categoria'; sec.appendChild(h3);
  const b = document.createElement('div'); b.className='sec-body';

  DATA.budget.forEach((item, bi) => {
    const bar = document.createElement('div'); bar.className='bar';
    bar.innerHTML = `<span>${esc(item.name)}</span><span class="v">${fmt(item.value)}</span>`;
    if (EDIT_MODE) {
      const bctrl = document.createElement('div'); bctrl.className='edit-ctrl';
      const beb = document.createElement('button'); beb.className='eb'; beb.textContent='✏️';
      beb.onclick = () => editBudgetItem(bi);
      const bdb = document.createElement('button'); bdb.className='eb del'; bdb.textContent='🗑';
      bdb.onclick = () => { if(confirm('Remover item?')) { DATA.budget.splice(bi,1); setDirty(); renderAll(); } };
      bctrl.append(beb, bdb);
      bar.appendChild(bctrl);
    }
    b.appendChild(bar);
  });

  const total_bar = document.createElement('div'); total_bar.className='bar';
  total_bar.innerHTML = `<span><b>Total</b></span><span class="v"><b>${fmt(total)}</b></span>`;
  b.appendChild(total_bar);
  sec.appendChild(b);
  root.appendChild(sec);

  if (EDIT_MODE) {
    const addBudget = document.createElement('button');
    addBudget.className = 'eb add';
    addBudget.style.cssText = 'display:block;margin:12px auto;padding:10px 20px;font-size:13px';
    addBudget.textContent = '+ Adicionar categoria';
    addBudget.onclick = () => editNewBudgetItem();
    root.appendChild(addBudget);
  }

  root.appendChild(Object.assign(document.createElement('div'), {
    className:'note',
    textContent:'Valores do orçamento. Clique em ✏️ para editar qualquer categoria.'
  }));
}

function editRate() {
  showModal(`
    <div class="modal-head"><h2>Cotação EUR/BRL</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('R$ por € (ex: 5.85)','rate', DATA.rate, 'number')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveRate()">Salvar</button>
    </div>`);
}

function saveRate() {
  const f = readForm();
  DATA.rate = parseFloat(f.rate) || DATA.rate;
  closeModal(); setDirty(); renderAll();
}

function editBudgetItem(bi) {
  const item = DATA.budget[bi];
  showModal(`
    <div class="modal-head"><h2>Editar Categoria</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Categoria','name',item.name)}
    ${field('Valor (R$)','value',item.value,'number')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveBudgetItem(${bi})">Salvar</button>
    </div>`);
}

function saveBudgetItem(bi) {
  const f = readForm();
  DATA.budget[bi] = {id: DATA.budget[bi].id, name: f.name, value: parseFloat(f.value)||0};
  closeModal(); setDirty(); renderAll();
}

function editNewBudgetItem() {
  showModal(`
    <div class="modal-head"><h2>Nova Categoria</h2><button class="close-btn" onclick="closeModal()">✕</button></div>
    ${field('Categoria','name','')}
    ${field('Valor (R$)','value','','number')}
    <div class="modal-foot">
      <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
      <button class="btn-primary" onclick="saveNewBudgetItem()">Adicionar</button>
    </div>`);
}

function saveNewBudgetItem() {
  const f = readForm();
  DATA.budget.push({id: mkId('b'), name: f.name, value: parseFloat(f.value)||0});
  closeModal(); setDirty(); renderAll();
}

/* =====================================================================
   NAV + INIT
   ===================================================================== */
function renderAll() {
  renderRoteiro(); renderChecklist(); renderDocs(); renderGastos();
}

document.querySelectorAll('nav button').forEach(btn => {
  btn.onclick = () => {
    const go = btn.dataset.go;
    document.querySelectorAll('nav button').forEach(b => b.classList.toggle('active', b === btn));
    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
    document.getElementById('v-' + go).classList.add('active');
    document.getElementById('hd-title').textContent = {roteiro:'Roteiro da Viagem',checklist:'Checklist',docs:'Documentos',gastos:'Gastos'}[go];
    window.scrollTo(0,0);
  };
});

// Init
apiLoad().then(() => { renderAll(); });
</script>
</body>
</html>
