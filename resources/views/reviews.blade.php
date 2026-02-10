@extends('layouts.app')

@section('title', 'Отзывы — TypingSpeed')

@push('styles')
<style>
  /* ===== BIG RECTANGLE SLIDER ===== */
.rev-slider{
  margin-top: 18px;
  margin-bottom: 18px;
}

.rev-slider-head{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap: 14px;
  margin: 0 0 10px;
}

.rev-slider-title{
  margin:0;
  font-size: 26px;
}

.rev-slider-controls{
  display:flex;
  gap: 10px;
}

.rev-btn{
  width: 44px;
  height: 44px;
  border-radius: 14px;
  border: 1px solid rgba(0,0,0,.12);
  background:#fff;
  cursor:pointer;
  font-weight:900;
  box-shadow: 0 10px 24px rgba(0,0,0,0.06);
}

.rev-viewport{
  overflow:hidden;
  border-radius: 22px;
}

.rev-track{
  display:flex;
  transition: transform .38s ease;
  will-change: transform;
}

.rev-slide{
  min-width: 100%;
  flex-shrink: 0;
  display:grid;
  grid-template-columns: 360px 1fr;
  gap: 18px;
  align-items:stretch;
  background:#fff;
  border: 1px solid rgba(0,0,0,0.04);
  border-radius: 22px;
  box-shadow: 0 18px 40px rgba(0,0,0,0.08);
  padding: 18px;
}

.rev-photo{
  width: 100%;
  height: 260px;
  object-fit: cover;
  border-radius: 18px;
  border: 1px solid rgba(0,0,0,.08);
}

.rev-content{
  display:flex;
  flex-direction:column;
  justify-content:center;
  padding: 6px 6px;
}

.rev-name{
  font-weight: 900;
  font-size: 22px;
  margin-bottom: 6px;
}

.rev-meta{
  color:#6b7280;
  font-weight:700;
  margin-bottom: 12px;
}

.rev-text{
  margin:0;
  font-size: 18px;
  line-height: 1.7;
  color:#111827;
}

.rev-dots{
  display:flex;
  gap: 8px;
  justify-content:center;
  margin-top: 12px;
}

.rev-dot{
  width: 10px;
  height: 10px;
  border-radius: 999px;
  border: 1px solid rgba(0,0,0,.18);
  background: rgba(0,0,0,.08);
  cursor:pointer;
}

.rev-dot.is-active{
  width: 26px;
  background: rgba(124,58,237,.85);
  border-color: rgba(124,58,237,.90);
}

@media (max-width: 900px){
  .rev-slide{ grid-template-columns: 1fr; }
  .rev-photo{ height: 220px; }
  .rev-text{ font-size: 16px; }
}

</style>
@endpush


@section('content')
<div class="wrap">

  <h1>Обратная связь</h1>
  <p style="color:#6b7280;">Мы рады вашим отзывам, комментариям и любым вопросам</p>

  {{-- УСПЕХ/ОШИБКИ --}}
  @if(session('success'))
    <div style="margin:12px 0; padding:12px 14px; border-radius:14px; background:rgba(34,197,94,.10); border:1px solid rgba(34,197,94,.25); color:#065f46; font-weight:900;">
      Отправлено ✅
    </div>
  @endif

  @if($errors->any())
    <div style="margin:12px 0; padding:12px 14px; border-radius:14px; background:#fff0f0; border:1px solid #ffb6b6;">
      <b>Проверь поля:</b>
      <ul style="margin:8px 0 0 18px;">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  {{-- 1) ФОРМА "НАПИСАТЬ" --}}
  <div class="card" style="padding:18px; border-radius:18px; background:#fff; margin-top:14px;">
    <h2 style="margin:0 0 10px;">Написать</h2>

    <form method="POST" action="{{ route('reviews.store') }}">
      @csrf
      <input type="hidden" name="parent_id" value="">

      <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <input name="name" placeholder="Имя (необязательно)"
               value="{{ old('name', auth()->user()->name ?? '') }}"
               style="width:260px; padding:10px 12px; border-radius:12px; border:1px solid #d1d5db;">
        <textarea name="text" placeholder="Твой отзыв..."
                  style="flex:1; min-width:320px; min-height:80px; padding:10px 12px; border-radius:12px; border:1px solid #d1d5db;">{{ old('text') }}</textarea>

        <button type="submit" style="padding:10px 14px; border-radius:12px; border:0; background:#7c3aed; color:#fff; font-weight:900; cursor:pointer;">
          Отправить
        </button>
      </div>
    </form>
  </div>

  {{-- ====== SLIDER: 5 карточек (между "Написать" и "Комментарии") ====== --}}
