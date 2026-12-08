<?php
// ai.php
// Replace the API_URL value below with your real AI API endpoint.
// The file uses client-side Web Speech APIs (SpeechRecognition & SpeechSynthesis)
// and will POST transcribed/typed text to the API_URL as JSON for processing.
// Save ai.jpg (provided) in the same folder as this file so background displays correctly.
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AI Voice Assistant & Google Search</title>
  <style>
    /* Full-bleed background with subtle vignette */
    html,body{
      height:100%;
      margin:0;
      font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      background:
        linear-gradient(180deg, rgba(0,0,0,0.35), rgba(0,0,0,0.55)),
        url('ai.jpg') center/cover no-repeat;
      color: #e6fff2;
    }
    .container{
      min-height:100%;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:3rem;
      box-sizing:border-box;
    }
    .card{
      width:100%;
      max-width:920px;
      background: linear-gradient(135deg, rgba(3,43,23,0.65), rgba(0,0,0,0.35));
      border-radius:18px;
      box-shadow: 0 12px 40px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.02);
      padding:28px;
      backdrop-filter: blur(6px) saturate(120%);
      border: 1px solid rgba(255,255,255,0.03);
    }
    h1{
      margin:0 0 8px 0;
      font-size:1.6rem;
      letter-spacing:0.6px;
      color:#bfffd6;
      display:flex;
      align-items:center;
      gap:12px;
    }
    p.lead{ margin:0 0 18px 0; opacity:0.9; color:#cfeee0;}
    .controls{
      display:flex;
      gap:12px;
      align-items:center;
      margin-bottom:14px;
      flex-wrap:wrap;
    }
    input[type="text"]{
      flex:1 1 420px;
      min-width:180px;
      padding:12px 14px;
      border-radius:12px;
      border: none;
      outline: none;
      font-size:1rem;
      background: rgba(255,255,255,0.03);
      color: #eafff2;
      box-shadow: inset 0 -6px 18px rgba(0,0,0,0.3);
    }
    .btn{
      display:inline-flex;
      align-items:center;
      gap:10px;
      padding:10px 14px;
      border-radius:10px;
      border:none;
      cursor:pointer;
      font-weight:600;
      font-size:0.95rem;
      background: linear-gradient(90deg,#12c48b33,#00ff9d22);
      color:#012a1a;
      transition: transform .12s ease, box-shadow .12s ease;
      box-shadow: 0 6px 20px rgba(0,0,0,0.35);
    }
    .btn:active{ transform: translateY(1px) scale(.995); }
    .mic{
      width:56px;
      height:56px;
      border-radius:14px;
      background: linear-gradient(180deg, rgba(0,0,0,0.2), rgba(255,255,255,0.02));
      display:grid;
      place-items:center;
      font-size:1.2rem;
      color:#bfffd6;
      border:1px solid rgba(255,255,255,0.03);
      cursor:pointer;
      box-shadow: 0 8px 24px rgba(0,0,0,0.5);
    }
    .status{
      margin-left:12px;
      font-size:0.95rem;
      opacity:0.9;
    }
    .response{
      margin-top:18px;
      padding:14px;
      border-radius:12px;
      background: rgba(0,0,0,0.2);
      color:#e7ffef;
      line-height:1.5;
      min-height:56px;
    }
    footer{ margin-top:16px; text-align:right; color:#9fd9b4; font-size:0.85rem; opacity:0.9;}
    .small { font-size:0.85rem; opacity:0.9; }
    @media (max-width:640px){
      .controls{ flex-direction:column; align-items:stretch; }
      .mic{ width:100%; height:48px; }
      .btn{ width:100%; justify-content:center; }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card" role="main" aria-label="AI Voice Assistant">
      <h1>AI Voice Assistant <span style="font-size:0.8rem; opacity:0.8">— talk or type</span></h1>
      <p class="lead">Use the microphone to speak, send requests to your API, or search Google directly from the box below.</p>

      <div class="controls">
        <input id="query" type="text" placeholder="Say something or type a question..." aria-label="Query input" />
        <button id="searchBtn" class="btn" title="Search on Google">🔎 Search Google</button>
        <div id="micBtn" class="mic" title="Start/Stop voice capture" role="button" aria-pressed="false">🎤</div>
        <div id="speakBtn" class="btn" title="Play AI response">🔊 Speak</div>
        <div class="status small" id="status">Idle</div>
      </div>

      <div class="response" id="response" aria-live="polite">AI response / API output will appear here.</div>

      <footer>
        <span class="small">Tip: Allow microphone permissions. Replace the API_URL variable in the source with your real endpoint.</span>
      </footer>
    </div>
  </div>

<script>
/* ----------------------------
   Configuration - replace the API_URL with your real endpoint
   Example: const API_URL = 'https://yourdomain.com/api/ai-voice';
----------------------------- */
const API_URL = 'https://api.example.com/ai'; // <<-- replace with your API URL

// UI elements
const queryEl = document.getElementById('query');
const searchBtn = document.getElementById('searchBtn');
const micBtn = document.getElementById('micBtn');
const statusEl = document.getElementById('status');
const responseEl = document.getElementById('response');
const speakBtn = document.getElementById('speakBtn');

let recognition;
let listening = false;
let lastApiText = '';

function setStatus(txt){
  statusEl.textContent = txt;
}

// Google search in a new tab
searchBtn.addEventListener('click', () => {
  const q = encodeURIComponent(queryEl.value.trim());
  if(!q) return setStatus('Type or speak first.');
  const url = 'https://www.google.com/search?q=' + q;
  window.open(url, '_blank');
  setStatus('Opened Google search');
});

// Initialize Web Speech Recognition (if available)
function initRecognition(){
  const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
  if(!SpeechRecognition){
    setStatus('Speech recognition not supported in this browser.');
    micBtn.style.opacity = 0.6;
    return;
  }
  recognition = new SpeechRecognition();
  recognition.lang = 'en-US';
  recognition.interimResults = false;
  recognition.maxAlternatives = 1;

  recognition.onstart = () => {
    listening = true;
    micBtn.setAttribute('aria-pressed','true');
    micBtn.style.transform = 'scale(1.02)';
    setStatus('Listening...');
  };
  recognition.onresult = (ev) => {
    const transcript = ev.results[0][0].transcript;
    queryEl.value = transcript;
    setStatus('Captured: ' + transcript);
    // Optionally auto-send to API
    // sendToApi(transcript);
  };
  recognition.onend = () => {
    listening = false;
    micBtn.setAttribute('aria-pressed','false');
    micBtn.style.transform = '';
    if(statusEl.textContent === 'Listening...') setStatus('Idle');
  };
  recognition.onerror = (ev) => {
    console.error('Recognition error', ev);
    setStatus('Error: ' + (ev.error || 'unknown'));
  };
}

micBtn.addEventListener('click', () => {
  if(!recognition) { initRecognition(); if(!recognition) return; }
  if(!listening){
    try { recognition.start(); } catch(e) { console.warn(e); }
  } else {
    recognition.stop();
  }
});

// Send the text to your API and display result
async function sendToApi(text){
  if(!API_URL || API_URL.includes('example.com')) {
    responseEl.textContent = 'API_URL is still the placeholder. Please update API_URL in the file to call your AI endpoint.';
    setStatus('API not configured');
    return;
  }
  setStatus('Sending to API...');
  responseEl.textContent = 'Waiting for API...';
  try {
    const payload = { text: text };
    const r = await fetch(API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    if(!r.ok) throw new Error('API returned ' + r.status);
    const data = await r.json();
    // Expecting API to return something like: { reply: "..." }
    const reply = data.reply || data.output || JSON.stringify(data);
    lastApiText = String(reply);
    responseEl.textContent = lastApiText;
    setStatus('API response received');
  } catch(err){
    console.error(err);
    responseEl.textContent = 'API error: ' + (err.message || err);
    setStatus('API error');
  }
}

// Speak the last response (or typed query) using SpeechSynthesis
speakBtn.addEventListener('click', () => {
  const text = lastApiText || queryEl.value.trim();
  if(!text) return setStatus('Nothing to speak');
  const utter = new SpeechSynthesisUtterance(text);
  // You can customize voice and rate here:
  utter.rate = 1.0;
  utter.pitch = 1.0;
  speechSynthesis.cancel();
  speechSynthesis.speak(utter);
  setStatus('Speaking...');
  utter.onend = () => setStatus('Idle');
});

// Double-action: search + send to API on Enter
queryEl.addEventListener('keydown', (e) => {
  if(e.key === 'Enter'){
    const val = queryEl.value.trim();
    if(!val) return;
    // fire both: Google search in a new tab and API call
    window.open('https://www.google.com/search?q=' + encodeURIComponent(val), '_blank');
    sendToApi(val);
  }
});

// Optional: small keyboard shortcut: Ctrl+M to toggle microphone
document.addEventListener('keydown', (e) => {
  if(e.ctrlKey && e.key.toLowerCase() === 'm'){
    micBtn.click();
  }
});

// Initialize recognition if supported
initRecognition();

// If user wants to explicitly "send" to API via context menu
queryEl.addEventListener('input', () => {
  // clear previous response when editing
  lastApiText = '';
  responseEl.textContent = 'AI response / API output will appear here.';
});
</script>
</body>
</html>
