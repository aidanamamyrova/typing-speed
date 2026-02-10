{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('title', 'Войти')

@push('styles')
<style>
    .login-wrap{
        max-width: 420px;
        margin: 0 auto;
        padding: 0 18px;
    }

    .login-panel{
        background:#fff;
        border-radius: 18px;
        border:1px solid rgba(0,0,0,0.06);
        box-shadow: 0 18px 40px rgba(0,0,0,0.08);
        padding: 22px;
    }

    .login-title{
        margin:0 0 6px;
        font-size:32px;
        font-weight:900;
        text-align:center;
        letter-spacing:-.3px;
    }
    .login-sub{
        margin:0 0 18px;
        color:#6b7280;
        text-align:center;
        line-height:1.5;
        font-weight:700;
    }

    .field{ margin-bottom:14px; }
    .field label{
        display:block;
        font-weight:900;
        margin-bottom:6px;
        font-size:13px;
        color:#111827;
    }

    .field input{
        width:100%;
        padding: 12px 14px;
        border-radius: 14px;
        border:1px solid #e5e7eb;
        outline:none;
        font-weight:700;
        background:#fff;
    }
    .field input:focus{
        border-color:#8b5cf6;
        box-shadow: 0 0 0 4px rgba(139,92,246,.12);
    }

    /* password eye */
    .pw-wrap{ position: relative; }
    .pw-wrap input{ padding-right: 48px; }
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

    .pw-eye svg, .pw-eye path { pointer-events: none; }
    .pw-eye:hover{ transform: translateY(-50%) translateY(-1px); border-color:#c4b5fd; }
    .pw-eye svg{ width:18px; height:18px; }


    .row{
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:10px;
        margin: 10px 0 16px;
        font-weight:700;
        color:#111827;
        flex-wrap:wrap;
    }

    .btn{
        width:100%;
        padding: 14px;
        border-radius: 999px;
        border:none;
        background:#8b5cf6;
        color:#fff;
        font-weight:900;
        cursor:pointer;
        box-shadow: 0 18px 36px rgba(139,92,246,.35);
        transition:.15s ease;
    }
    .btn:hover{ background:#7c3aed; transform: translateY(-1px); }

    .link{
        color:#6d28d9;
        font-weight:900;
        text-decoration:none;
    }
    .link:hover{ text-decoration:underline; }

    .alert{
        margin-bottom:14px;
        padding: 12px 14px;
        border-radius: 14px;
        background:#fff5f5;
        border:1px solid #fee2e2;
        color:#991b1b;
        font-weight:800;
    }
</style>
@endpush

@section('content')
<div class="login-wrap">
    <div class="login-panel">
        <h1 class="login-title">Войти</h1>
        <p class="login-sub">Вход в аккаунт</p>

        @if ($errors->any())
            <div class="alert">Неверный email или пароль</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="field">
                <label for="login_password">Пароль</label>
                <div class="pw-wrap">
                    <input id="login_password" type="password" name="password" required autocomplete="current-password" data-pw>
                    <button type="button" class="pw-eye" data-eye aria-label="Показать пароль">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                            <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="row">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="remember">
                    Запомнить
                </label>

                @if (Route::has('password.request'))
                    <a class="link" href="{{ route('password.request') }}">Забыли пароль?</a>
                @endif
            </div>

            <button class="btn" type="submit">Войти</button>

            @if (Route::has('register'))
                <p style="text-align:center; margin-top:14px; color:#6b7280; font-weight:700;">
                    Нет аккаунта? <a class="link" href="{{ route('register') }}">Регистрация</a>
                </p>
            @endif
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.pw-eye').forEach((btn) => {
    btn.addEventListener('click', () => {
      const wrap = btn.closest('.pw-wrap');
      const input = wrap ? wrap.querySelector('input') : null;
      if (!input) return;
      input.type = (input.type === 'password') ? 'text' : 'password';
    });
  });
});
</script>
@endpush
