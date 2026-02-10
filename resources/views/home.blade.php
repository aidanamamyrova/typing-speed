@extends('layouts.app')

@section('title', 'TypingSpeed — онлайн-тренажёр скоропечатания')
@section('description', 'TypingSpeed — онлайн-тренажёр скоропечатания: тренировки скорости, точность, подсчёт ошибок, WPM и прогресс.')

@push('styles')
<style>
   .hero{
         padding: 56px 0 70px;
         position: relative;
         background:
           linear-gradient(120deg, rgba(43,10,69,0.80), rgba(109,40,217,0.80)),
           url("{{ asset('images/hero-typing.png') }}");
       background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
    }

    .hero-inner{ position: relative; }

    .hero .container.hero-inner{
        position: relative;
        padding-left: 32px;
        padding-right: 32px;
    }

    .hero-grid{
        display:grid;
        grid-template-columns: 1fr;
        gap: 18px;
        align-items:start;
        margin-top: 0;
    }

    .badge{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(255,255,255,0.10);
        border: 1px solid rgba(255,255,255,0.18);
        color: rgba(255,255,255,0.92);
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 14px;
    }

    .hero h1{
        margin-top: 0;
        font-size: 48px;
        line-height: 1.02;
        letter-spacing: -0.5px;
        max-width: 860px;
    }

    .hero-sub{
        font-size: 18px;
        line-height: 1.6;
        opacity: 0.92;
        max-width: 720px;
        margin: 0 0 26px;
    }

    .hero-actions{
        display:flex;
        gap: 14px;
        flex-wrap:wrap;
        margin-top: 18px;
    }

    .mini-stats{
        display:grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 12px;
        margin-top: 26px;
        max-width: 680px;
    }

    .mini-stat{
        padding: 14px 14px;
        border-radius: 16px;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.16);
    }
    .mini-stat .k{ font-size: 12px; opacity: 0.85; margin-bottom: 6px; }
    .mini-stat .v{ font-size: 16px; font-weight: 800; margin-bottom: 2px; }
    .mini-stat .d{ font-size: 12px; opacity: 0.85; }

    /* ===== Sections ===== */
    .section-title{
        font-size: 34px;
        margin: 0 0 10px;
    }
    .section-sub{
        color: #6b7280;
        margin: 0 0 26px;
        max-width: 820px;
        line-height:1.55;
    }

    .cards{
        display:grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 22px;
    }
    .card{
        background: #ffffff;
        padding: 26px;
        border-radius: 18px;
        box-shadow: 0 18px 40px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.04);
    }

    /* ===== REVIEWS SLIDER ===== */
    .rev-slider{ margin: 32px 0; }
    .rev-slider-header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin-bottom:14px;
    }
    .rev-slider-title{
      font-size:28px;
      font-weight:900;
      margin:0;
    }
    .rev-slider-controls{ display:flex; gap:10px; }
    .rev-arrow{
      width:44px;height:44px;
      border-radius:14px;
      border:1px solid rgba(0,0,0,.12);
      background:#fff;
      font-size:18px;
      font-weight:900;
      cursor:pointer;
    }
    .rev-window{ overflow:hidden; border-radius:24px; }
    .rev-track{ display:flex; transition:transform .5s ease; }
    .rev-card{
      min-width:100%;
      background:#fff;
      border-radius:24px;
      padding:22px;
      display:grid;
      grid-template-columns:360px 1fr;
      gap:22px;
      box-shadow:0 20px 44px rgba(0,0,0,.10);
    }
    .rev-img{
      width:100%;
      height:260px;
      object-fit:cover;
      border-radius:18px;
    }
    .rev-name{ font-size:22px; font-weight:900; }
    .rev-meta{ color:#6b7280; font-weight:700; margin:6px 0 14px; }
    .rev-text{ font-size:18px; line-height:1.7; }

    .rev-dots{
      display:flex;
      justify-content:center;
      gap:8px;
      margin-top:14px;
    }
    .rev-dot{
      width:10px;height:10px;
      border-radius:999px;
      background:rgba(0,0,0,.18);
      cursor:pointer;
      transition:.25s;
    }
    .rev-dot.active{ width:26px; background:#7c3aed; }

    @media(max-width:900px){
      .rev-card{ grid-template-columns:1fr; }
      .rev-img{ height:220px; }
    }

    /* ===== responsive ===== */
    @media (max-width: 980px){
        .hero{ padding-top: 80px; }
    }
    @media (max-width: 760px){
        .hero h1{ font-size: 40px; }
        .mini-stats{ grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('hero')
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-grid">
            <div>
                <div class="badge">Онлайн-тренажёр по скоропечатанию • Обучение эффективнее с TypingSpeed</div>

                <h1>Добро пожаловать в TypingSpeed!</h1>

                <p class="hero-sub">
                    TypingSpeed помогает развивать навык слепого набора: тренировки с текстом,
                    подсчёт ошибок и оценка скорости (WPM). Подходит для учёбы, работы и ежедневной практики.
                </p>

                <div class="hero-actions">
                    <a class="btn" href="{{ route('training') }}">Начать тренировку</a>
                    <a class="btn-secondary" href="#features">Возможности</a>
                </div>

                <div class="mini-stats">
                    <div class="mini-stat">
                        <div class="k">WPM</div>
                        <div class="v">Скорость</div>
                        <div class="d">слова в минуту</div>
                    </div>
                    <div class="mini-stat">
                        <div class="k">Ошибки</div>
                        <div class="v">Точность</div>
                        <div class="d">подсчёт промахов</div>
                    </div>
                    <div class="mini-stat">
                        <div class="k">Таймер</div>
                        <div class="v">Ритм</div>
                        <div class="d">контроль времени</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<section id="features">
    <h2 class="section-title">Возможности</h2>
    <p class="section-sub">
        Всё расположено логично: основные разделы доступны из верхнего меню, а ключевые действия — рядом с пользователем.
    </p>

    <div class="cards">
        <div class="card" id="feature-training">
            <h3>Тренировка</h3>
            <p style="color:#6b7280; line-height:1.6; margin:10px 0 0;">
                Набор текста по образцу с удобным полем ввода и понятными кнопками управления.
            </p>
        </div>

        <div class="card" id="feature-errors">
            <h3>Подсчёт ошибок</h3>
            <p style="color:#6b7280; line-height:1.6; margin:10px 0 0;">
                Ошибки фиксируются во время набора, чтобы можно было улучшать точность.
            </p>
        </div>

        <div class="card" id="feature-wpm">
            <h3>Измерение скорости (WPM)</h3>
            <p style="color:#6b7280; line-height:1.6; margin:10px 0 0;">
                Оценка скорости печати в словах в минуту для отслеживания прогресса.
            </p>
        </div>

        <div class="card" id="feature-browser">
            <h3>Работа в браузере</h3>
            <p style="color:#6b7280; line-height:1.6; margin:10px 0 0;">
                Приложение открывается в браузере и не требует установки дополнительных программ.
            </p>
        </div>
    </div>
</section>

<section style="margin-top: 44px;" id="how">
    <h2 class="section-title">Как это работает</h2>
    <p class="section-sub">Быстрый и понятный процесс: открыл → набрал → получил результат.</p>

    <div class="steps" style="display:grid; gap:14px; max-width:900px;">
        <div class="step" style="background:#fff; border-radius:16px; padding:16px 18px; box-shadow:0 18px 40px rgba(0,0,0,0.07); border:1px solid rgba(0,0,0,0.04); display:flex; gap:14px; align-items:flex-start;">
            <div class="step-num" style="width:34px;height:34px;border-radius:12px;background:#f5f3ff;border:1px solid #ede9fe;display:flex;align-items:center;justify-content:center;font-weight:900;color:#5b21b6;flex:0 0 auto;">1</div>
            <div>
                <h4 style="margin:0 0 6px;">Открой тренировку</h4>
                <p style="margin:0; color:#6b7280; line-height:1.55;">Перейди в раздел “Тренировка” и начни упражнение.</p>
            </div>
        </div>

        <div class="step" style="background:#fff; border-radius:16px; padding:16px 18px; box-shadow:0 18px 40px rgba(0,0,0,0.07); border:1px solid rgba(0,0,0,0.04); display:flex; gap:14px; align-items:flex-start;">
            <div class="step-num" style="width:34px;height:34px;border-radius:12px;background:#f5f3ff;border:1px solid #ede9fe;display:flex;align-items:center;justify-content:center;font-weight:900;color:#5b21b6;flex:0 0 auto;">2</div>
            <div>
                <h4 style="margin:0 0 6px;">Набирай текст</h4>
                <p style="margin:0; color:#6b7280; line-height:1.55;">Печатай предложенный текст в поле ввода, стараясь не ошибаться.</p>
            </div>
        </div>

        <div class="step" style="background:#fff; border-radius:16px; padding:16px 18px; box-shadow:0 18px 40px rgba(0,0,0,0.07); border:1px solid rgba(0,0,0,0.04); display:flex; gap:14px; align-items:flex-start;">
            <div class="step-num" style="width:34px;height:34px;border-radius:12px;background:#f5f3ff;border:1px solid #ede9fe;display:flex;align-items:center;justify-content:center;font-weight:900;color:#5b21b6;flex:0 0 auto;">3</div>
            <div>
                <h4 style="margin:0 0 6px;">Смотри результат</h4>
                <p style="margin:0; color:#6b7280; line-height:1.55;">После завершения можно увидеть скорость (WPM) и количество ошибок.</p>
            </div>
        </div>
    </div>
</section>

<div class="rev-slider" id="revSlider">
  <div class="rev-slider-header">
    <h2 class="rev-slider-title">Отзывы пользователей</h2>
    <div class="rev-slider-controls">
      <button class="rev-arrow" onclick="revPrev()">←</button>
      <button class="rev-arrow" onclick="revNext()">→</button>
    </div>
  </div>

  <div class="rev-window">
    <div class="rev-track" id="revTrack">

      <div class="rev-card">
        <img class="rev-img" src="{{ asset('images/rew1.png') }}">
        <div>
          <div class="rev-name">Alina Akimova</div>
          <div class="rev-meta">Студент</div>
          <p class="rev-text">Мне очень нравится! Удобный интерфейс, сразу видно прогресс и ошибки.</p>
        </div>
      </div>

      <div class="rev-card">
        <img class="rev-img" src="{{ asset('images/rew2.png') }}">
        <div>
          <div class="rev-name">Elaman</div>
          <div class="rev-meta">Junior developer</div>
          <p class="rev-text">Минимум лишнего, приятный темп. Захожу каждый день хотя бы на 10 минут.</p>
        </div>
      </div>

      <div class="rev-card">
        <img class="rev-img" src="{{ asset('images/rew3.png') }}">
        <div>
          <div class="rev-name">Lola</div>
          <div class="rev-meta">Офисная работа</div>
          <p class="rev-text">Очень приятный дизайн. После недели занятий скорость реально выросла.</p>
        </div>
      </div>

      <div class="rev-card">
        <img class="rev-img" src="{{ asset('images/rew4.png') }}">
        <div>
          <div class="rev-name">Ender</div>
          <div class="rev-meta">Геймер</div>
          <p class="rev-text">Затягивает. Хочется каждый раз побить предыдущий результат.</p>
        </div>
      </div>

      <div class="rev-card">
        <img class="rev-img" src="{{ asset('images/rew5.png') }}">
        <div>
          <div class="rev-name">Aizada</div>
          <div class="rev-meta">Учёба</div>
          <p class="rev-text">Спокойный интерфейс, ничего не отвлекает. Отлично для подготовки.</p>
        </div>
      </div>

    </div>
  </div>

  <div class="rev-dots" id="revDots"></div>
</div>

<script>
let revIndex = 0;
const revTrack = document.getElementById('revTrack');
const revCards = revTrack.children;
const revDots = document.getElementById('revDots');

for(let i=0;i<revCards.length;i++){
  const dot = document.createElement('div');
  dot.className = 'rev-dot' + (i===0 ? ' active' : '');
  dot.onclick = () => { revIndex=i; updateRev(); };
  revDots.appendChild(dot);
}

function updateRev(){
  revTrack.style.transform = `translateX(-${revIndex*100}%)`;
  [...revDots.children].forEach((d,i)=>d.classList.toggle('active', i===revIndex));
}

function revNext(){
  revIndex = (revIndex + 1) % revCards.length;
  updateRev();
}

function revPrev(){
  revIndex = (revIndex - 1 + revCards.length) % revCards.length;
  updateRev();
}

setInterval(revNext, 2000);
</script>

<section style="margin-top: 44px;" id="faq">
    <h2 class="section-title">FAQ</h2>
    <p class="section-sub">Ответы на частые вопросы.</p>

    <div class="faq" style="max-width:900px; display:grid; gap:12px;">
        <details class="faq-item" style="background:#fff; border-radius:16px; padding:14px 16px; box-shadow:0 18px 40px rgba(0,0,0,0.07); border:1px solid rgba(0,0,0,0.04);">
            <summary style="cursor:pointer; font-weight:800;">Что такое WPM?</summary>
            <p style="margin:10px 0 0; color:#6b7280; line-height:1.6;">
                WPM (words per minute) — количество слов в минуту. Обычно “слово” считают как 5 символов с пробелами.
            </p>
        </details>

        <details class="faq-item" style="background:#fff; border-radius:16px; padding:14px 16px; box-shadow:0 18px 40px rgba(0,0,0,0.07); border:1px solid rgba(0,0,0,0.04);">
            <summary style="cursor:pointer; font-weight:800;">Как быстрее повысить скорость печати?</summary>
            <p style="margin:10px 0 0; color:#6b7280; line-height:1.6;">
                Регулярность важнее “марафонов”. Лучше 10–15 минут ежедневно: сначала точность, затем скорость.
            </p>
        </details>

        <details class="faq-item" style="background:#fff; border-radius:16px; padding:14px 16px; box-shadow:0 18px 40px rgba(0,0,0,0.07); border:1px solid rgba(0,0,0,0.04);">
            <summary style="cursor:pointer; font-weight:800;">Нужно ли регистрироваться?</summary>
            <p style="margin:10px 0 0; color:#6b7280; line-height:1.6;">
                Для базовой тренировки — нет. Авторизация нужна, если добавлять сохранение результатов и личную статистику.
            </p>
        </details>
    </div>
</section>
@endsection
