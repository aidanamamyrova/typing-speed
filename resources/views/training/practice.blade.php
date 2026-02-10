@extends('layouts.app')

@section('title', 'Тренировка — Практика')
@section('description', 'Практика слепого набора: таймер, WPM, точность, ошибки и сохранение результата.')

@push('styles')
<style>
    .wrap{ max-width: 1120px; margin: 0 auto; }
    .top{
        display:flex; align-items:flex-end; justify-content:space-between; gap:16px; flex-wrap:wrap;
        margin-bottom: 16px;
    }
    .title{ margin:0; font-size:34px; letter-spacing:-.4px; }
    .sub{ margin:6px 0 0; color:#6b7280; max-width: 820px; line-height:1.55; }

    .nav{ display:flex; gap:10px; flex-wrap:wrap; }
    .pill-link{
        display:inline-flex; align-items:center; gap:10px;
        padding: 10px 14px; border-radius:999px;
        background:#fff; border:1px solid #e5e7eb; color:#111827;
        font-weight:900; box-shadow: 0 12px 26px rgba(0,0,0,0.06);
        transition:.15s ease; white-space:nowrap;
    }
    .pill-link:hover{ transform: translateY(-1px); border-color:#c4b5fd; }
    .pill-link.is-active{ border-color:#8b5cf6; box-shadow: 0 18px 36px rgba(139,92,246,0.18); }

    .grid{
        display:grid;
        grid-template-columns: 1.35fr .65fr;
        gap: 18px;
        align-items:start;
    }
    @media (max-width: 980px){ .grid{ grid-template-columns: 1fr; } }

    .panel{
        background:#fff;
        border-radius: 18px;
        border:1px solid rgba(0,0,0,0.06);
        box-shadow: 0 18px 40px rgba(0,0,0,0.08);
        padding: 18px;
    }

    /* text */
    .textbox{
        padding: 16px;
        border-radius: 16px;
        border: 1px solid #eef2ff;
        background: linear-gradient(180deg, #fbfbff, #ffffff);
    }
    .text-head{
        display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap;
        margin-bottom: 10px;
    }
    .text-title{ font-weight:900; }
    .small-muted{ color:#6b7280; font-size:12px; font-weight:900; }

    .target{
        font-size: 18px;
        line-height: 1.75;
        letter-spacing: .15px;
        user-select:none;
        word-break: break-word;
    }
    .ch{ padding: 1px 0; border-radius: 6px; }
    .ch.ok{ color:#111827; }
    .ch.bad{
        background: #fee2e2;
        color:#991b1b;
        box-shadow: inset 0 0 0 1px rgba(239,68,68,0.25);
    }
    .ch.cur{
        background: #ede9fe;
        box-shadow: inset 0 0 0 1px rgba(139,92,246,0.35);
    }
    .ch.sp{ padding:0 2px; }

    .inputbox{ margin-top: 12px; }
    textarea{
        width:100%;
        min-height: 120px;
        resize: vertical;
        padding: 14px;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        outline:none;
        font-size: 16px;
        line-height: 1.6;
        background:#fff;
    }
    textarea:focus{
        border-color:#7c3aed;
        box-shadow: 0 0 0 3px rgba(124,58,237,0.12);
    }

    /* controls */
    .controls{
        display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;
        margin-top: 12px;
    }
    .left-controls{ display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
    .seg{
        display:inline-flex;
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius: 14px;
        overflow:hidden;
    }
    .seg button{
        border:none; background:transparent;
        padding:10px 12px; cursor:pointer;
        font-weight:900; color:#111827; transition:.12s ease;
    }

    .level-btn.is-on{ background:#ede9fe; color:#4c1d95; }
    .seg button.is-on{ background:#ede9fe; color:#4c1d95; }

    .btn-soft{
        padding: 10px 12px;
        border-radius: 14px;
        border:1px solid #e5e7eb;
        background:#fff;
        font-weight:900;
        cursor:pointer;
        box-shadow: 0 12px 26px rgba(0,0,0,0.06);
        transition:.15s ease;
        white-space:nowrap;
    }
    .btn-soft:hover{ transform: translateY(-1px); border-color:#c4b5fd; }

    .btn{
        display:inline-block;
        padding: 12px 18px;
        background: #8b5cf6;
        color:#fff;
        border-radius: 999px;
        font-size: 15px;
        font-weight: 900;
        border:none;
        cursor:pointer;
        box-shadow: 0 18px 36px rgba(139,92,246,0.35);
        transition: 0.15s ease;
    }
    .btn:hover{ background:#7c3aed; transform: translateY(-1px); }
    .btn-danger{
        background:#ef4444;
        box-shadow: 0 18px 36px rgba(239,68,68,0.22);
    }
    .btn-danger:hover{ background:#dc2626; }

    /* right stats */
    .kpis{
        display:grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .kpi{
        padding: 14px;
        border-radius: 16px;
        background: #fff;
        border:1px solid #e5e7eb;
        box-shadow: 0 10px 22px rgba(0,0,0,0.06);
    }
    .k{ color:#6b7280; font-size:12px; font-weight:900; margin-bottom:6px; }
    .v{ font-size:22px; font-weight:900; letter-spacing:-.2px; }

    .big{
        margin-top: 12px;
        padding: 14px;
        border-radius: 16px;
        border: 1px solid #eef2ff;
        background: linear-gradient(180deg, #fbfbff, #ffffff);
    }
    .big h3{ margin:0 0 8px; font-size:16px; }
    .muted{ color:#6b7280; font-size:13px; line-height:1.55; margin:0; }

    .tip{
        margin-top: 10px;
        padding: 12px;
        border-radius: 14px;
        border:1px solid #e5e7eb;
        background:#fff;
        color:#6b7280;
        font-size:13px;
        line-height:1.55;
    }

    .row{
        display:flex; align-items:center; justify-content:space-between; gap:10px;
        margin-top: 10px;
        font-weight:900;
    }
    .row span{ color:#6b7280; font-weight:800; }
</style>
@endpush

@section('content')
<div class="wrap">

    <div class="top">
        <div>
            <h1 class="title">Тренировка — Практика</h1>
            <p class="sub">
                Нажми “Старт” и печатай текст. Мы считаем WPM, точность и ошибки.
                После “Завершить” результат сохранится и появится в “Статистика”.
            </p>
        </div>

        <div class="nav">
            <a class="pill-link" href="{{ route('training') }}">📊 Статистика</a>
            <a class="pill-link is-active" href="{{ route('training.practice') }}">⌨️ Практика</a>
            <a class="pill-link" href="{{ route('training.games') }}">🎮 Игры</a>
        </div>
    </div>

    <div class="grid">
        <!-- LEFT: text + input -->
        <div class="panel">
            <div class="textbox">
                <div class="text-head">
                    <div class="text-title">Текст для набора</div>
                    <div class="small-muted">
                        Длина: <span id="textLen">—</span> символов
                    </div>
                </div>

                <div id="targetText" class="target" aria-label="Текст для набора"></div>
            </div>

            <div class="inputbox">
                <textarea id="typingArea" placeholder="Начни печатать здесь..." disabled></textarea>
            </div>

            <div class="controls">
                <div class="left-controls">

                <div class="seg" aria-label="Уровень" id="levelSeg">
    <button type="button" class="level-btn is-on" data-level="easy">Лёгкий</button>
    <button type="button" class="level-btn" data-level="medium">Средний</button>
    <button type="button" class="level-btn" data-level="hard">Сложный</button>
</div>
                    <div class="seg" aria-label="Длительность">
                        <button type="button" class="seg-btn is-on" data-seconds="60">60с</button>
                        <button type="button" class="seg-btn" data-seconds="120">120с</button>
                        <button type="button" class="seg-btn" data-seconds="180">180с</button>
                    </div>

                    <button class="btn-soft" type="button" id="newTextBtn">Новый текст</button>
                </div>

                <div class="left-controls">
                    <button class="btn" type="button" id="startBtn">Старт</button>
                    <button class="btn-soft" type="button" id="pauseBtn" disabled>Пауза</button>
                    <button class="btn-soft btn-danger" type="button" id="finishBtn" disabled>Завершить</button>
                </div>
            </div>
        </div>

        <!-- RIGHT: live stats -->
        <div class="panel">
            <div class="kpis">
                <div class="kpi">
                    <div class="k">Время</div>
                    <div class="v" id="timeLeft">01:00</div>
                </div>
                <div class="kpi">
                    <div class="k">WPM</div>
                    <div class="v" id="wpm">0</div>
                </div>
                <div class="kpi">
                    <div class="k">Точность</div>
                    <div class="v" id="acc">0%</div>
                </div>
                <div class="kpi">
                    <div class="k">Ошибки</div>
                    <div class="v" id="errors">0</div>
                </div>
            </div>

            <div class="big">
                <h3>Результат</h3>
                <p class="muted" id="resultText">Нажми “Старт”, чтобы начать тренировку.</p>

                <div class="row" style="margin-top:12px;">
                    <div><span>Символов набрано:</span> <b id="typedCount">0</b></div>
                    <div><span>Верных:</span> <b id="correctCount">0</b></div>
                </div>
            </div>

            <div class="tip" id="tipBox">
                Совет: сначала печатай медленно и без ошибок. Когда точность станет 95%+, ускоряйся.
            </div>

        
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
(function(){
   const KEY = window.IS_AUTH
  ? `ts_results_user_${window.AUTH_USER_ID}`
  : 'ts_results_guest';


    // ====== texts ======
   const TEXTS_BY_LEVEL = {
    easy: [
        "Я люблю учиться и тренироваться каждый день.",
        "Скорость приходит, когда печатаешь без ошибок.",
        "Тихий ритм и аккуратность важнее спешки.",
        "Слепой набор помогает быстрее делать задания.",
        "Я печатаю спокойно и смотрю только на экран."
    ],
    medium: [
        "Регулярная практика по десять минут в день заметно улучшает скорость и точность набора.",
        "Старайся держать ровный темп: он важнее резких ускорений и частых остановок во время печати.",
        "Когда ты не смотришь на клавиатуру, мозг быстрее запоминает расположение клавиш.",
        "Сначала выработай аккуратность, а затем постепенно увеличивай скорость, сохраняя контроль.",
        "Удобная посадка и расслабленные кисти помогают печатать быстрее и меньше уставать."
    ],
    hard: [
        "Если ты часто исправляешься, остановись и замедлись: точность формирует навык быстрее, чем хаотичная скорость.",
        "Слепой набор — это автоматизация движений, где важны ритм, внимание к тексту и минимальные лишние действия.",
        "Переходи к сложным текстам, когда держишь стабильные 95% точности, иначе ошибки закрепятся как привычка.",
        "Тренируйся на длинных предложениях со знаками препинания: запятые, тире, кавычки и скобки развивают контроль.",
        "Сравни прогресс по неделям: рост WPM без потери точности — лучший показатель качественной тренировки."
    ]
};


    // ===== elements =====
    const targetTextEl = document.getElementById('targetText');
    const textLenEl = document.getElementById('textLen');

    const typingArea = document.getElementById('typingArea');

    const segBtns = Array.from(document.querySelectorAll('.seg-btn'));
    const levelBtns = Array.from(document.querySelectorAll('.level-btn'));
    const newTextBtn = document.getElementById('newTextBtn');

    const startBtn = document.getElementById('startBtn');
    const pauseBtn = document.getElementById('pauseBtn');
    const finishBtn = document.getElementById('finishBtn');

    const timeLeftEl = document.getElementById('timeLeft');
    const wpmEl = document.getElementById('wpm');
    const accEl = document.getElementById('acc');
    const errEl = document.getElementById('errors');

    const resultText = document.getElementById('resultText');
    const typedCountEl = document.getElementById('typedCount');
    const correctCountEl = document.getElementById('correctCount');
    const tipBox = document.getElementById('tipBox');

    // ===== state =====
    let secondsTotal = 60;
    let secondsLeft = 60;
    let timer = null;
    let isRunning = false;
    let isPaused = false;

    let startedAt = null;      // timestamp
    let elapsed = 0;           // ms
    let lastTick = null;

    let currentText = '';
    let currentLevel = 'easy';
    let lastComputed = { wpm:0, acc:0, errors:0, typed:0, correct:0 };

    // ===== utils =====
   function pickText(){
    const pool = TEXTS_BY_LEVEL[currentLevel] || TEXTS_BY_LEVEL.easy;
    return pool[Math.floor(Math.random() * pool.length)];
}

    function escapeHtml(s){
        return String(s)
            .replaceAll('&','&amp;')
            .replaceAll('<','&lt;')
            .replaceAll('>','&gt;')
            .replaceAll('"','&quot;')
            .replaceAll("'",'&#039;');
    }
    function fmtTime(sec){
        sec = Math.max(0, Math.floor(sec));
        const m = String(Math.floor(sec/60)).padStart(2,'0');
        const s = String(sec%60).padStart(2,'0');
        return `${m}:${s}`;
    }

    function load(){
        try{ return JSON.parse(localStorage.getItem(KEY) || '[]') || []; }
        catch(e){ return []; }
    }
    function saveResult(obj){
        const arr = load();
        arr.push(obj);
        arr.sort((a,b)=> (+a.ts) - (+b.ts));
        localStorage.setItem(KEY, JSON.stringify(arr));
    }

    async function saveResultToServer(payload) {
  if (!window.IS_AUTH) return;

  try {
    const token = document
      .querySelector('meta[name="csrf-token"]')
      ?.getAttribute('content');

    if (!token || !window.RESULTS_STORE_URL) return;

    await fetch(window.RESULTS_STORE_URL, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": token,
        "Accept": "application/json",
      },
      body: JSON.stringify(payload),
    });
  } catch (e) {
    console.log("saveResultToServer error", e);
  }
}


    // ===== render target with highlights =====
    function renderTarget(typed){
        // typed: string user input
        const t = currentText;
        const n = t.length;

        const safe = escapeHtml(t);
        // rebuild with spans char-by-char
        let html = '';
        for(let i=0;i<n;i++){
            const ch = t[i];
            const userCh = typed[i];

            let cls = 'ch ok';
            if(i === typed.length) cls += ' cur';
            if(userCh !== undefined && userCh !== ch) cls = 'ch bad';

            // spacing
            const content = ch === ' ' ? '&nbsp;' : escapeHtml(ch);
            html += `<span class="${cls}${ch === ' ' ? ' sp' : ''}">${content}</span>`;
        }
        // if user typed longer than text: show nothing extra, but errors will count
        targetTextEl.innerHTML = html;
    }

    // ===== compute stats =====
    function compute(){
        const typed = typingArea.value || '';
        const t = currentText;

        const maxLen = Math.max(typed.length, t.length);
        let correct = 0;
        let errors = 0;

        for(let i=0;i<maxLen;i++){
            const a = typed[i];
            const b = t[i];
            if(a === undefined){
                // not typed yet
            } else if(b === undefined){
                // typed extra
                errors++;
            } else if(a === b){
                correct++;
            } else {
                errors++;
            }
        }

        const typedCount = typed.length;
        const acc = typedCount === 0 ? 0 : Math.max(0, Math.min(100, (correct / typedCount) * 100));

        // elapsed minutes
        const mins = Math.max(0.001, elapsed / 60000);
        // WPM convention: words = chars/5
        const words = correct / 5;
        const wpm = Math.max(0, words / mins);

        lastComputed = {
            wpm: Math.round(wpm),
            acc: Math.round(acc),
            errors,
            typed: typedCount,
            correct
        };
    }

    function renderStats(){
        timeLeftEl.textContent = fmtTime(secondsLeft);

        wpmEl.textContent = String(lastComputed.wpm);
        accEl.textContent = String(lastComputed.acc) + '%';
        errEl.textContent = String(lastComputed.errors);

        typedCountEl.textContent = String(lastComputed.typed);
        correctCountEl.textContent = String(lastComputed.correct);

        if(!isRunning && !isPaused){
            // idle
            return;
        }

        if(lastComputed.acc >= 95) tipBox.textContent = "Отлично! Точность высокая — можно понемногу ускоряться.";
        else if(lastComputed.acc >= 90) tipBox.textContent = "Хорошо. Попробуй печатать чуть ровнее и внимательнее.";
        else tipBox.textContent = "Печатай медленнее и аккуратнее. Сначала точность, потом скорость.";

        resultText.textContent =
            `Сейчас: ${lastComputed.wpm} WPM • точность ${lastComputed.acc}% • ошибок ${lastComputed.errors}.`;
    }

    // ===== controls =====
    function setDuration(sec){
        secondsTotal = sec;
        secondsLeft = sec;
        timeLeftEl.textContent = fmtTime(secondsLeft);
    }

    function setUIRunning(running){
        startBtn.disabled = running;
        pauseBtn.disabled = !running;
        finishBtn.disabled = !running;

        typingArea.disabled = !running;
        newTextBtn.disabled = running;
        segBtns.forEach(b => b.disabled = running);

        if(running){
            typingArea.focus();
        }
    }

    function resetSession(keepText=false){
        clearInterval(timer);
        timer = null;
        isRunning = false;
        isPaused = false;

        elapsed = 0;
        startedAt = null;
        lastTick = null;

        if(!keepText){
            currentText = pickText();
            typingArea.value = '';
        } else {
            typingArea.value = '';
        }

        secondsLeft = secondsTotal;

        renderTarget('');
        compute();
        renderStats();
        setUIRunning(false);

        resultText.textContent = 'Нажми “Старт”, чтобы начать тренировку.';
    }

    function start(){
        if(isRunning) return;
        isRunning = true;
        isPaused = false;

        startedAt = Date.now();
        lastTick = Date.now();

        setUIRunning(true);

        timer = setInterval(()=>{
            const now = Date.now();
            const dt = now - lastTick;
            lastTick = now;

            elapsed += dt;

            // seconds left based on wall clock
            const passedSec = Math.floor(elapsed / 1000);
            secondsLeft = Math.max(0, secondsTotal - passedSec);

            compute();
            renderTarget(typingArea.value || '');
            renderStats();

            if(secondsLeft <= 0){
                finish(true);
            }
        }, 150);
    }

    function pause(){
        if(!isRunning) return;

        if(!isPaused){
            // pause
            isPaused = true;
            clearInterval(timer);
            timer = null;
            typingArea.disabled = true;
            pauseBtn.textContent = 'Продолжить';
            resultText.textContent = 'Пауза. Нажми “Продолжить”.';
        } else {
            // resume
            isPaused = false;
            typingArea.disabled = false;
            typingArea.focus();
            pauseBtn.textContent = 'Пауза';

            lastTick = Date.now();
            timer = setInterval(()=>{
                const now = Date.now();
                const dt = now - lastTick;
                lastTick = now;

                elapsed += dt;

                const passedSec = Math.floor(elapsed / 1000);
                secondsLeft = Math.max(0, secondsTotal - passedSec);

                compute();
                renderTarget(typingArea.value || '');
                renderStats();

                if(secondsLeft <= 0){
                    finish(true);
                }
            }, 150);
        }
    }

async function finish(auto=false){
  if(!isRunning) return;

  clearInterval(timer);
  timer = null;
  isRunning = false;

  typingArea.disabled = true;
  pauseBtn.disabled = true;
  finishBtn.disabled = true;

  compute();
  renderTarget(typingArea.value || '');
  renderStats();

  const ts = Date.now();
  const res = {
    ts,
    type: 'practice',
    level: currentLevel,
    wpm: lastComputed.wpm,
    acc: lastComputed.acc,
    errors: lastComputed.errors
  };

  saveResult(res);

  await saveResultToServer({
    mode: "practice",
    wpm: res.wpm,
    accuracy: res.acc,
    errors: res.errors,
    duration_sec: secondsTotal,
    meta: JSON.stringify({ level: res.level })
  });

  resultText.textContent =
    `Готово ✅ ${lastComputed.wpm} WPM • точность ${lastComputed.acc}% • ошибок ${lastComputed.errors}. ` +
    `Результат сохранён и доступен в “Статистика”.`;

  startBtn.disabled = false;
  newTextBtn.disabled = false;
  segBtns.forEach(b => b.disabled = false);
  pauseBtn.textContent = 'Пауза';

  if(auto){
    tipBox.textContent = 'Время вышло. Отлично! Теперь можно открыть “Статистика” и посмотреть прогресс.';
  }

  // если хочешь сразу переходить на статистику — оставь:
  window.location.href = "{{ route('training') }}";
}

   

function setText(t){
  currentText = t;
  textLenEl.textContent = currentText.length;
}

function pickAndSet(){
  setText(pickText());
}

    // patch usage
    currentText = '';
    function hardInit(){
        // set initial text
        pickAndSet();
        renderTarget('');
        compute();
        renderStats();
        setUIRunning(false);


        const active = document.querySelector('.seg-btn.is-on');
setDuration(parseInt(active?.dataset.seconds || '60', 10));


        levelBtns.forEach(btn=>{
    btn.addEventListener('click', ()=>{
        if(isRunning) return; // чтобы не менять уровень во время тренировки

        levelBtns.forEach(b=> b.classList.remove('is-on'));
        btn.classList.add('is-on');

        currentLevel = btn.dataset.level || 'easy';

        // новый текст под выбранный уровень
        pickAndSet();
        typingArea.value = '';
        elapsed = 0;
        secondsLeft = secondsTotal;

        renderTarget('');
        compute();
        renderStats();
        resultText.textContent = 'Уровень изменён. Нажми “Старт”.';
    });
});

        segBtns.forEach(btn=>{
            btn.addEventListener('click', ()=>{
                segBtns.forEach(b=> b.classList.remove('is-on'));
                btn.classList.add('is-on');
                setDuration(parseInt(btn.dataset.seconds, 10));
                // keep same text but clear input
                typingArea.value = '';
                elapsed = 0;
                secondsLeft = secondsTotal;
                compute();
                renderTarget('');
                renderStats();
                resultText.textContent = 'Длительность изменена. Нажми “Старт”.';
            });
        });

        newTextBtn.addEventListener('click', ()=>{
            pickAndSet();
            typingArea.value = '';
            elapsed = 0;
            secondsLeft = secondsTotal;
            renderTarget('');
            compute();
            renderStats();
            resultText.textContent = 'Новый текст выбран. Нажми “Старт”.';
        });

        startBtn.addEventListener('click', start);
        pauseBtn.addEventListener('click', pause);
        finishBtn.addEventListener('click', ()=> finish(false));

        typingArea.addEventListener('input', ()=>{
            if(!isRunning || isPaused) return;
            compute();
            renderTarget(typingArea.value || '');
            renderStats();
        });

        setDuration(60);
        setUIRunning(false);
    }

    hardInit();
})();

</script>
@endpush