<div class="rev-slider" id="revSlider">
  <div class="rev-slider-head">
    <h2 class="rev-slider-title">Отзывы пользователей</h2>
    <div class="rev-slider-controls">
      <button class="rev-btn" type="button" id="revPrev" aria-label="Назад">←</button>
      <button class="rev-btn" type="button" id="revNext" aria-label="Вперёд">→</button>
    </div>
  </div>

  <div class="rev-viewport">
    <div class="rev-track" id="revTrack">

      {{-- 1 --}}
      <article class="rev-slide">
        <img class="rev-photo" src="{{ asset('images/rew1.png') }}" alt="Отзыв 1">
        <div class="rev-content">
          <div class="rev-name">Alina Akimova</div>
          <div class="rev-meta">Студент • 2 недели практики</div>
          <p class="rev-text">“Счётчик ошибок реально помогает стать аккуратнее. Прогресс видно сразу.”</p>
        </div>
      </article>

      {{-- 2 --}}
      <article class="rev-slide">
        <img class="rev-photo" src="{{ asset('images/rew2.png') }}" alt="Отзыв 2">
        <div class="rev-content">
          <div class="rev-name">Elaman</div>
          <div class="rev-meta">Junior • каждый день по 10 минут</div>
          <p class="rev-text">“Нравится дизайн и то, что можно быстро начать тренировку без лишних шагов.”</p>
        </div>
      </article>

      {{-- 3 --}}
      <article class="rev-slide">
        <img class="rev-photo" src="{{ asset('images/rew3.png') }}" alt="Отзыв 3">
        <div class="rev-content">
          <div class="rev-name">Lola</div>
          <div class="rev-meta">Офис • для работы</div>
          <p class="rev-text">“После недели занятий скорость выросла. Самое приятное — понятный результат.”</p>
        </div>
      </article>

      {{-- 4 --}}
      <article class="rev-slide">
        <img class="rev-photo" src="{{ asset('images/rew4.png') }}" alt="Отзыв 4">
        <div class="rev-content">
          <div class="rev-name">Ender</div>
          <div class="rev-meta">Геймер • тренировки вечером</div>
          <p class="rev-text">“Тренажёр простой, но цепляет. Хочется побить свой WPM каждый раз.”</p>
        </div>
      </article>

      {{-- 5 --}}
      <article class="rev-slide">
        <img class="rev-photo" src="{{ asset('images/rew5.png') }}" alt="Отзыв 5">
        <div class="rev-content">
          <div class="rev-name">Aizada</div>
          <div class="rev-meta">Учёба • подготовка к экзаменам</div>
          <p class="rev-text">“Короткие занятия дают эффект. Интерфейс спокойный, не перегружает.”</p>
        </div>
      </article>

    </div>
  </div>

  <div class="rev-dots" id="revDots" aria-label="Навигация по слайдам"></div>
</div>
{{-- ====== /SLIDER ====== --}}


  {{--  СПИСОК КОММЕНТАРИЕВ ПОСЛЕ ФОРМЫ --}}
  <div style="margin-top:22px;">
    <h2 style="margin:0 0 10px;">Комментарии</h2>

    @forelse($reviews as $review)
      @include('partials.review_item', ['review' => $review])
    @empty
      <div style="color:#6b7280;">Пока отзывов нет — оставь первый 🙂</div>
    @endforelse
  </div>

</div>

@push('scripts')
<script>
document.addEventListener('click', (e) => {
  const btn = e.target.closest('.reply-btn');
  if (btn) {
    const id = btn.dataset.id;
    const box = document.getElementById('reply-form-' + id);
    if (box) {
      box.style.display = (box.style.display === 'none' || !box.style.display) ? 'block' : 'none';
    }
  }

  const cancel = e.target.closest('.cancel-reply');
  if (cancel) {
    const id = cancel.dataset.id;
    const box = document.getElementById('reply-form-' + id);
    if (box) box.style.display = 'none';
  }
});
</script>
@endpush

<script>
document.addEventListener('DOMContentLoaded', () => {
  const track = document.getElementById('revTrack');
  const slides = document.querySelectorAll('.rev-slide');
  const prev = document.getElementById('revPrev');
  const next = document.getElementById('revNext');
  const dotsWrap = document.getElementById('revDots');

  let index = 0;
  const total = slides.length;

  // dots
  const dots = [];
  slides.forEach((_, i) => {
    const d = document.createElement('span');
    d.className = 'rev-dot' + (i === 0 ? ' is-active' : '');
    d.onclick = () => {
      index = i;
      update();
    };
    dotsWrap.appendChild(d);
    dots.push(d);
  });

  function update(){
    track.style.transform = `translateX(-${index * 100}%)`;
    dots.forEach((d, i) => d.classList.toggle('is-active', i === index));
  }

  next.onclick = () => {
    index = (index + 1) % total;
    update();
  };

  prev.onclick = () => {
    index = (index - 1 + total) % total;
    update();
  };

  // 🔥 АВТОПРОКРУТКА КАРТОЧЕК
  let timer = setInterval(() => {
    index = (index + 1) % total;
    update();
  }, 4000);

  // пауза при наведении
  const slider = document.getElementById('revSlider');
  slider.addEventListener('mouseenter', () => clearInterval(timer));
  slider.addEventListener('mouseleave', () => {
    timer = setInterval(() => {
      index = (index + 1) % total;
      update();
    }, 2000);
  });
});
</script>



@endsection
