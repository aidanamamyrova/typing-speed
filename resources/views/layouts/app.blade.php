{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'TypingSpeed')</title>
    <meta name="description" content="@yield('description', 'TypingSpeed — онлайн-тренажёр скоропечатания. Тренировки, скорость, точность, статистика.')">

    <!-- ✅ СТОРОННИЙ CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root{
            --bg:#f4f5f7;
            --text:#0b1220;
            --muted:#6b7280;
            --card:#ffffff;
            --purple1:#2b0a45;
            --purple2:#6d28d9;
            --accent:#8b5cf6;
            --accent2:#7c3aed;
            --border:#e5e7eb;
        }

        *{ box-sizing:border-box; }
        body{
            margin:0;
            font-family:'Segoe UI', Arial, sans-serif;
            background:var(--bg);
            color:var(--text);
        }
        a{ text-decoration:none; }

        /* ===== CONTAINER ===== */
        .container{
            max-width: 1360px;
            margin: 0 auto;
            padding-left: 32px;
            padding-right: 32px;
        }

        /* ============================================================
           ✅ 2-LEVEL HEADER (TOPBAR + NAV2)
           ============================================================ */

        /* ===== TOP HEADER ===== */
        .topbar{
            position: sticky;
            top: 0;
            z-index: 120;
            background: linear-gradient(120deg, rgba(43,10,69,0.96), rgba(63,22,120,0.96));
            box-shadow: 0 10px 30px rgba(0,0,0,0.20);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.10);
        }
        .topbar .nav{
            height:64px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            width:100%;
            gap:18px;
        }

        /* бренд в topbar */
        .brand{
            display:flex;
            align-items:center;
            gap:12px;
            color:#fff;
            font-weight:800;
            flex: 0 0 auto;
        }
        .brand svg{
            box-shadow: 0 10px 22px rgba(0,0,0,0.25);
            border-radius:12px;
        }
        .brand .name{
            font-size:20px;
            letter-spacing:0.2px;
        }

        /* справа в topbar (только auth/profile) */
        .topbar-actions{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .top-link{
            color:#e9d5ff;
            font-weight:600;
            padding:10px 14px;
            border-radius:999px;
            border: 1px solid rgba(255,255,255,0.18);
            background: rgba(255,255,255,0.08);
            transition: .15s ease;
        }
        .top-link:hover{ color:#fff; background: rgba(255,255,255,0.12); }

        .top-link.primary{
            background: rgba(255,255,255,0.92);
            color:#2b0a45;
            border-color: rgba(255,255,255,0.92);
            font-weight:800;
        }
        .top-link.primary:hover{ background:#fff; }

     /* ===== NAV BAR (second line) ===== */
.nav2{
  position: sticky;
  top: 64px;
  z-index: 95;
  background: #c7b5ec; /* белая */
  border-bottom: 1px solid rgba(109,40,217,0.15); /* ✅ было # (ошибка) */
}

/* внутренний контейнер */
.nav2 .nav2-inner{
  height:56px;
  display:flex;
  align-items:center;
  gap:16px;
}

/* меню */
.nav2 .menu{
  display:flex;
  align-items:center;
  gap:36px;
  flex: 1 1 auto;
  min-width: 0;
}

/* ссылки меню - чистый текст */
.nav2 .menu > a,
.nav2 .menu .menu-dd__link{
  color:#6d28d9;
  font-weight:700;
  background:transparent;
  border:none;
  padding:6px 0;
  border-radius:10px;
}

.nav2 .menu > a:hover,
.nav2 .menu .menu-dd__link:hover{
  background:#f5f3ff;
  color:#5b21b6;
  padding:6px 10px; /* hover чуть шире */
}

/* dropdown */
.menu-dd{
  position:relative;
  display:inline-flex;
  align-items:center;
  gap:6px;
}

.menu-dd__btn{
  width:36px;
  height:36px;
  border-radius:12px;
  background:#f5f3ff;
  border:1px solid #ddd6fe;
  color:#6d28d9;
  cursor:pointer;
  display:flex;
  align-items:center;
  justify-content:center;
  transition:.15s ease;
}
.menu-dd__btn:hover{ background:#ede9fe; }

.menu-dd__panel{
  position:absolute;
  top:52px;
  left:0;
  min-width:240px;
  padding:8px;
  border-radius:14px;
  background: rgba(20, 6, 34, 0.78);
  border: 1px solid rgba(255,255,255,0.14);
  backdrop-filter: blur(12px);
  box-shadow: 0 18px 44px rgba(0,0,0,0.35);
  display:none;
  z-index:200;
}
.menu-dd__panel a{
  display:flex;
  align-items:center;
  gap:10px;
  padding:10px 10px;
  border-radius:12px;
  color:#f3e8ff;
  font-weight:700;
}
.menu-dd__panel a:hover{
  background: rgba(255,255,255,0.10);
  color:#fff;
}
.menu-dd.is-open .menu-dd__panel{ display:block; }

/* ===== NAV2 SEARCH ===== */
.nav2-search{
  flex: 0 0 360px;
  max-width: 34vw;
  position: relative;
  margin-left:auto;
  z-index: 9999;               /* ✅ чтобы точно поверх */
}

.nav2-search form{
  display:flex;
  align-items:center;
  gap:8px;

  height:40px;
  background: linear-gradient(120deg, #2b0a45, #3b0764);
  border: 1px solid rgba(255,255,255,0.18);
  border-radius: 18px;
  padding: 0 10px;
  box-shadow: 0 10px 26px rgba(43,10,69,0.35);
}

/* ✅ если у тебя иконка <i> внутри form */
.nav2-search i,
.nav2-search svg{
  color:#f5f3ff;
  fill:#f5f3ff;
  opacity:.9;
}

.nav2-search input{
  flex:1;
  background: transparent;
  border:none;
  outline:none;
  color:#ffffff;               /* ✅ было тёмным */
  font-size:13px;
  line-height:1;
  min-width: 0;
}

.nav2-search input::placeholder{
  color: rgba(216,180,254,0.95);
}

/* кнопка Найти */
.nav2-search button{
background: transparent; 
  height:32px;
  padding: 0 12px;
  border-radius:999px;
  border:none;
  color:#fff;
  font-weight:800;
  cursor:pointer;
}
.nav2-search button:hover{ background:#5b21b6; }

/* подсказки */
.nav2-results{
  position:absolute;
  top: 48px;
  left:0;
  right:0;
  border-radius:14px;
  overflow:hidden;
  border: 1px solid rgba(255,255,255,0.16);
  background: rgba(20, 6, 34, 0.78);
  backdrop-filter: blur(12px);
  box-shadow: 0 18px 44px rgba(0,0,0,0.35);
  display:none;
  z-index: 120;
}
.nav2-results a{
  display:flex;
  gap:10px;
  align-items:center;
  padding: 10px 12px;
  color:#fff;
  border-bottom: 1px solid rgba(255,255,255,0.10);
}
.nav2-results a:hover{ background: rgba(255,255,255,0.12); }
.nav2-results a:last-child{ border-bottom:none; }

.pill{
  font-size:12px;
  padding: 4px 10px;
  border-radius:999px;
  background: rgba(0,0,0,0.18);
  border: 1px solid rgba(255,255,255,0.14);
  opacity:0.95;
}

        /* ===== HERO BASE ===== */
        .hero{
            background: linear-gradient(120deg, var(--purple1), var(--purple2));
            color:#fff;
            padding: 90px 0 70px;
        }

        /* ===== BUTTONS ===== */
        .btn{
            display:inline-block;
            padding: 14px 28px;
            background: var(--accent);
            color:#fff;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 700;
            border:none;
            cursor:pointer;
            box-shadow: 0 18px 36px rgba(139,92,246,0.35);
            transition: 0.15s ease;
        }
        .btn:hover{ background: var(--accent2); transform: translateY(-1px); }

        .btn-secondary{
            display:inline-block;
            padding: 14px 28px;
            border-radius: 999px;
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.22);
            color:#fff;
            font-weight:700;
            transition: 0.15s ease;
        }
        .btn-secondary:hover{ background: rgba(255,255,255,0.16); transform: translateY(-1px); }

        /* ===== MAIN ===== */
        main{
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

       
      /* ===== FOOTER ===== */
.site-footer{
    margin-top: 80px;
    background: linear-gradient(120deg, #2b0a45, #4c1d95);
    color: #e9d5ff;
}

.footer-grid{
    display:grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 32px;
    padding: 48px 0 36px;
}

.footer-brand{
    font-size: 22px;
    font-weight: 900;
    margin-bottom: 10px;
}

.footer-text{
    color: rgba(255,255,255,0.85);
    line-height: 1.6;
    max-width: 320px;
}

.footer-title{
    font-weight: 800;
    margin-bottom: 12px;
    font-size: 16px;
}

.footer-list{
    list-style:none;
    padding:0;
    margin:0;
    display:grid;
    gap:10px;
}
.footer-list li{
    display:flex;
    align-items:center;
    gap:10px;
}
.footer-list a{
    color:#e9d5ff;
    text-decoration:none;
}
.footer-list a:hover{
    text-decoration:underline;
}

.footer-socials{
    display:flex;
    gap:14px;
}
.footer-socials a{
    width:42px;
    height:42px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: rgba(255,255,255,0.12);
    border:1px solid rgba(255,255,255,0.18);
    color:#fff;
    font-size:18px;
    transition:.2s ease;
}
.footer-socials a:hover{
    background: rgba(255,255,255,0.22);
    transform: translateY(-2px);
}

.footer-bottom{
    border-top: 1px solid rgba(255,255,255,0.15);
    padding: 16px 0;
    text-align:center;
    font-size:14px;
    color: rgba(255,255,255,0.75);
}

/* ===== responsive ===== */
@media(max-width: 900px){
    .footer-grid{
        grid-template-columns: 1fr;
        gap: 28px;
        padding: 40px 0 30px;
    }
}


        /* ===== RESPONSIVE ===== */
        @media (max-width: 980px){
            .nav2 .nav2-inner{ flex-wrap:wrap; height:auto; padding: 10px 0; }
            .nav2-search{ flex: 1 1 100%; max-width: 100%; }
        }
        @media (max-width: 760px){
            .hero{ padding: 70px 0 55px; }
            .menu{ gap:10px; }
            .container{ padding-left: 20px; padding-right: 20px; }
        }

        /* ===== USER DROPDOWN ===== */
        .user-dd{
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .user-dd__btn{
            display:inline-flex;
            align-items:center;
            gap:10px;
            padding:8px 10px;
            border-radius:12px;
            border: 1px solid rgba(255,255,255,0.18);
            background: rgba(255,255,255,0.10);
            cursor:pointer;
            color:#fff;
            transition:.15s ease;
        }
        .user-dd__btn:hover{ background: rgba(255,255,255,0.16); }

        .user-dd__avatar{
            width:28px;height:28px;
            border-radius:10px;
            background:#ede9fe;
            color:#4c1d95;
            font-weight:900;
            display:flex;align-items:center;justify-content:center;
            overflow:hidden;
        }
        .user-dd__avatar img{ width:100%; height:100%; object-fit:cover; }

        .user-dd__name{
            max-width:140px;
            overflow:hidden;
            text-overflow:ellipsis;
            white-space:nowrap;
            font-weight:700;
        }

        .user-dd__panel{
            position:absolute;
            top: 48px;
            right: 0;
            min-width: 220px;
            padding: 8px;
            border-radius: 14px;
            background: rgba(20, 6, 34, 0.78);
            border: 1px solid rgba(255,255,255,0.14);
            backdrop-filter: blur(12px);
            box-shadow: 0 18px 44px rgba(0,0,0,0.35);
            display:none;
            z-index: 260;
        }
        .user-dd__panel a,
        .user-dd__panel button{
            width:100%;
            display:flex;
            align-items:center;
            gap:10px;
            padding:10px 10px;
            border-radius:12px;
            color:#f3e8ff;
            font-weight:700;
            background: transparent;
            border: 0;
            cursor: pointer;
            text-align:left;
        }
        .user-dd__panel a:hover,
        .user-dd__panel button:hover{
            background: rgba(255,255,255,0.10);
            color:#fff;
        }
        .user-dd.is-open .user-dd__panel{ display:block; }

    </style>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
      window.IS_AUTH = @json(auth()->check());
      window.AUTH_USER_ID = @json(auth()->id());
      window.RESULTS_STORE_URL = @json(route('results.store'));
      window.RESULTS_MY_URL = @json(route('results.my'));
    </script>

    <script>
    document.addEventListener('click', function(e){
      const btn = e.target.closest('[data-eye]');
      if(!btn) return;
      const wrap = btn.closest('.pw-wrap');
      const input = wrap?.querySelector('input[data-pw]');
      if(!input) return;
      input.type = (input.type === 'password') ? 'text' : 'password';
    });
    </script>

    @stack('styles')
</head>

<script src="{{ asset('js/results.js') }}"></script>

<body>

{{-- ===== TOP HEADER (logo + auth) ===== --}}
<header class="topbar">
    <div class="container">
        <div class="nav">

            <a class="brand" href="{{ route('home') }}" aria-label="TypingSpeed — главная">
                <svg width="42" height="42" viewBox="0 0 42 42"
                     xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <linearGradient id="logoGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#a78bfa"/>
                            <stop offset="100%" stop-color="#7c3aed"/>
                        </linearGradient>
                    </defs>

                    <rect x="2" y="2" width="38" height="38" rx="12" fill="url(#logoGrad)"/>
                    <text x="21" y="26"
                          text-anchor="middle"
                          font-size="16"
                          font-weight="800"
                          fill="white"
                          font-family="Segoe UI, Arial, sans-serif">TS</text>
                    <path d="M12 30h18"
                          stroke="rgba(255,255,255,0.65)"
                          stroke-width="2"
                          stroke-linecap="round"/>
                </svg>

                <span class="name">TypingSpeed</span>
            </a>

            <div class="topbar-actions">
                @guest
                    <a class="top-link primary" href="{{ route('register') }}">Регистрация</a>
                    <a class="top-link" href="{{ route('login') }}">Войти</a>
                @endguest

                @auth
                    <div class="user-dd" id="userDD">
                        <button class="user-dd__btn" type="button" aria-label="Открыть меню профиля" aria-expanded="false">
                            <span class="user-dd__avatar">
                                @if(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar }}" alt="avatar">
                                @else
                                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                                @endif
                            </span>
                            <span class="user-dd__name">{{ auth()->user()->name }}</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>

                        <div class="user-dd__panel" role="menu" aria-label="Меню профиля">
                            <a role="menuitem" href="{{ route('profile') }}">
                                <i class="fa-solid fa-user"></i> Мой профиль
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" role="menuitem">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Выйти
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>

        </div>
    </div>
</header>

{{-- ===== NAV BAR (menu + search) ===== --}}
<nav class="nav2">
    <div class="container">
        <div class="nav2-inner">

            <nav class="menu">
                <a href="{{ route('home') }}">Главная</a>

                <div class="menu-dd" id="trainingDD">
                    <a class="menu-dd__link" href="{{ route('training') }}">Тренировка</a>

                    <button class="menu-dd__btn" type="button"
                            aria-label="Открыть подменю Тренировка" aria-expanded="false">
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>

                    <div class="menu-dd__panel" role="menu" aria-label="Подстраницы тренировки">
                        <a role="menuitem" href="{{ route('training') }}">
                            <i class="fa-solid fa-chart-line"></i> Статистика
                        </a>
                        <a role="menuitem" href="{{ route('training.practice') }}">
                            <i class="fa-solid fa-keyboard"></i> Практика
                        </a>
                        <a role="menuitem" href="{{ route('training.games') }}">
                            <i class="fa-solid fa-gamepad"></i> Игры
                        </a>
                    </div>
                </div>

                <a href="{{ route('reviews') }}">Отзывы</a>
            </nav>

            <div class="nav2-search">
                <form id="siteSearchForm" onsubmit="return false;">
                    <i class="fa-solid fa-magnifying-glass" style="color:rgba(255,255,255,0.92)"></i>
                    <input id="siteSearchInput" type="text" placeholder="Поиск по сайту..." autocomplete="off">
                    <button type="button" id="siteSearchBtn">Найти</button>
                </form>
                <div id="siteSearchResults" class="nav2-results"></div>
            </div>

        </div>
    </div>
</nav>

@yield('hero')

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">

        <!-- Бренд -->
        <div class="footer-col">
            <div class="footer-brand">TypingSpeed</div>
            <p class="footer-text">
                Онлайн-тренажёр скоропечатания для учёбы, работы и ежедневной практики.
            </p>
        </div>

        <!-- Контакты -->
        <div class="footer-col">
            <div class="footer-title">Контакты</div>
            <ul class="footer-list">
                <li>
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:support@typingspeed.site">typingspeed@gmail.com</a>
                </li>
                <li>
                    <i class="fa-solid fa-paper-plane"></i>
                    Telegram: @typingspeed
                </li>
            </ul>
        </div>

        <!-- Поделиться -->
        <div class="footer-col">
            <div class="footer-title">Поделиться</div>
            <div class="footer-socials">
                <a href="#" title="Telegram"><i class="fa-brands fa-telegram"></i></a>
                <a href="#" title="VK"><i class="fa-brands fa-vk"></i></a>
                <a href="#" title="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" title="Facebook"><i class="fa-brands fa-facebook"></i></a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        © {{ date('Y') }} TypingSpeed • Онлайн-тренажёр скоропечатания
    </div>
</footer>


@stack('scripts')

<script>
/* ===== Dropdown "Тренировка" ===== */
(function(){
    const dd = document.getElementById('trainingDD');
    if(!dd) return;

    const btn = dd.querySelector('.menu-dd__btn');

    function closeDD(){
        dd.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
    }
    function toggleDD(){
        const isOpen = dd.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(isOpen));
    }

    btn.addEventListener('click', (e)=>{
        e.preventDefault();
        e.stopPropagation();
        toggleDD();
    });

    document.addEventListener('click', (e)=>{
        if(!dd.contains(e.target)) closeDD();
    });

    document.addEventListener('keydown', (e)=>{
        if(e.key === 'Escape') closeDD();
    });
})();

/* ===== Dropdown "Профиль" ===== */
(function(){
    const dd = document.getElementById('userDD');
    if(!dd) return;

    const btn = dd.querySelector('.user-dd__btn');

    function closeDD(){
        dd.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
    }
    function toggleDD(){
        const isOpen = dd.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(isOpen));
    }

    btn.addEventListener('click', (e)=>{
        e.preventDefault();
        e.stopPropagation();
        toggleDD();
    });

    document.addEventListener('click', (e)=>{
        if(!dd.contains(e.target)) closeDD();
    });

    document.addEventListener('keydown', (e)=>{
        if(e.key === 'Escape') closeDD();
    });
})();

/* ===== Поиск в nav2 (работает на всех страницах) ===== */
(function(){
  const items = [
    { title:'Главная', pill:'Страница', url:'{{ route('home') }}', keywords:['главная','home','старт','начало'] },
    { title:'Тренировка', pill:'Раздел', url:'{{ route('training') }}', keywords:['тренировка','typing','упражнение','wpm','скорость'] },
    { title:'Практика', pill:'Тренировка', url:'{{ route('training.practice') }}', keywords:['практика','текст','тренировка'] },
    { title:'Игры', pill:'Тренировка', url:'{{ route('training.games') }}', keywords:['игры','game'] },
    { title:'Отзывы', pill:'Страница', url:'{{ route('reviews') }}', keywords:['отзывы','reviews','комментарии'] },
    { title:'FAQ', pill:'Страница', url:'{{ route('faq') }}', keywords:['faq','вопросы','помощь'] },
    { title:'Войти', pill:'Аккаунт', url:'{{ route('login') }}', keywords:['войти','вход','login'] },
    { title:'Регистрация', pill:'Аккаунт', url:'{{ route('register') }}', keywords:['регистрация','register'] },
  ];

  const input = document.getElementById('siteSearchInput');
  const btn = document.getElementById('siteSearchBtn');
  const results = document.getElementById('siteSearchResults');
  const form = document.getElementById('siteSearchForm');

  if(!input || !btn || !results || !form) return;

  function scoreItem(item, q){
    const t = item.title.toLowerCase();
    if (t === q) return 100;
    if (t.includes(q)) return 80;

    const kw = (item.keywords || []).map(x => String(x).toLowerCase());
    let best = 0;
    for (const k of kw){
      if (k === q) best = Math.max(best, 70);
      else if (k.includes(q)) best = Math.max(best, 55);
    }
    return best;
  }

  function render(list){
    if(!list.length){
      results.style.display = 'none';
      results.innerHTML = '';
      return;
    }
    results.style.display = 'block';
    results.innerHTML = list.map(x =>
      `<a href="${x.url}"><span class="pill">${x.pill}</span><span>${x.title}</span></a>`
    ).join('');
  }

  function search(){
    const q = (input.value || '').trim().toLowerCase();
    if(!q){ render([]); return; }

    const ranked = items
      .map(item => ({ item, s: scoreItem(item, q) }))
      .filter(x => x.s > 0)
      .sort((a,b) => b.s - a.s)
      .slice(0, 7)
      .map(x => x.item);

    render(ranked);
  }

  input.addEventListener('input', search);
  btn.addEventListener('click', search);

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    search();
    const links = results.querySelectorAll('a');
    if(links.length === 1) links[0].click();
  });

  document.addEventListener('click', (e)=>{
    if(!results.contains(e.target) && e.target !== input && e.target !== btn){
      render([]);
    }
  });

  document.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape') render([]);
  });
})();
</script>

</body>
</html>
