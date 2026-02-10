@extends('layouts.app')

@section('title', 'Тренировка — Статистика')
@section('description', 'Статистика и прогресс: WPM, точность, ошибки, серия тренировок и история.')

@push('styles')
<style>
    .train-wrap{ max-width: 1120px; margin: 0 auto; }

    /* Header */
    .train-top{
        display:flex;
        align-items:flex-end;
        justify-content:space-between;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom: 16px;
    }
    .train-title{ margin:0; font-size:34px; letter-spacing:-.4px; }
    .train-sub{ margin:6px 0 0; color:#6b7280; max-width: 760px; line-height:1.55; }

    .train-nav{ display:flex; gap:10px; flex-wrap:wrap; }
    .pill-link{
        display:inline-flex; align-items:center; gap:10px;
        padding: 10px 14px;
        border-radius: 999px;
        background: #fff;
        border: 1px solid #e5e7eb;
        color:#111827;
        font-weight:800;
        box-shadow: 0 12px 26px rgba(0,0,0,0.06);
        transition:.15s ease;
        white-space:nowrap;
    }
    .pill-link:hover{ transform: translateY(-1px); border-color:#c4b5fd; }
    .pill-link.is-active{ border-color:#8b5cf6; box-shadow: 0 18px 36px rgba(139,92,246,0.18); }

    /* Layout */
    .dash-grid{
        display:grid;
        grid-template-columns: 1.35fr .65fr;
        gap: 18px;
        align-items:start;
    }
    @media (max-width: 980px){ .dash-grid{ grid-template-columns: 1fr; } }

    .panel{
        background:#fff;
        border-radius: 18px;
        border:1px solid rgba(0,0,0,0.06);
        box-shadow: 0 18px 40px rgba(0,0,0,0.08);
        padding: 18px;
    }

    /* Controls */
    .controls{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap: 12px;
        flex-wrap:wrap;
        margin-bottom: 12px;
    }
    .seg{
        display:inline-flex;
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius: 14px;
        overflow:hidden;
    }
    .seg button{
        border:none;
        background:transparent;
        padding:10px 12px;
        cursor:pointer;
        font-weight:900;
        color:#111827;
        transition:.12s ease;
    }
    .seg button.is-on{
        background:#ede9fe;
        color:#4c1d95;
    }

    .right-tools{ display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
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
    .btn-danger{ border-color:#fee2e2; background:#fff5f5; }
    .btn-ghost{
        padding: 10px 12px;
        border-radius: 14px;
        border:1px dashed #e5e7eb;
        background:#fff;
        font-weight:900;
        cursor:pointer;
        color:#111827;
    }

    /* KPI */
    .kpis{
        display:grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: 12px;
        margin-bottom: 12px;
    }
    @media (max-width: 760px){ .kpis{ grid-template-columns: 1fr 1fr; } }

    .kpi{
        padding: 14px;
        border-radius: 16px;
        background: linear-gradient(180deg, #ffffff, #fbfbff);
        border: 1px solid #eef2ff;
    }
    .kpi .k{ color:#6b7280; font-size:12px; font-weight:800; margin-bottom:6px; }
    .kpi .v{ font-size:22px; font-weight:900; letter-spacing:-.2px; }
    .kpi .d{ color:#6b7280; font-size:12px; margin-top:4px; }

    /* Mini insights row */
    .insights{
        display:grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 12px;
    }
    @media (max-width: 760px){ .insights{ grid-template-columns: 1fr; } }

    .ins-card{
        padding: 14px;
        border-radius: 16px;
        border:1px solid #e5e7eb;
        background:#fff;
    }
    .ins-title{ font-weight:900; margin:0 0 8px; }
    .muted{ color:#6b7280; font-size:13px; line-height:1.55; margin:0; }

    .progress{
        margin-top: 10px;
        height: 12px;
        border-radius: 999px;
        background: #f3f4f6;
        border:1px solid #e5e7eb;
        overflow:hidden;
    }
    .progress > i{
        display:block;
        height:100%;
        width: 50%;
        background: #8b5cf6;
        opacity:.95;
    }
    .goal-row{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap: 10px;
        margin-top: 8px;
        font-weight:900;
    }
    .goal-row span{ color:#6b7280; font-weight:800; }

    /* Chart */
    .chart{
        margin-top: 8px;
        padding: 14px;
        border-radius: 16px;
        border:1px solid #eef2ff;
        background: linear-gradient(180deg, #fbfbff, #ffffff);
    }
    .chart-head{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        flex-wrap:wrap;
    }
    .chart-title{ font-weight:900; }
    .legend{
        display:flex; gap:10px; flex-wrap:wrap; align-items:center;
        color:#6b7280; font-size:12px; font-weight:900;
    }
    .dot{ width:10px; height:10px; border-radius:99px; background:#8b5cf6; display:inline-block; }
    .dot2{ width:10px; height:10px; border-radius:99px; background:#111827; opacity:.18; display:inline-block; }

    .bars{
        display:grid;
        grid-template-columns: repeat(10, minmax(0,1fr));
        gap: 10px;
        align-items:end;
        height: 160px;
        margin-top: 12px;
    }
    @media (max-width: 760px){
        .bars{ grid-template-columns: repeat(7, minmax(0,1fr)); }
    }
    .bar{
        position:relative;
        border-radius: 12px;
        background: #ede9fe;
        border: 1px solid #ddd6fe;
        height: 40px;
        overflow:hidden;
        cursor: pointer;
    }
    .bar > i{
        position:absolute; left:0; bottom:0;
        width:100%;
        height: 50%;
        background: #8b5cf6;
        opacity:.95;
    }
    .bar:hover{ transform: translateY(-1px); transition:.12s ease; }

    .bar-tip{
        margin-top: 10px;
        color:#6b7280;
        font-size: 13px;
        line-height:1.5;
    }

    /* Right panel: achievements + history */
    .right-head{
        display:flex; align-items:center; justify-content:space-between; gap:10px;
    }
    .right-title{ font-weight:900; font-size:18px; }
    .right-meta{ color:#6b7280; font-size:12px; font-weight:900; }

    .badges{
        display:flex;
        flex-wrap:wrap;
        gap:10px;
        margin-top: 12px;
    }
    .badge-pill{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding: 10px 12px;
        border-radius: 999px;
        border:1px solid #e5e7eb;
        background:#fff;
        font-weight:900;
        box-shadow: 0 10px 22px rgba(0,0,0,0.06);
        color:#111827;
    }
    .badge-pill.is-off{
        opacity:.45;
        box-shadow:none;
        border-style:dashed;
    }

    .history-tools{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        margin-top: 12px;
    }
    .select, .input{
        padding: 10px 12px;
        border-radius: 14px;
        border:1px solid #e5e7eb;
        outline:none;
        font-weight:800;
        background:#fff;
    }
    .input{ width: 100%; }

    .list{ display:grid; gap: 10px; margin-top: 12px; }
    .row{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap: 10px;
        padding: 12px;
        border-radius: 14px;
        border:1px solid #e5e7eb;
        background:#fff;
    }
    .row .left{ display:flex; flex-direction:column; gap:2px; min-width:0; }
    .row .t{ font-weight:900; }
    .row .s{ color:#6b7280; font-size:12px; }
    .row .right{ display:flex; gap:10px; align-items:center; color:#111827; font-weight:900; flex:0 0 auto; }

    .hint{
        margin-top: 12px;
        color:#6b7280;
        font-size:13px;
        line-height:1.55;
    }
</style>
@endpush

@section('content')
<div class="train-wrap">

    <div class="train-top">
        <div>
            <h1 class="train-title">Тренировка — Статистика</h1>
            <p class="train-sub">
                Прогресс сохраняется в браузере. Периоды, серия тренировок, цели и достижения — всё здесь.
            </p>
        </div>

        <div class="train-nav">
            <a class="pill-link is-active" href="{{ route('training') }}">📊 Статистика</a>
            <a class="pill-link" href="{{ route('training.practice') }}">⌨️ Практика</a>
            <a class="pill-link" href="{{ route('training.games') }}">🎮 Игры</a>
        </div>
    </div>

    <div class="dash-grid">
        <!-- LEFT -->
        <div class="panel">

            <div class="controls">
                <div class="seg" aria-label="Период">
                    <button type="button" class="seg-btn is-on" data-range="7">7 дней</button>
                    <button type="button" class="seg-btn" data-range="30">30 дней</button>
                    <button type="button" class="seg-btn" data-range="all">Всё</button>
                </div>

                <div class="right-tools">
                    <button class="btn-soft" type="button" id="exportJsonBtn">Экспорт JSON</button>
                    <button class="btn-soft" type="button" id="exportCsvBtn">Экспорт CSV</button>
                    <button class="btn-ghost" type="button" id="importBtn">Импорт</button>
                    <input type="file" id="importFile" accept=".json" style="display:none;">
                    <button class="btn-soft btn-danger" type="button" id="resetStatsBtn">Сброс</button>
                </div>
            </div>

            <div class="kpis">
                <div class="kpi">
                    <div class="k">Лучший WPM</div>
                    <div class="v" id="kpiBestWpm">—</div>
                    <div class="d" id="kpiBestMeta">—</div>
                </div>
                <div class="kpi">
                    <div class="k">Средний WPM</div>
                    <div class="v" id="kpiAvgWpm">—</div>
                    <div class="d">по выбранному периоду</div>
                </div>
                <div class="kpi">
                    <div class="k">Средняя точность</div>
                    <div class="v" id="kpiAvgAcc">—</div>
                    <div class="d">%</div>
                </div>
                <div class="kpi">
                    <div class="k">Серия (дней)</div>
                    <div class="v" id="kpiStreak">—</div>
                    <div class="d" id="kpiStreakMeta">—</div>
                </div>
            </div>

            <div class="insights">
                <div class="ins-card">
                    <div class="ins-title">🎯 Цель на WPM</div>
                    <p class="muted">Поставь цель, и мы покажем прогресс. (Можно поменять)</p>
                    <div class="goal-row">
                        <div><span>Цель:</span> <b id="goalWpmText">50</b> WPM</div>
                        <button class="btn-soft" type="button" id="editGoalBtn">Изменить</button>
                    </div>
                    <div class="progress" aria-label="Прогресс к цели WPM">
                        <i id="goalWpmBar" style="width:0%;"></i>
                    </div>
                    <div class="bar-tip" id="goalWpmTip">—</div>
                </div>

                <div class="ins-card">
                    <div class="ins-title">✅ Качество набора</div>
                    <p class="muted">Точность важнее скорости. Сначала аккуратно, затем быстрее.</p>
                    <div class="goal-row">
                        <div><span>Точность:</span> <b id="qualityAccText">—</b></div>
                        <div><span>Ошибки/попытка:</span> <b id="qualityErrText">—</b></div>
                    </div>
                    <div class="progress" aria-label="Средняя точность">
                        <i id="accBar" style="width:0%;"></i>
                    </div>
                    <div class="bar-tip" id="qualityTip">—</div>
                </div>
            </div>

            <div class="chart">
                <div class="chart-head">
                    <div class="chart-title">График WPM (последние попытки)</div>
                    <div class="legend">
                        <span><i class="dot"></i> WPM</span>
                        <span><i class="dot2"></i> пусто/нет данных</span>
                    </div>
                </div>

                <div class="bars" id="bars"></div>
                <div class="bar-tip" id="barTip">Нажми на столбик, чтобы увидеть подробности.</div>
            </div>

            <div class="actions" style="display:flex; gap:12px; flex-wrap:wrap; margin-top:14px;">
                <a class="btn" href="{{ route('training.practice') }}">Начать практику</a>
                <a class="btn-secondary" href="{{ route('training.games') }}">Перейти к играм</a>
            </div>

        </div>

        <!-- RIGHT -->
        <div class="panel">
            <div class="right-head">
                <div class="right-title">Достижения</div>
                <div class="right-meta" id="rightMeta">—</div>
            </div>

            <div class="badges" id="badges"></div>

            <div class="right-head" style="margin-top:18px;">
                <div class="right-title">История</div>
                <div class="right-meta" id="historyMeta">—</div>
            </div>

            <div class="history-tools">
                <select class="select" id="typeFilter" aria-label="Фильтр типа">
                    <option value="all">Все</option>
                    <option value="practice">Практика</option>
                    <option value="game">Игра</option>
                </select>

                <select class="select" id="sortBy" aria-label="Сортировка">
                    <option value="new">Сначала новые</option>
                    <option value="best">По WPM</option>
                    <option value="acc">По точности</option>
                </select>
            </div>

            <input class="input" id="searchHistory" type="text" placeholder="Поиск по истории (например: 'практика' или '90')" />

            <div class="list" id="historyList"></div>

            <div class="hint">
                Если пусто — зайди в “Практика” и сделай попытку. Результат появится здесь.
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    // ===== storage keys =====
    const KEY = 'ts_results_v1';
    const GOAL_KEY = 'ts_goal_wpm_v1';
    let SERVER_RESULTS = [];

    // ===== elements =====
    const segBtns = Array.from(document.querySelectorAll('.seg-btn'));

    const kBest = document.getElementById('kpiBestWpm');
    const kBestMeta = document.getElementById('kpiBestMeta');
    const kAvg = document.getElementById('kpiAvgWpm');
    const kAcc = document.getElementById('kpiAvgAcc');
    const kStreak = document.getElementById('kpiStreak');
    const kStreakMeta = document.getElementById('kpiStreakMeta');

    const goalText = document.getElementById('goalWpmText');
    const goalBar = document.getElementById('goalWpmBar');
    const goalTip = document.getElementById('goalWpmTip');
    const editGoalBtn = document.getElementById('editGoalBtn');

    const qualityAccText = document.getElementById('qualityAccText');
    const qualityErrText = document.getElementById('qualityErrText');
    const accBar = document.getElementById('accBar');
    const qualityTip = document.getElementById('qualityTip');

    const barsEl = document.getElementById('bars');
    const barTip = document.getElementById('barTip');

    const rightMeta = document.getElementById('rightMeta');
    const badgesEl = document.getElementById('badges');

    const historyMeta = document.getElementById('historyMeta');
    const historyList = document.getElementById('historyList');
    const typeFilter = document.getElementById('typeFilter');
    const sortBy = document.getElementById('sortBy');
    const searchHistory = document.getElementById('searchHistory');

    const exportJsonBtn = document.getElementById('exportJsonBtn');
    const exportCsvBtn = document.getElementById('exportCsvBtn');
    const importBtn = document.getElementById('importBtn');
    const importFile = document.getElementById('importFile');
    const resetBtn = document.getElementById('resetStatsBtn');

    // ===== utils =====
  function normalizeServerResults(rows){
  // приводим поля из БД к твоему формату {ts,type,wpm,acc,errors}
  return (rows || []).map(r => ({
    ts: r.created_at ? new Date(r.created_at).getTime() : Date.now(),
    type: r.mode || 'practice',
    wpm: Number(r.wpm || 0),
    acc: Number(r.accuracy || 0),
    errors: Number(r.errors || 0),
  }));
}

async function refreshFromServer(){
  if (!window.IS_AUTH) return;

  try {
    const res = await fetch(window.RESULTS_MY_URL, {
      headers: { "Accept": "application/json" }
    });
    if (!res.ok) return;

    const rows = await res.json();

    // Нормализуем под формат твоей статистики:
    // твоя статистика ждёт поля: ts, type, wpm, acc, errors
    SERVER_RESULTS = rows.map(r => ({
      ts: new Date(r.created_at).getTime(),
      type: r.mode,                // practice/game
      wpm: Number(r.wpm) || 0,
      acc: Number(r.accuracy) || 0,
      errors: Number(r.errors) || 0,
    }));

    renderAll();
  } catch (e) {
    console.log("refreshFromServer error", e);
  }
}


function load(){
  // если вошёл — берём с сервера
  if (window.IS_AUTH) return SERVER_RESULTS || [];

  // если не вошёл — оставим demo/старый localStorage
  try { return JSON.parse(localStorage.getItem(KEY) || '[]') || []; }
  catch(e){ return []; }
}

    function save(arr){ localStorage.setItem(KEY, JSON.stringify(arr)); }

    function loadGoal(){
        const raw = localStorage.getItem(GOAL_KEY);
        const n = parseInt(raw || '50', 10);
        return Number.isFinite(n) ? Math.min(200, Math.max(10, n)) : 50;
    }
    function saveGoal(n){ localStorage.setItem(GOAL_KEY, String(n)); }

    function fmt(n){ return Number.isFinite(n) ? n : 0; }

    function pad2(x){ return String(x).padStart(2,'0'); }
    function fmtDate(ts){
        const d = new Date(ts);
        return `${pad2(d.getDate())}.${pad2(d.getMonth()+1)} ${pad2(d.getHours())}:${pad2(d.getMinutes())}`;
    }

    function dayKey(ts){
        const d = new Date(ts);
        return `${d.getFullYear()}-${pad2(d.getMonth()+1)}-${pad2(d.getDate())}`;
    }

    function downloadText(filename, text){
        const blob = new Blob([text], {type:'text/plain;charset=utf-8'});
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(()=> URL.revokeObjectURL(a.href), 1000);
    }

    function toCSV(rows){
        const header = ['ts','type','wpm','acc','errors'];
        const lines = [header.join(',')];
        for(const r of rows){
            const line = [
                r.ts,
                (r.type||'practice'),
                fmt(r.wpm),
                fmt(r.acc),
                fmt(r.errors),
            ].join(',');
            lines.push(line);
        }
        return lines.join('\n');
    }

    // ===== range filter =====
    let currentRange = '7'; // default
    function rangeFilter(all){
        if(currentRange === 'all') return all.slice();
        const days = parseInt(currentRange, 10);
        const now = Date.now();
        const from = now - days * 24*60*60*1000;
        return all.filter(x => +x.ts >= from);
    }

    // ===== streak =====
    function calcStreak(all){
        if(!all.length) return {streak:0, last:'—'};
        const daysSet = new Set(all.map(x => dayKey(x.ts)));
        const today = new Date();
        let cur = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        let streak = 0;

        // если сегодня нет, проверяем вчера как старт
        const todayKey = dayKey(cur.getTime());
        if(!daysSet.has(todayKey)){
            cur.setDate(cur.getDate()-1);
        }

        while(true){
            const key = dayKey(cur.getTime());
            if(daysSet.has(key)){
                streak++;
                cur.setDate(cur.getDate()-1);
            } else break;
        }

        const maxDay = [...daysSet].sort().slice(-1)[0] || '—';
        return {streak, last:maxDay};
    }

    // ===== achievements =====
    function buildBadges(stats){
        // простые, но приятные достижения
        const list = [
            { id:'b1', title:'Первый результат', ok: stats.total >= 1, icon:'🥇' },
            { id:'b2', title:'10 попыток', ok: stats.total >= 10, icon:'🔟' },
            { id:'b3', title:'50 попыток', ok: stats.total >= 50, icon:'💪' },
            { id:'b4', title:'100 WPM', ok: stats.bestWpm >= 100, icon:'⚡' },
            { id:'b5', title:'Точность 95%+', ok: stats.bestAcc >= 95, icon:'🎯' },
            { id:'b6', title:'Серия 3 дня', ok: stats.streak >= 3, icon:'🔥' },
            { id:'b7', title:'Серия 7 дней', ok: stats.streak >= 7, icon:'🏆' },
        ];
        return list;
    }

    // ===== rendering =====
    function computeStats(data){
        const total = data.length;
        if(total === 0){
            return {
                total:0,
                bestWpm:0,
                bestAcc:0,
                avgWpm:0,
                avgAcc:0,
                avgErr:0,
                bestItem:null,
                streak:0,
                lastDay:'—'
            };
        }
        const bestItem = data.reduce((a,b)=> (fmt(b.wpm) > fmt(a.wpm) ? b : a), data[0]);
        const bestWpm = fmt(bestItem.wpm);
        const bestAcc = Math.max(...data.map(x => fmt(x.acc)));
        const avgWpm = data.reduce((s,x)=> s+fmt(x.wpm), 0) / total;
        const avgAcc = data.reduce((s,x)=> s+fmt(x.acc), 0) / total;
        const avgErr = data.reduce((s,x)=> s+fmt(x.errors), 0) / total;

        const streakObj = calcStreak(load()); // streak считаем по всем данным, не по периоду (логичнее)
        return {
            total,
            bestWpm,
            bestAcc,
            avgWpm,
            avgAcc,
            avgErr,
            bestItem,
            streak: streakObj.streak,
            lastDay: streakObj.last
        };
    }

    function renderKPIs(stats){
        if(stats.total === 0){
            kBest.textContent = '—';
            kBestMeta.textContent = 'Нет данных';
            kAvg.textContent = '—';
            kAcc.textContent = '—';
            kStreak.textContent = '—';
            kStreakMeta.textContent = '—';
            return;
        }
        kBest.textContent = Math.round(stats.bestWpm);
        kBestMeta.textContent = stats.bestItem ? `Лучшая: ${fmtDate(stats.bestItem.ts)}` : '—';
        kAvg.textContent = Math.round(stats.avgWpm);
        kAcc.textContent = Math.round(stats.avgAcc) + '%';
        kStreak.textContent = stats.streak;
        kStreakMeta.textContent = `последний день: ${stats.lastDay}`;
    }

    function renderGoals(stats){
        const goal = loadGoal();
        goalText.textContent = goal;

        if(stats.total === 0){
            goalBar.style.width = '0%';
            goalTip.textContent = 'Сделай первую попытку в “Практика”.';
        } else {
            const v = Math.max(0, Math.min(100, (stats.avgWpm / goal) * 100));
            goalBar.style.width = v.toFixed(0) + '%';
            const left = Math.max(0, Math.round(goal - stats.avgWpm));
            goalTip.textContent = left <= 0
                ? 'Цель выполнена! Можно поднять планку 🔥'
                : `Осталось примерно ${left} WPM до цели по среднему значению.`;
        }

        // quality
        if(stats.total === 0){
            qualityAccText.textContent = '—';
            qualityErrText.textContent = '—';
            accBar.style.width = '0%';
            qualityTip.textContent = 'Тут появятся советы после результатов.';
        } else {
            const acc = Math.max(0, Math.min(100, stats.avgAcc));
            qualityAccText.textContent = Math.round(acc) + '%';
            qualityErrText.textContent = (stats.avgErr).toFixed(1);
            accBar.style.width = acc.toFixed(0) + '%';

            if(acc >= 95) qualityTip.textContent = 'Супер точность. Можно разгонять скорость.';
            else if(acc >= 90) qualityTip.textContent = 'Хорошо! Чуть больше аккуратности — будет топ.';
            else qualityTip.textContent = 'Сначала точность: печатай медленнее, но без ошибок.';
        }
    }

    function renderBars(data){
        // показываем до 10 последних по выбранному периоду (старые слева, новые справа)
        const last = data.slice(-10);
        if(last.length === 0){
            barsEl.innerHTML = '';
            barTip.textContent = 'Нет данных для графика. Выполни тренировку.';
            return;
        }

        const max = Math.max(10, ...last.map(x => fmt(x.wpm)));
        barsEl.innerHTML = last.map((x, idx) => {
            const wpm = fmt(x.wpm);
            const h = Math.max(8, Math.round((wpm / max) * 100));
            const title = `${(x.type||'practice') === 'game' ? 'Игра' : 'Практика'} • ${fmtDate(x.ts)} • ${Math.round(wpm)} WPM • ${fmt(x.acc)}% • ошибок: ${fmt(x.errors)}`;
            return `<div class="bar" data-i="${idx}" title="${title}">
                        <i style="height:${h}%;"></i>
                    </div>`;
        }).join('');

        barsEl.querySelectorAll('.bar').forEach((el, idx)=>{
            el.addEventListener('click', ()=>{
                const x = last[idx];
                barTip.textContent =
                    `Выбрано: ${(x.type||'practice') === 'game' ? 'Игра' : 'Практика'} • ${fmtDate(x.ts)} • ` +
                    `${Math.round(fmt(x.wpm))} WPM • ${fmt(x.acc)}% • ошибок: ${fmt(x.errors)}`;
            });
        });
    }

    function renderBadges(stats){
        const badges = buildBadges(stats);
        const done = badges.filter(b => b.ok).length;
        rightMeta.textContent = `${done}/${badges.length} получено`;

        badgesEl.innerHTML = badges.map(b => {
            const cls = b.ok ? 'badge-pill' : 'badge-pill is-off';
            return `<div class="${cls}" title="${b.ok ? 'Получено' : 'Пока нет'}">
                        <span style="font-size:16px;">${b.icon}</span>
                        <span>${b.title}</span>
                    </div>`;
        }).join('');
    }

    function applyHistoryUI(allData){
        // берём данные по периоду, но историю фильтруем/сортируем уже тут
        let data = rangeFilter(allData);

        const q = (searchHistory.value || '').trim().toLowerCase();
        const t = typeFilter.value;

        if(t !== 'all'){
            data = data.filter(x => (x.type||'practice') === t);
        }

        if(q){
            data = data.filter(x => {
                const label = (x.type||'practice') === 'game' ? 'игра' : 'практика';
                const text = `${label} ${fmt(x.wpm)} ${fmt(x.acc)} ${fmt(x.errors)} ${fmtDate(x.ts)}`.toLowerCase();
                return text.includes(q);
            });
        }

        // сортировка
        if(sortBy.value === 'new'){
            data = data.slice().sort((a,b)=> +b.ts - +a.ts);
        } else if(sortBy.value === 'best'){
            data = data.slice().sort((a,b)=> fmt(b.wpm) - fmt(a.wpm));
        } else {
            data = data.slice().sort((a,b)=> fmt(b.acc) - fmt(a.acc));
        }

        historyMeta.textContent = data.length ? `${data.length} записей` : 'нет записей';

        if(!data.length){
            historyList.innerHTML = `<div style="color:#6b7280;">Ничего не найдено по фильтрам.</div>`;
            return;
        }

        historyList.innerHTML = data.slice(0, 12).map(x => {
            const type = (x.type||'practice');
            const title = type === 'game' ? 'Игра' : 'Практика';
            return `
                <div class="row">
                    <div class="left">
                        <div class="t">${title}</div>
                        <div class="s">${fmtDate(x.ts)} • ошибок: ${fmt(x.errors)} • точность: ${fmt(x.acc)}%</div>
                    </div>
                    <div class="right">
                        <span>${Math.round(fmt(x.wpm))} WPM</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    function renderAll(){
        const all = load();
        const period = rangeFilter(all);
        const stats = computeStats(period);

        renderKPIs(stats);
        renderGoals(stats);
        renderBars(period);
        renderBadges({
            total: load().length,
            bestWpm: load().length ? Math.max(...load().map(x => fmt(x.wpm))) : 0,
            bestAcc: load().length ? Math.max(...load().map(x => fmt(x.acc))) : 0,
            streak: calcStreak(load()).streak
        });

        // метка сверху истории (показываем общий объём)
        rightMeta.textContent = rightMeta.textContent || '—';
        applyHistoryUI(all);
    }

    // ===== events =====
    segBtns.forEach(btn=>{
        btn.addEventListener('click', ()=>{
            segBtns.forEach(b=> b.classList.remove('is-on'));
            btn.classList.add('is-on');
            currentRange = btn.dataset.range;
            renderAll();
        });
    });

    editGoalBtn?.addEventListener('click', ()=>{
        const cur = loadGoal();
        const v = prompt('Введите цель WPM (10–200):', String(cur));
        if(v === null) return;
        const n = parseInt(v, 10);
        if(!Number.isFinite(n) || n < 10 || n > 200){
            alert('Нужно число от 10 до 200.');
            return;
        }
        saveGoal(n);
        renderAll();
    });

    typeFilter?.addEventListener('change', renderAll);
    sortBy?.addEventListener('change', renderAll);
    searchHistory?.addEventListener('input', renderAll);

    // Export / Import / Reset
    exportJsonBtn?.addEventListener('click', ()=>{
        const data = load();
        downloadText('typingSpeed_results.json', JSON.stringify(data, null, 2));
    });

    exportCsvBtn?.addEventListener('click', ()=>{
        const data = load();
        downloadText('typingSpeed_results.csv', toCSV(data));
    });

    importBtn?.addEventListener('click', ()=> importFile?.click());

    importFile?.addEventListener('change', async ()=>{
        const file = importFile.files && importFile.files[0];
        if(!file) return;

        const text = await file.text();
        let parsed;
        try{
            parsed = JSON.parse(text);
            if(!Array.isArray(parsed)) throw new Error('not array');
        } catch(e){
            alert('Файл должен быть JSON-массивом результатов.');
            return;
        }

        // лёгкая валидация/нормализация
        const cleaned = parsed
            .map(x => ({
                ts: +x.ts || Date.now(),
                type: (x.type === 'game' ? 'game' : 'practice'),
                wpm: Math.max(0, +x.wpm || 0),
                acc: Math.max(0, Math.min(100, +x.acc || 0)),
                errors: Math.max(0, +x.errors || 0),
            }))
            .filter(x => Number.isFinite(x.ts));

        const merged = load().concat(cleaned).sort((a,b)=> +a.ts - +b.ts);
        save(merged);
        importFile.value = '';
        renderAll();
        alert('Импорт выполнен ✅');
    });

    resetBtn?.addEventListener('click', ()=>{
        if(confirm('Сбросить статистику? Это удалит результаты в этом браузере.')){
            save([]);
            renderAll();
        }
    });

    // init
    goalText.textContent = loadGoal();
    renderAll();
    refreshFromServer(); 
})();
</script>
@endpush
