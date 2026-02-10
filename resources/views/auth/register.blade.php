@extends('layouts.app')

@section('title', 'Регистрация Iceland')
@section('description', 'Создай аккаунт TypingSpeed: через Google или по email.')

@push('styles')
<style>
    .auth-wrap{ max-width: 520px; margin: 0 auto; padding: 0 18px; }
    .auth-card{
        background:#fff;
        border:1px solid #e5e7eb;
        border-radius: 18px;
        box-shadow: 0 18px 40px rgba(0,0,0,.08);
        padding: 22px;
    }
    .auth-title{ margin:0; font-size:28px; font-weight:900; letter-spacing:-.3px; }
    .auth-sub{ margin:8px 0 0; color:#6b7280; line-height:1.5; font-weight:700; }

    .auth-sep{
        display:flex; align-items:center; gap:10px;
        color:#6b7280; font-weight:900; font-size:12px;
        margin: 18px 0;
    }
    .auth-sep:before, .auth-sep:after{ content:""; flex:1; height:1px; background:#e5e7eb; }

    .btn-wide{
        width:100%;
        display:flex;
        align-items:center;
        justify-content:center;
        gap:10px;
        padding: 12px 14px;
        border-radius: 999px;
        font-weight:900;
        border:1px solid #e5e7eb;
        background:#fff;
        cursor:pointer;
        transition:.15s ease;
        text-decoration:none;
        color:#111827;
    }
    .btn-wide:hover{ transform: translateY(-1px); border-color:#c4b5fd; }

    .g-icon{ width:18px; height:18px; display:inline-block; }

    .field{ margin-top: 12px; }
    .label{ font-weight:900; font-size:13px; display:block; margin-bottom:6px; color:#111827; }
    .input{
        width:100%;
        padding: 12px 14px;
        border-radius: 14px;
        border:1px solid #e5e7eb;
        outline:none;
        font-weight:700;
        background:#fff;
    }
    .input:focus{ border-color:#8b5cf6; box-shadow: 0 0 0 3px rgba(139,92,246,.15); }

    .actions{ display:flex; gap:12px; flex-wrap:wrap; margin-top: 16px; }
    .btn-main{
        width:100%;
        padding: 12px 14px;
        border-radius: 999px;
        border:none;
        background: #8b5cf6;
        color:#fff;
        font-weight:900;
        cursor:pointer;
        box-shadow: 0 18px 36px rgba(139,92,246,0.25);
        transition:.15s ease;
    }
    .btn-main:hover{ background:#7c3aed; transform: translateY(-1px); }

    .errors{
        margin-top: 12px;
        padding: 12px;
        border-radius: 14px;
        background: #fff5f5;
        border: 1px solid #fee2e2;
        color:#991b1b;
        font-weight:700;
        font-size:13px;
    }

    .hint{
        margin-top: 14px;
        color:#6b7280;
        font-size:13px;
        line-height:1.5;
        text-align:center;
        font-weight:700;
    }
    .hint a{ color:#6d28d9; font-weight:900; text-decoration:none; }
    .hint a:hover{ text-decoration:underline; }

    /* password eye */
    .pw-wrap{ position: relative; }
    .pw-wrap .input{ padding-right: 48px; }
    .pw-eye{
        position:absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border-radius: 12px;
        border:1px solid rgba(17,24,39,.10);
        background:#fff;
        cursor:pointer;
        display:flex;
        align-items:center;
        justify-content:center;
        box-shadow: 0 10px 22px rgba(0,0,0,0.06);
        transition: .12s ease;
    }
    .pw-eye:hover{ transform: translateY(-50%) translateY(-1px); border-color:#c4b5fd; }
    .pw-eye svg{ width:18px; height:18px; }
</style>
@endpush

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Регистрация</h1>
        

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Google --}}
        <a class="btn-wide" href="{{ route('google.redirect') }}">
            <svg class="g-icon" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335" d="M24 9.5c3.2 0 6 .1 8.2 2.6l5.6-5.6C34.4 3.2 29.8 1 24 1 14.6 1 6.6 6.4 2.8 14.3l6.9 5.4C11.4 13.7 17.2 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.1 24.5c0-1.6-.1-2.7-.4-3.9H24v7.4h12.7c-.3 1.9-1.8 4.7-5.1 6.6l6.2 4.8c3.6-3.3 8.3-8.1 8.3-14.9z"/>
                <path fill="#FBBC05" d="M9.7 28.3c-.5-1.4-.8-2.8-.8-4.3s.3-2.9.8-4.3l-6.9-5.4C1 18 0 21 0 24c0 3 1 6 2.8 9.7l6.9-5.4z"/>
                <path fill="#34A853" d="M24 47c6.5 0 11.9-2.1 15.9-5.7l-6.2-4.8c-1.7 1.2-4.1 2.1-9.7 2.1-6.8 0-12.6-4.2-14.7-10.2l-6.9 5.4C6.6 41.6 14.6 47 24 47z"/>
            </svg>
            Регистрация с помощью Google
        </a>

        <div class="auth-sep">ИЛИ</div>

        {{-- Email --}}
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="field">
                <label class="label" for="name">Имя</label>
                <input class="input" id="name" name="name" type="text" value="{{ old('name') }}" required>
            </div>

            <div class="field">
                <label class="label" for="email">Email</label>
                <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required>
            </div>

            <div class="field">
                <label class="label" for="reg_password">Пароль</label>
                <div class="pw-wrap">
                    <input class="input" id="reg_password" name="password" type="password" required autocomplete="new-password" data-pw>
                    <button type="button" class="pw-eye" data-eye aria-label="Показать пароль">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                            <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="field">
                <label class="label" for="reg_password_confirmation">Повтори пароль</label>
                <div class="pw-wrap">
                    <input class="input" id="reg_password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" data-pw>
                    <button type="button" class="pw-eye" data-eye aria-label="Показать пароль">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                            <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="actions">
                <button class="btn-main" type="submit">Зарегистрироваться</button>
            </div>
        </form>

        <div class="hint">
            Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('click', function(e){
  const btn = e.target.closest('[data-eye]');
  if(!btn) return;
  const wrap = btn.closest('.pw-wrap');
  const input = wrap ? wrap.querySelector('input[data-pw]') : null;
  if(!input) return;
  input.type = (input.type === 'password') ? 'text' : 'password';
});
</script>
@endpush
