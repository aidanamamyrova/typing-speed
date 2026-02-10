@php
  $slides = [
    ['img'=>'images/rev1.jpg','name'=>'Alina Akimova','meta'=>'Студент • 2 недели практики','text'=>'“Очень удобно. Счётчик ошибок помогает стать аккуратнее. Прогресс видно сразу.”'],
    ['img'=>'images/rev2.jpg','name'=>'Daniyar','meta'=>'Junior • 10 минут в день','text'=>'“Нравится дизайн и то, что можно быстро начать тренировку без лишних шагов.”'],
    ['img'=>'images/rev3.jpg','name'=>'Lola','meta'=>'Офис • для работы','text'=>'“После недели занятий скорость выросла. Самое приятное — понятный результат.”'],
    ['img'=>'images/rev4.jpg','name'=>'Ender','meta'=>'Геймер • тренировки вечером','text'=>'“Простой, но цепляет. Хочется побить свой WPM каждый раз.”'],
    ['img'=>'images/rev5.jpg','name'=>'Aizada','meta'=>'Учёба • подготовка к экзаменам','text'=>'“Короткие занятия дают эффект. Интерфейс спокойный, не перегружает.”'],
  ];
@endphp

<div class="rev-slider" data-rev-slider>
  <div class="rev-slider-head">
    <h2 class="rev-slider-title">Отзывы пользователей</h2>
    <div class="rev-slider-controls">
      <button class="rev-btn" type="button" data-rev-prev aria-label="Назад">←</button>
      <button class="rev-btn" type="button" data-rev-next aria-label="Вперёд">→</button>
    </div>
  </div>

  <div class="rev-viewport">
    <div class="rev-track" data-rev-track>
      @foreach($slides as $s)
        <article class="rev-slide">
          <img class="rev-photo" src="{{ asset($s['img']) }}" alt="{{ $s['name'] }}">
          <div class="rev-content">
            <div class="rev-name">{{ $s['name'] }}</div>
            <div class="rev-meta">{{ $s['meta'] }}</div>
            <p class="rev-text">{{ $s['text'] }}</p>
          </div>
        </article>
      @endforeach
    </div>
  </div>

  <div class="rev-dots" data-rev-dots></div>
</div>
