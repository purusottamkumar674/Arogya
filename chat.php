<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Q&A Chat Box – Pure HTML/CSS/JS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#0b1220;
      --card:#121a2b;
      --muted:#6b7893;
      --accent:#4f7cff;
      --accent-2:#9b6bff;
      --ring:#20315b;
      --user:#2b8a3e;
      --bot:#1f6feb;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial;
      background: radial-gradient(1200px 800px at 100% -10%, rgba(79,124,255,.18), transparent 50%),
                  radial-gradient(900px 700px at -10% 110%, rgba(155,107,255,.18), transparent 55%),
                  var(--bg);
      color:#e9eefc;
    }

    .wrap{
      max-width: 980px;
      margin: 24px auto;
      padding: 16px;
    }

    .chat-card{
      background: linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
      backdrop-filter: blur(6px);
      border: 1px solid rgba(255,255,255,.08);
      box-shadow: 0 10px 30px rgba(0,0,0,.35);
      border-radius: 20px;
      overflow: hidden;
    }

    .chat-header{
      display:flex;
      align-items:center;
      gap:12px;
      padding:14px 16px;
      border-bottom: 1px solid rgba(255,255,255,.08);
      background: linear-gradient(90deg, rgba(79,124,255,.15), rgba(155,107,255,.12));
    }
    .chat-header .dot{
      width:10px; height:10px; border-radius:50%;
      background: var(--accent);
      box-shadow: 0 0 0 3px rgba(79,124,255,.25), 0 0 12px rgba(79,124,255,.6);
    }
    .chat-title{font-weight:600; letter-spacing:.2px}
    .chipbar{
      display:flex; flex-wrap:wrap; gap:8px; padding:10px 14px; border-bottom:1px solid rgba(255,255,255,.06);
      background: rgba(255,255,255,.02);
    }
    .chip{
      padding:8px 12px; border:1px solid rgba(255,255,255,.12); border-radius:999px; font-size:12px; color:#cdd6f6; cursor:pointer;
      transition: .2s ease; user-select:none; backdrop-filter: blur(4px);
    }
    .chip:hover{ transform: translateY(-1px); border-color: rgba(79,124,255,.6); box-shadow: 0 6px 18px rgba(79,124,255,.15) }

    .messages{
      height: min(62vh, 560px);
      overflow:auto; padding:16px; scroll-behavior:smooth; background: linear-gradient(180deg, rgba(255,255,255,.01), rgba(255,255,255,.02));
    }

    .msg{ display:flex; gap:10px; margin:10px 0; align-items:flex-end }
    .msg .avatar{ width:34px; height:34px; border-radius:50%; display:grid; place-items:center; flex:0 0 auto }
    .msg.user .avatar{ background: rgba(43,138,62,.15); border:1px solid rgba(43,138,62,.35); }
    .msg.bot  .avatar{ background: rgba(31,111,235,.15); border:1px solid rgba(31,111,235,.35); }
    .msg .bubble{
      padding:10px 12px; border-radius:14px; line-height:1.45; max-width: 78%; position:relative;
      border:1px solid rgba(255,255,255,.08); background: rgba(255,255,255,.03);
    }
    .msg.user .bubble{ background: rgba(43,138,62,.08); border-color: rgba(43,138,62,.35)}
    .msg.bot  .bubble{ background: rgba(31,111,235,.07); border-color: rgba(31,111,235,.35)}
    .time{ font-size:10px; color:var(--muted); margin-top:4px }

    .typing{ display:inline-flex; gap:4px; align-items:center }
    .typing span{ width:6px; height:6px; border-radius:50%; background: #a7b5d6; animation: blink 1.2s infinite ease-in-out }
    .typing span:nth-child(2){ animation-delay: .15s }
    .typing span:nth-child(3){ animation-delay: .3s }
    @keyframes blink{ 0%, 80%, 100%{ opacity:.25; transform: translateY(0)} 40%{ opacity:1; transform: translateY(-2px)} }

    .chat-input{
      display:flex; gap:10px; padding:12px; border-top:1px solid rgba(255,255,255,.08); background: rgba(255,255,255,.02)
    }
    .text-inp{
      flex:1; display:flex; align-items:center; gap:8px; background: rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.12);
      border-radius:14px; padding:8px 12px; transition:.2s ease; box-shadow: inset 0 0 0 1px transparent;
    }
    .text-inp:focus-within{ box-shadow: inset 0 0 0 1px var(--ring) }
    textarea{
      flex:1; background:transparent; color:#e9eefc; resize:none; border:0; outline:0; max-height:120px; height:38px; line-height:1.4;
    }
    .btn{
      appearance:none; border:0; cursor:pointer; padding:10px 14px; border-radius:12px; font-weight:600; color:white;
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      box-shadow: 0 8px 22px rgba(79,124,255,.35);
      transition: .18s ease;
    }
    .btn:hover{ transform: translateY(-1px); filter: saturate(1.1) }
    .btn:active{ transform: translateY(0) scale(.98) }

    .tools{
      display:flex; gap:8px; align-items:center; margin-left:8px;
    }
    .tool{ font-size:12px; color:#cbd5f6; opacity:.85; cursor:pointer; user-select:none; padding:6px 10px; border-radius:999px; border:1px solid rgba(255,255,255,.1)}
    .tool:hover{ opacity:1; border-color: rgba(79,124,255,.6) }

    .empty{ text-align:center; color:#aab6de; padding:40px 16px }
    .empty h3{ margin:8px 0 2px; font-weight:600 }
    .empty p{ margin:0; font-size:13px; color:#8fa0cd }

    @media (max-width: 520px){
      .messages{ height: 65vh }
      .msg .bubble{ max-width: 84% }
      .tools{ display:none }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="chat-card">
      <div class="chat-header">
        <div class="dot"></div>
        <div>
          <div class="chat-title">Smart Q&A Chat</div>
          <div style="font-size:12px; color:#c3ceef">AI Chat Bok</div>
        </div>
        <div style="margin-left:auto; display:flex; gap:8px">
          <span class="tool" id="clearChat">Clear</span>
          <span class="tool" id="exportChat">Export .txt</span>
        </div>
      </div>

      <div class="chipbar" id="chipbar"></div>

      <div class="messages" id="messages">
        <div class="empty" id="empty">
          <h3>Namaste! 👋</h3>
          <p>Apna sawaal type kijiye. Example chips upar diye gaye hain.</p>
        </div>
      </div>

      <div class="chat-input">
        <div class="text-inp">
          <textarea id="input" placeholder="Yahan likhiye… (Enter = Send, Shift+Enter = New line)"></textarea>
        </div>
        <button class="btn" id="send">Send</button>
      </div>
    </div>
  </div>

  <script>
    /**
     * Minimal client‑side Q&A bot
     * - Keyword + fuzzy (bigram Dice) matching
     * - Typing indicator
     * - LocalStorage history
     * - Export .txt
     *
     * 👉 Add/modify your own Q&A below in `knowledgeBase`.
     */

    const knowledgeBase = [
      {
        q: "Namaste / Hello",
        a: "Namaste! Main aapka chhota sa Q&A bot hoon. Mujhse HTML, CSS, JS, ya general questions puchhiye ✨",
        keywords: ["hi","hello","namaste","hey","yo","good morning","good evening","good night"]
      },
      {
        q: "Aap kya kar sakte ho?",
        a: "Main chhote-chhote sawaalon ka jawaab local knowledge se deta hoon. Internet access ya server ki zarurat nahi hai. Aap apne projects ke hisaab se niche code me Q&A badha sakte ho.",
        keywords: ["kya kar sakte","help","capabilities","feature","how work","kaise kaam"]
      },
      {
        q: "Time / Date",
        a: () => {
          const d = new Date();
          return `Aaj ki tareekh ${d.toLocaleDateString()} aur waqt ${d.toLocaleTimeString()} hai.`;
        },
        keywords: ["time","waqt","date","tareekh","samay"]
      },
      {
        q: "HTML kya hai?",
        a: "HTML (HyperText Markup Language) web pages ka structure batata hai—headings, paragraphs, images, links, forms, etc.",
        keywords: ["html","hypertext","markup","tag","element"]
      },
      {
        q: "CSS kya hai?",
        a: "CSS styling ke liye hota hai—colors, layout, spacing, animations, responsive design, etc.",
        keywords: ["css","style","stylesheet","responsive","media query"]
      },
      {
        q: "JavaScript kya hai?",
        a: "JavaScript web page ko interactive banata hai—events handle karna, data process karna, DOM manipulate karna, etc.",
        keywords: ["javascript","js","event","function","dom"]
      },
      {
        q: "Getting started tips",
        a: `Quick Start: \n1) index.html banao. \n2) <link> se CSS jodo. \n3) <script> se JS jodo. \n4) Developer Tools (F12) me console errors check karo.`,
        keywords: ["start","shuru","begin","how to make website","project"]
      },
      {
        q: "Contact / Thanks",
        a: "Shukriya! Agar aapko code pasand aaye to Q&A list me apne custom questions add karna na bhoolein.",
        keywords: ["thanks","dhanyavaad","bye","goodbye","see you","contact"]
      },
    ];

    // ----- Utility: Bigram Dice similarity (0..1) -----
    function diceCoefficient(a, b){
      a = normalize(a); b = normalize(b);
      if(!a || !b) return 0;
      const bigrams = s => {
        const arr = []; for(let i=0;i<s.length-1;i++){ arr.push(s.slice(i,i+2)); } return arr;
      };
      const A = bigrams(a); const B = bigrams(b);
      if(!A.length || !B.length) return 0;
      let matches = 0; const bset = new Map();
      for(const bg of B){ bset.set(bg, (bset.get(bg)||0)+1); }
      for(const bg of A){ const c=bset.get(bg)||0; if(c>0){ matches++; bset.set(bg,c-1);} }
      return (2*matches)/(A.length + B.length);
    }

    // ----- Normalize text -----
    function normalize(s){
      return String(s).toLowerCase().replace(/[^\p{L}\p{N}\s]/gu, " ").replace(/\s+/g, " ").trim();
    }

    // ----- Find best answer from KB -----
    function findAnswer(userText){
      const text = normalize(userText);
      let best = {score:0, item:null, why:""};
      for(const item of knowledgeBase){
        const keyScore = (item.keywords||[]).reduce((acc,k)=> Math.max(acc, diceCoefficient(text, k)), 0);
        const qScore   = diceCoefficient(text, item.q);
        const score = Math.max(keyScore, qScore);
        if(score > best.score){ best = {score, item, why: score===keyScore?"keyword":"q-sim"}; }
      }
      if(best.item){
        const ans = (typeof best.item.a === 'function') ? best.item.a() : best.item.a;
        return {answer: ans, score: best.score};
      }
      return {answer: null, score: 0};
    }

    // ----- DOM helpers -----
    const el = sel => document.querySelector(sel);
    const messages = el('#messages');
    const input = el('#input');
    const sendBtn = el('#send');
    const empty = el('#empty');

    function timeNow(){
      return new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
    }

    function makeMsg(role, html){
      const row = document.createElement('div'); row.className = `msg ${role}`;
      const av = document.createElement('div'); av.className = 'avatar';
      av.textContent = role === 'user' ? '🙋' : '🤖';
      const bub = document.createElement('div'); bub.className = 'bubble'; bub.innerHTML = html;
      const t = document.createElement('div'); t.className = 'time'; t.textContent = timeNow();
      const wrap = document.createElement('div'); wrap.appendChild(bub); wrap.appendChild(t);
      row.appendChild(av); row.appendChild(wrap);
      return row;
    }

    function addTyping(){
      const row = document.createElement('div'); row.className = 'msg bot typing-row';
      row.innerHTML = `
        <div class="avatar">🤖</div>
        <div>
          <div class="bubble"><span class="typing"><span></span><span></span><span></span></span></div>
          <div class="time">typing…</div>
        </div>`;
      messages.appendChild(row); scrollBottom();
      return row;
    }

    function scrollBottom(){ messages.scrollTop = messages.scrollHeight; }

    // ----- Storage -----
    const STORAGE_KEY = 'qa_chat_history_v1';
    function saveHistory(){ localStorage.setItem(STORAGE_KEY, messages.innerHTML); }
    function restoreHistory(){ const h = localStorage.getItem(STORAGE_KEY); if(h){ messages.innerHTML = h; empty?.remove?.(); } }

    // ----- Quick chips -----
    const chipbar = el('#chipbar');
    const samplePrompts = [
      'HTML kya hai?',
      'CSS ka use kya hai?',
      'JavaScript kya karta hai?',
      'Aaj ka time?',
      'Aap kya kar sakte ho?',
    ];
    samplePrompts.forEach(t => {
      const c = document.createElement('span'); c.className='chip'; c.textContent=t; c.addEventListener('click', ()=>{
        input.value = t; sendMsg();
      }); chipbar.appendChild(c);
    });

    // ----- Export -----
    function exportTxt(){
      const plain = Array.from(messages.querySelectorAll('.msg .bubble')).map(x=> x.textContent).join('\n\n');
      const blob = new Blob([plain], {type:'text/plain'});
      const a = document.createElement('a'); a.href = URL.createObjectURL(blob);
      a.download = `chat_${Date.now()}.txt`; a.click(); URL.revokeObjectURL(a.href);
    }

    // ----- Main send flow -----
    function sendMsg(){
      const raw = input.value.trim(); if(!raw) return;
      if(empty) empty.remove();
      messages.appendChild(makeMsg('user', escapeHtml(raw)));
      input.value = ''; input.style.height='38px';
      const typingRow = addTyping();

      // Simulate thinking delay
      setTimeout(()=>{
        const {answer, score} = findAnswer(raw);
        typingRow.remove();
        let reply;
        if(answer){
          reply = answer;
          if(score < 0.25){ reply += "\n\n(ℹ️ Note: yeh approximate match hai, exact nahi.)" }
        } else {
          reply = `Maaf kijiye, mujhe samajh nahi aaya. \n\nAap in topics par puchh sakte hain: HTML, CSS, JavaScript, time/date, project start tips.\n\n👉 Apne use-case ke hisaab se is file me \"knowledgeBase\" array me aur Q&A add kar lijiye.`;
        }
        messages.appendChild(makeMsg('bot', escapeHtml(reply)));
        scrollBottom(); saveHistory();
      }, 450 + Math.random()*600);
    }

    // Escape basic HTML (so user text safe rahe)
    function escapeHtml(s){
      return s.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;');
    }

    // ----- Events -----
    sendBtn.addEventListener('click', sendMsg);
    input.addEventListener('keydown', (e)=>{
      if(e.key === 'Enter' && !e.shiftKey){ e.preventDefault(); sendMsg(); }
    });
    input.addEventListener('input', ()=>{
      input.style.height = '38px';
      input.style.height = Math.min(120, input.scrollHeight) + 'px';
    });
    document.getElementById('clearChat').addEventListener('click', ()=>{
      messages.innerHTML = ''; localStorage.removeItem(STORAGE_KEY);
      messages.appendChild(Object.assign(document.createElement('div'),{className:'empty', id:'empty', innerHTML:'<h3>Namaste! 👋</h3><p>Apna sawaal type kijiye. Example chips upar diye gaye hain.</p>'}));
    });
    document.getElementById('exportChat').addEventListener('click', exportTxt);

    // Restore previous session
    restoreHistory();

  </script>
</body>
</html>
