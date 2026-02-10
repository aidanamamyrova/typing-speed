@extends('layouts.app')

@section('title', 'Игры — TypingSpeed')
@section('description', 'Игровые режимы скоропечатания: спринт слов и падающие слова. Скорость, точность, результат.')

@push('styles')
<style>
    .page-head{ display:flex; align-items:flex-end; justify-content:space-between; gap:16px; flex-wrap:wrap; }
    .page-head h1{ margin:0 0 6px; font-size:34px; }
    .page-head p{ margin:0; color:#6b7280; max-width:760px; line-height:1.55; }

    .tabs{ display:flex; gap:10px; flex-wrap:wrap; margin-top:16px; }
    .tab-btn{
        padding:10px 14px; border-radius:999px; border:1px solid #e5e7eb;
        background:#fff; font-weight:800; cursor:pointer;
        box-shadow: 0 10px 24px rgba(0,0,0,0.06);
        transition:.12s ease;
    }
    .tab-btn:hover{ transform: translateY(-1px); border-color:#c4b5fd; }
    .tab-btn.is-on{ background:#ede9fe; border-color:#ddd6fe; color:#4c1d95; }

    .grid{
        display:grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap:18px;
        margin-top:18px;
    }
    .card{
        background:#fff;
        padding:22px;
        border-radius:18px;
        box-shadow: 0 18px 40px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.04);
    }

    .hud{
        display:flex; gap:10px; flex-wrap:wrap; align-items:center;
        margin: 0 0 14px;
    }
    .hud .pill{
        font-size:12px; padding:6px 10px; border-radius:999px;
        background:#f3f4f6; border:1px solid #e5e7eb;
        font-weight:800; color:#111827;
    }
    .hud .pill strong{ color:#4c1d95; }

    .btn-row{ display:flex; gap:10px; flex-wrap:wrap; margin-top:14px; }
    .btn{
        display:inline-block;
        padding: 12px 20px;
        background: #8b5cf6;
        color:#fff;
        border-radius:999px;
        font-weight:800;
        border:none;
        cursor:pointer;
        box-shadow: 0 18px 36px rgba(139,92,246,0.25);
        transition: .15s ease;
    }
    .btn:hover{ background:#7c3aed; transform: translateY(-1px); }
    .btn-muted{
        padding: 12px 20px; border-radius:999px;
        background:#e5e7eb; border:none; font-weight:800; cursor:pointer;
    }

    /* ===== WORD SPRINT ===== */
    .prompt{
        padding:14px 14px;
        border-radius:16px;
        background:#f9fafb;
        border:1px solid #e5e7eb;
        line-height:1.65;
        font-size:16px;
        margin-bottom:12px;
        min-height: 92px;
    }
    .typing{
        width:100%;
        min-height: 140px;
        border-radius:16px;
        border:1px solid #d1d5db;
        padding:14px;
        font-size:16px;
        outline:none;
        resize: vertical;
    }
    .typing:focus{
        border-color:#7c3aed;
        box-shadow: 0 0 0 3px rgba(124,58,237,0.12);
    }

    .hint{ color:#6b7280; margin-top:10px; line-height:1.55; }
    .result-box{
        border-radius:16px;
        border:1px dashed #c4b5fd;
        background:#faf5ff;
        padding:14px;
        color:#4c1d95;
        font-weight:800;
        line-height:1.5;
        margin-top:12px;
    }

    /* ===== FALLING WORDS ===== */
    .arena{
        position:relative;
        height: 320px;
        border-radius:18px;
        overflow:hidden;
        border:1px solid #e5e7eb;
        background: linear-gradient(180deg, #faf5ff, #ffffff);
    }
    .fall{
        position:absolute;
        left: 20px;
        top: 0px;
        padding: 8px 12px;
        border-radius: 999px;
        background: #111827;
        color:#fff;
        font-weight:900;
        font-size:14px;
        letter-spacing:0.2px;
        box-shadow: 0 16px 30px rgba(0,0,0,0.16);
        user-select:none;
        transform: translateY(0);
        white-space: nowrap;
    }
    .lane{
        display:flex;
        gap:10px;
        margin-top:12px;
        align-items:center;
        flex-wrap:wrap;
    }
    .lane input{
        flex:1;
        min-width: 220px;
        padding: 12px 14px;
        border-radius: 14px;
        border:1px solid #d1d5db;
        outline:none;
        font-size:16px;
    }
    .lane input:focus{
        border-color:#7c3aed;
        box-shadow: 0 0 0 3px rgba(124,58,237,0.12);
    }

    .hearts{ display:flex; gap:6px; align-items:center; font-size: 18px; }
    .heart{ filter: drop-shadow(0 6px 10px rgba(0,0,0,0.12)); }
    .muted{ color:#6b7280; font-weight:700; }

    .side h3{ margin:0 0 8px; }
    .list{ display:grid; gap:10px; margin-top:10px; }
    .item{
        padding:12px 12px;
        border-radius:16px;
        border:1px solid #e5e7eb;
        background:#fff;
    }
    .item b{ display:block; margin-bottom:4px; }
    .item span{ color:#6b7280; line-height:1.45; font-size:14px; }

    @media (max-width: 980px){
        .grid{ grid-template-columns: 1fr; }
        .arena{ height: 280px; }
    }
</style>
@endpush

@section('content')
<div class="page-head">
    <div>
        <h1>Игры</h1>
        <p>Выбирай режим игр и тренируй скорость, реакцию и точность.</p>

        <div class="tabs" role="tablist" aria-label="Игры">
            <button class="tab-btn is-on" data-tab="sprint" type="button">Word Sprint</button>
            <button class="tab-btn" data-tab="fall" type="button">Falling Words</button>
        </div>
    </div>

    <div class="btn-row">
        <a class="btn" href="{{ route('training') }}">Статистика</a>
        <a class="btn-muted" href="{{ route('training.practice') }}">Практика</a>
    </div>
</div>

<div class="grid">
    <!-- MAIN -->
    <div class="card">

        <!-- ========= WORD SPRINT ========= -->
        <section id="tab-sprint" class="tab">
            <div class="hud">
                <div class="pill">Время: <strong id="sprintTime">60</strong>с</div>
                <div class="pill">WPM: <strong id="sprintWpm">0</strong></div>
                <div class="pill">Ошибки: <strong id="sprintErr">0</strong></div>
                <div class="pill">Точность: <strong id="sprintAcc">100</strong>%</div>
            </div>

            <div class="prompt" id="sprintText"></div>

            <textarea id="sprintInput" class="typing" placeholder="Набирай текст здесь... (без вставки)" disabled></textarea>

            <div class="btn-row">
                <button class="btn" id="sprintStart" type="button">Старт</button>
                <button class="btn-muted" id="sprintNew" type="button">Новый текст</button>
                <button class="btn-muted" id="sprintReset" type="button">Сброс</button>
            </div>

            <div class="hint">
                Правила: цель — набрать максимум без ошибок за 15 секунд. В конце сохраняется результат.
            </div>

            <div class="result-box" id="sprintResult" style="display:none;"></div>
        </section>

        <!-- ========= FALLING WORDS ========= -->
        <section id="tab-fall" class="tab" style="display:none;">
            <div class="hud">
                <div class="pill">Очки: <strong id="fallScore">0</strong></div>

                <div class="pill">
                    Темп:
                    <select id="fallRate" style="margin-left:8px; padding:4px 8px; border-radius:10px; border:1px solid #e5e7eb; font-weight:800;">
                        <option value="0.5">0.5x</option>
                        <option value="0.75">0.75x</option>
                        <option value="1" selected>1x</option>
                        <option value="1.25">1.25x</option>
                        <option value="1.5">1.5x</option>
                        <option value="2">2x</option>
                    </select>
                </div>

                <!-- ✅ УБРАЛИ "Скорость падения: 1.0x" (НЕ НУЖНО) -->

                <div class="pill">Жизни:
                    <span class="hearts" id="fallHearts"></span>
                </div>
            </div>

            <div class="arena" id="fallArena"></div>

            <div class="lane">
                <input id="fallInput" type="text" placeholder="Введи слово и нажми Enter" disabled>
                <button class="btn" id="fallStart" type="button">Старт</button>
                <button class="btn-muted" id="fallReset" type="button">Сброс</button>
            </div>

            <div class="hint">
                Правила: успей набрать слово до того, как оно “упадёт”. За пропуск −1 жизнь. Чем больше очков — тем быстрее падение.
            </div>

            <div class="result-box" id="fallResult" style="display:none;"></div>
        </section>

    </div>

    <!-- SIDE -->
    <div class="card side">
        <h3>Подсказки</h3>
        <div class="list">
            <div class="item">
                <b>Сначала точность</b>
                <span>Скорость растёт сама, если не закреплять ошибки. Держи ~95%+ точности.</span>
            </div>
            <div class="item">
                <b>Ровный темп</b>
                <span>Не “рывками”. Ритм даёт стабильный WPM и меньше промахов.</span>
            </div>
            <div class="item">
                <b>Мини-перерывы</b>
                <span>Если устали кисти — остановись на 30 секунд, встряхни руки, продолжай.</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    /* ==========================
       Общие утилиты / сохранение
    ===========================*/
    function nowIso(){ return new Date().toISOString(); }

    function loadResults(){
        try{ return JSON.parse(localStorage.getItem('ts_results') || '[]'); }
        catch(e){ return []; }
    }
    function saveResult(entry){
        const all = loadResults();
        all.push(entry);
        localStorage.setItem('ts_results', JSON.stringify(all));
    }

    function clamp(n, a, b){ return Math.max(a, Math.min(b, n)); }

    /* ==========================
       Tabs
    ===========================*/
    const tabBtns = Array.from(document.querySelectorAll('.tab-btn'));
    const tabSprint = document.getElementById('tab-sprint');
    const tabFall = document.getElementById('tab-fall');

    tabBtns.forEach(btn=>{
        btn.addEventListener('click', ()=>{
            tabBtns.forEach(b=>b.classList.remove('is-on'));
            btn.classList.add('is-on');
            const t = btn.dataset.tab;
            tabSprint.style.display = (t === 'sprint') ? '' : 'none';
            tabFall.style.display   = (t === 'fall') ? '' : 'none';
        });
    });

    /* ==========================
       GAME 1: Word Sprint
    ===========================*/
    const SPRINT_DURATION = 15;

    const sprintTextEl = document.getElementById('sprintText');
    const sprintInput  = document.getElementById('sprintInput');
    const sprintStart  = document.getElementById('sprintStart');
    const sprintNew    = document.getElementById('sprintNew');
    const sprintReset  = document.getElementById('sprintReset');

    const sprintTimeEl = document.getElementById('sprintTime');
    const sprintWpmEl  = document.getElementById('sprintWpm');
    const sprintErrEl  = document.getElementById('sprintErr');
    const sprintAccEl  = document.getElementById('sprintAcc');
    const sprintResult = document.getElementById('sprintResult');

    const SPRINT_TEXTS = [
        "Скоропечатание развивает концентрацию, внимание и точность. Сначала печатай медленно, но без ошибок.",
        "Регулярная практика по десять минут в день помогает мозгу запоминать клавиши и держать ровный темп.",
        "Когда ты не смотришь на клавиатуру, пальцы сами находят нужные кнопки — это и есть слепой набор.",
        "Старайся держать расслабленные кисти и не напрягать плечи. Удобная посадка ускоряет прогресс.",
        "Точность важнее скорости: быстрый набор с ошибками не приносит пользы. Сначала аккуратно, потом быстрее."
    ];

    let sprintText = '';
    let sprintRunning = false;
    let sprintTimer = null;
    let sprintLeft = SPRINT_DURATION;
    let sprintStartTs = 0;

    function sprintPick(){
        sprintText = SPRINT_TEXTS[Math.floor(Math.random()*SPRINT_TEXTS.length)];
        sprintTextEl.textContent = sprintText;
    }

    function sprintCompute(){
        const typed = sprintInput.value || '';
        const minLen = Math.min(typed.length, sprintText.length);

        let errors = 0;
        for(let i=0;i<minLen;i++){
            if(typed[i] !== sprintText[i]) errors++;
        }
        errors += Math.max(0, typed.length - sprintText.length);

        const elapsedSec = sprintRunning ? (Date.now() - sprintStartTs)/1000 : (SPRINT_DURATION - sprintLeft);
        const minutes = Math.max(1/60, elapsedSec / 60);
        const grossWords = (typed.length / 5);
        const wpm = Math.round(grossWords / minutes);

        const acc = typed.length ? Math.round(100 * (1 - errors / typed.length)) : 100;

        sprintWpmEl.textContent = isFinite(wpm) ? wpm : 0;
        sprintErrEl.textContent = errors;
        sprintAccEl.textContent = clamp(acc, 0, 100);

        return { wpm: isFinite(wpm)? wpm : 0, errors, acc: clamp(acc,0,100) };
    }

    function sprintRender(){
        sprintTimeEl.textContent = sprintLeft;
    }

    function sprintStartGame(){
        if(sprintRunning) return;
        sprintRunning = true;
        sprintLeft = SPRINT_DURATION;
        sprintStartTs = Date.now();

        sprintResult.style.display = 'none';
        sprintResult.textContent = '';

        sprintInput.value = '';
        sprintInput.disabled = false;
        sprintInput.focus();

        sprintRender();
        sprintCompute();

        sprintTimer = setInterval(()=>{
            sprintLeft--;
            sprintRender();
            sprintCompute();

            if(sprintLeft <= 0){
                sprintFinish();
            }
        }, 1000);
    }

    function sprintFinish(){
        if(!sprintRunning) return;
        sprintRunning = false;
        clearInterval(sprintTimer);
        sprintTimer = null;
        sprintLeft = 0;
        sprintRender();

        const r = sprintCompute();

        saveResult({
            ts: nowIso(),
            type: 'game',
            game: 'word_sprint',
            wpm: r.wpm,
            acc: r.acc,
            errors: r.errors,
            duration: SPRINT_DURATION
        });

        sprintInput.disabled = true;

        sprintResult.style.display = 'block';
        sprintResult.innerHTML =
            `Готово! Word Sprint — <b>${r.wpm} WPM</b>, точность <b>${r.acc}%</b>, ошибки <b>${r.errors}</b>. ` +
            `Результат сохранён.`;
    }

    function sprintResetGame(){
        sprintRunning = false;
        clearInterval(sprintTimer);
        sprintTimer = null;
        sprintLeft = SPRINT_DURATION;
        sprintInput.value = '';
        sprintInput.disabled = true;
        sprintRender();
        sprintWpmEl.textContent = '0';
        sprintErrEl.textContent = '0';
        sprintAccEl.textContent = '100';
        sprintResult.style.display = 'none';
        sprintResult.textContent = '';
    }

    sprintInput.addEventListener('paste', (e)=> e.preventDefault());
    sprintInput.addEventListener('input', sprintCompute);

    sprintStart.addEventListener('click', sprintStartGame);
    sprintNew.addEventListener('click', ()=>{
        if(sprintRunning) return;
        sprintPick();
        sprintResetGame();
    });
    sprintReset.addEventListener('click', sprintResetGame);

    sprintPick();
    sprintResetGame();

    /* ==========================
       GAME 2: Falling Words
       ✅ Исправлено: можно удалить fallSpeed из HTML,
          игра больше не падает из-за null
    ===========================*/
    const fallRateSel = document.getElementById('fallRate');
    let fallRate = 1;
    if(fallRateSel){
        fallRate = parseFloat(fallRateSel.value || '1');
        fallRateSel.addEventListener('change', ()=>{
            fallRate = parseFloat(fallRateSel.value || '1');
        });
    }

    const fallArena   = document.getElementById('fallArena');
    const fallInput   = document.getElementById('fallInput');
    const fallStart   = document.getElementById('fallStart');
    const fallReset   = document.getElementById('fallReset');
    const fallScoreEl = document.getElementById('fallScore');

    // ✅ больше не обязателен:
    const fallSpeedEl = document.getElementById('fallSpeed');

    const fallHearts  = document.getElementById('fallHearts');
    const fallResult  = document.getElementById('fallResult');

    const WORDS = [
        "код","проект","скорость","точность","клавиши","навык","тренировка","учёба","работа","прогресс",
        "алгоритм","интерфейс","статистика","ошибка","таймер","ритм","внимание","концентрация","практика","результат",
        "компьютер","браузер","форма","страница","контент","дизайн","адаптивность","безопасность","авторизация","настройка"
    ];

    let fallRunning = false;
    let fallObj = null;
    let fallWord = '';
    let fallY = 0;
    let fallX = 20;
    let fallSpeed = 1;
    let fallTick = null;
    let fallScore = 0;
    let fallLives = 5;
    let fallStartTs = 0;
    let fallTypedTotal = 0;
    let fallErrors = 0;

    function renderHearts(){
        fallHearts.innerHTML = '';
        for(let i=0;i<fallLives;i++){
            const s = document.createElement('span');
            s.className = 'heart';
            s.textContent = '❤️';
            fallHearts.appendChild(s);
        }
        if(fallLives === 0){
            fallHearts.textContent = '💀';
        }
    }

    function pickWord(){
        fallWord = WORDS[Math.floor(Math.random() * WORDS.length)];
        fallY = 0;

        const arenaW = fallArena.clientWidth;
        const maxX = Math.max(20, arenaW - 140);
        fallX = Math.floor(20 + Math.random() * (maxX - 20));

        if(fallObj) fallObj.remove();
        fallObj = document.createElement('div');
        fallObj.className = 'fall';
        fallObj.textContent = fallWord;
        fallObj.style.left = fallX + 'px';
        fallObj.style.top = fallY + 'px';
        fallArena.appendChild(fallObj);
    }

    function updateHud(){
        fallScoreEl.textContent = fallScore;

        // ✅ ключевая правка: если элемента нет — просто пропускаем
        if (fallSpeedEl) fallSpeedEl.textContent = fallSpeed.toFixed(1);

        renderHearts();
    }

    function stepFall(){
        if(!fallRunning) return;

        fallSpeed = 1 + Math.floor(fallScore / 8) * 0.2;
        fallY += (2.4 * fallSpeed * fallRate);

        if(fallObj) fallObj.style.top = fallY + 'px';

        const limit = fallArena.clientHeight - 44;
        if(fallY >= limit){
            fallLives--;
            updateHud();
            if(fallLives <= 0){
                finishFall();
                return;
            }
            pickWord();
        }
    }

    function startFall(){
        if(fallRunning) return;
        fallRunning = true;

        fallScore = 0;
        fallLives = 5;
        fallSpeed = 1;
        fallErrors = 0;
        fallTypedTotal = 0;
        fallStartTs = Date.now();

        fallResult.style.display = 'none';
        fallResult.textContent = '';

        fallInput.value = '';
        fallInput.disabled = false;
        fallInput.focus();

        pickWord();
        updateHud();

        fallTick = setInterval(stepFall, 16);
    }

    function finishFall(){
        if(!fallRunning) return;
        fallRunning = false;
        clearInterval(fallTick);
        fallTick = null;

        fallInput.disabled = true;
        if(fallObj) fallObj.remove();
        fallObj = null;

        const elapsedSec = (Date.now() - fallStartTs)/1000;
        const minutes = Math.max(1/60, elapsedSec/60);
        const wpm = Math.round((fallTypedTotal/5) / minutes);
        const acc = fallTypedTotal ? Math.round(100 * (1 - fallErrors / fallTypedTotal)) : 100;

        saveResult({
            ts: nowIso(),
            type: 'game',
            game: 'falling_words',
            score: fallScore,
            wpm: isFinite(wpm)? wpm : 0,
            acc: clamp(acc,0,100),
            errors: fallErrors,
            duration_sec: Math.round(elapsedSec)
        });

        fallResult.style.display = 'block';
        fallResult.innerHTML =
            `Игра окончена! Очки: <b>${fallScore}</b>, WPM: <b>${isFinite(wpm)? wpm : 0}</b>, ` +
            `точность: <b>${clamp(acc,0,100)}%</b>. Результат сохранён.`;
    }

    function resetFall(){
        fallRunning = false;
        clearInterval(fallTick);
        fallTick = null;

        if(fallObj) fallObj.remove();
        fallObj = null;

        fallScore = 0;
        fallLives = 5;
        fallSpeed = 1;
        fallErrors = 0;
        fallTypedTotal = 0;

        fallInput.value = '';
        fallInput.disabled = true;

        updateHud();

        fallResult.style.display = 'none';
        fallResult.textContent = '';
    }

    fallInput.addEventListener('keydown', (e)=>{
        if(e.key !== 'Enter') return;
        e.preventDefault();
        if(!fallRunning) return;

        const typed = (fallInput.value || '').trim();
        fallTypedTotal += typed.length;

        if(typed === fallWord){
            fallScore++;
            fallInput.value = '';
            updateHud();
            pickWord();
        }else{
            fallErrors += Math.max(1, Math.abs(typed.length - fallWord.length));
            fallInput.value = '';
            updateHud();
        }
    });

    fallInput.addEventListener('paste', (e)=> e.preventDefault());
    fallStart.addEventListener('click', startFall);
    fallReset.addEventListener('click', resetFall);

    resetFall();
})();
</script>
@endpush
