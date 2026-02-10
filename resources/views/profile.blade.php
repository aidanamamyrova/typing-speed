@extends('layouts.app')

@section('title', 'Профиль — TypingSpeed')
@section('description', 'Настройки профиля и безопасность аккаунта.')

@push('styles')
<style>
  .wrap{ max-width: 980px; margin: 0 auto; padding: 0 18px; }

  .card{
    background:#fff;
    border:1px solid rgba(0,0,0,.08);
    border-radius: 18px;
    box-shadow: 0 18px 40px rgba(0,0,0,.08);
    overflow:hidden;
  }

  .hero{
    padding: 22px 22px 18px;
    background: linear-gradient(120deg, rgba(43,10,69,.10), rgba(109,40,217,.10));
    border-bottom: 1px solid rgba(0,0,0,.08);
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    flex-wrap:wrap;
  }

  .hero-left{ display:flex; align-items:center; gap:12px; min-width: 0; }
  .badge{
    width: 54px; height: 54px;
    border-radius: 16px;
    display:flex; align-items:center; justify-content:center;
    font-weight: 900;
    background: #caaaff;
    color:#4c1d95;
    border:1px solid rgba(109,40,217,.18);
    flex: 0 0 auto;
  }
  .hero-meta{ min-width:0; }
  .hero-name{ 
    margin:0; 
    font-weight: 900; 
    font-size: 20px; 
    line-height:1.2; 
    color: #111827; }
    
  .hero-email{ margin:4px 0 0; color:#6b7280; font-weight:700; font-size: 13px; overflow-wrap:anywhere; }

  .hero-actions{ display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
  .btn{
    display:inline-flex; align-items:center; justify-content:center; gap:10px;
    padding: 12px 16px;
    border-radius: 999px;
    font-weight: 900;
    border:none;
    cursor:pointer;
    transition:.15s ease;
    white-space:nowrap;
  }
  .btn-primary{
    background: #8559ea;
    color:#fff;
    box-shadow: 0 18px 36px rgba(139,92,246,.28);
  }
  .btn-primary:hover{ background:#7c3aed; transform: translateY(-1px); }

  .btn-soft{
    background:#fff;
    color:#111827;
    border:1px solid rgba(17,24,39,.12);
    box-shadow: 0 12px 26px rgba(0,0,0,.06);
  }
  .btn-soft:hover{ transform: translateY(-1px); }

  .content{ padding: 55px; }

  .grid{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
  }
  @media (max-width: 900px){ .grid{ grid-template-columns: 1fr; } }

  .box{
    border:1px solid rgba(0,0,0,.08);
    border-radius: 16px;
    padding: 16px;
    background:#fff;
  }
  .box h3{ margin:0 0 10px; font-size: 16px; font-weight: 900; }
  .sub{ margin:0; color:#6b7280; font-weight:700; font-size: 13px; line-height:1.55; }

  .form-grid{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 12px;
  }
  .form-grid.full{ grid-template-columns: 1fr; }
  @media (max-width: 900px){ .form-grid{ grid-template-columns: 1fr; } }

  .fg label{
    display:block;
    font-size: 14px;
    font-weight: 900;
    color:#6b7280;
    margin: 0 0 6px;
  }
  .fg input, .fg select, .fg textarea{
    width:100%;
    padding: 11px 12px;
    border-radius: 12px;
    border:1px solid #b4a9f6;
    outline:none;
    font-size: 14px;
    background:#fff;
  }
  .fg input:focus, .fg select:focus, .fg textarea:focus{
    border-color:#7c3aed;
    box-shadow: 0 0 0 3px rgba(124,58,237,.12);
  }
  .fg textarea{ min-height: 110px; resize: vertical; }

  .row-actions{
    display:flex;
    justify-content:flex-end;
    gap: 10px;
    margin-top: 12px;
    flex-wrap:wrap;
  }

  .alert{
    border: 1px solid rgba(34,197,94,.25);
    background: rgba(34,197,94,.10);
    color:#065f46;
    font-weight: 900;
    border-radius: 14px;
    padding: 12px 14px;
    margin-bottom: 14px;
  }

  .danger{
    border: 1px solid rgba(239,68,68,.18);
    background: rgba(239,68,68,.08);
    color:#7f1d1d;
    font-weight: 900;
    border-radius: 14px;
    padding: 12px 14px;
    margin-top: 12px;
  }

  /* Password eye */
  .pw-wrap{ position: relative; }
  .pw-wrap input{ padding-right: 44px; }
  .pw-eye{
    position:absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 34px;
    height: 34px;
    border-radius: 10px;
    border: 1px solid rgba(17,24,39,.12);
    background:#fff;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:.12s ease;
  }
  .pw-eye:hover{ transform: translateY(-50%) scale(1.02); }
  .pw-eye svg{ width:18px; height:18px; }
</style>
@endpush

@section('content')
<div class="wrap">
  <div class="card">

    <div class="hero">
      <div class="hero-left">
        <div class="badge">
          {{ mb_substr($user->name ?? 'U', 0, 1) }}
        </div>
        <div class="hero-meta">
          <p class="hero-name">{{ $user->name }}</p>
          <p class="hero-email">{{ $user->email }}</p>
        </div>
      </div>

      <div class="hero-actions">
        <a class="btn btn-primary" href="{{ route('training.practice') }}">⌨️ В тренировку</a>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn btn-soft" type="submit">↩️ Выйти</button>
        </form>
      </div>
    </div>

    <div class="content">

      @if(session('profile_saved'))
        <div class="alert">Профиль обновлён ✅</div>
      @endif

      @if(session('password_saved'))
        <div class="alert">Пароль обновлён ✅</div>
      @endif

      <div class="grid">

        {{-- Профиль --}}
        <div class="box">
          <h3>Профиль</h3>
         

          <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
              <div class="fg">
                <label>Имя</label>
                <input name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="sub" style="color:#111827;">{{ $message }}</div> @enderror
              </div>

              <div class="fg">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="sub" style="color:#b91c1c;">{{ $message }}</div> @enderror
              </div>

              <div class="fg">
                <label>Пол</label>
                <select name="gender">
                  @php $g = old('gender', $user->gender); @endphp
                  <option value="" {{ $g==='' ? 'selected' : '' }}>—</option>
                  <option value="female" {{ $g==='female' ? 'selected' : '' }}>Женский</option>
                  <option value="male" {{ $g==='male' ? 'selected' : '' }}>Мужской</option>
                  <option value="other" {{ $g==='other' ? 'selected' : '' }}>Другое</option>
                </select>
                @error('gender') <div class="sub" style="color:#b91c1c;">{{ $message }}</div> @enderror
              </div>

              <div class="fg">
                <label>Дата рождения</label>
                <input type="date" name="birth_date" value="{{ old('birth_date', optional($user->birth_date)->format('Y-m-d')) }}">
                @error('birth_date') <div class="sub" style="color:#b91c1c;">{{ $message }}</div> @enderror
              </div>

              <div class="fg">
                <label>Страна</label>
                <input name="country" value="{{ old('country', $user->country) }}" placeholder="Например: Кыргызстан">
                @error('country') <div class="sub" style="color:#b91c1c;">{{ $message }}</div> @enderror
              </div>

              <div class="fg">
                <label>Город</label>
                <input name="city" value="{{ old('city', $user->city) }}" placeholder="Например: Бишкек">
                @error('city') <div class="sub" style="color:#b91c1c;">{{ $message }}</div> @enderror
              </div>
            </div>

          

            <div class="row-actions">
              <button class="btn btn-primary" type="submit">💾 Сохранить</button>
            </div>
          </form>

          <p class="sub" style="margin-top:10px;">

          </p>
        </div>

        {{-- Безопасность --}}
        <div class="box">
          <h3>Безопасность</h3>

          @php
            $loginMethod = $user->provider === 'google' ? 'Google' : 'Пароль';
          @endphp

          <p class="sub">
            Способ входа: <b style="color:#111827;">{{ $loginMethod }}</b>
          </p>

          @if($user->provider === 'google')
            <div class="danger" style="margin-top:12px;">
            </div>
          @else
            <p class="sub" style="margin-top:10px;">
              Здесь можно сменить пароль.
            </p>

            <form method="POST" action="{{ route('profile.password.update') }}" style="margin-top:12px;">
              @csrf
              @method('PUT')

              <div class="form-grid full">
                <div class="fg">
                  <label>Текущий пароль</label>
                  <div class="pw-wrap">
                    <input type="password" name="current_password" data-pw required>
                    <button type="button" class="pw-eye" aria-label="Показать пароль" data-eye>
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
                      </svg>
                    </button>
                  </div>
                  @error('current_password') <div class="sub" style="color:#b91c1c;">{{ $message }}</div> @enderror
                </div>

                <div class="fg">
                  <label>Новый пароль</label>
                  <div class="pw-wrap">
                    <input type="password" name="password" data-pw required>
                    <button type="button" class="pw-eye" aria-label="Показать пароль" data-eye>
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
                      </svg>
                    </button>
                  </div>
                  @error('password') <div class="sub" style="color:#b91c1c;">{{ $message }}</div> @enderror
                </div>

                <div class="fg">
                  <label>Повтори новый пароль</label>
                  <div class="pw-wrap">
                    <input type="password" name="password_confirmation" data-pw required>
                    <button type="button" class="pw-eye" aria-label="Показать пароль" data-eye>
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <div class="row-actions">
                <button class="btn btn-primary" type="submit">🔒 Сменить пароль</button>
              </div>
            </form>
          @endif

         
        </div>

      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  // Eye toggle: работает на любой странице, где есть [data-eye] рядом с input[data-pw]
  document.addEventListener('click', function(e){
    const btn = e.target.closest('[data-eye]');
    if(!btn) return;

    const wrap = btn.closest('.pw-wrap');
    if(!wrap) return;

    const input = wrap.querySelector('input[data-pw]');
    if(!input) return;

    input.type = (input.type === 'password') ? 'text' : 'password';
  });
})();
</script>
@endpush
