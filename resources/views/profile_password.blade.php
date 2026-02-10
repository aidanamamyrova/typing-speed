@extends('layouts.app')
@section('title','Смена пароля — TypingSpeed')

@section('content')
<div class="profile-wrap">
  <h2>Смена пароля</h2>

  @if(session('ok'))
    <div style="padding:12px;border:1px solid #bbf7d0;background:#ecfdf5;border-radius:12px;margin-bottom:12px;">
      {{ session('ok') }}
    </div>
  @endif

  @if($errors->any())
    <div style="padding:12px;border:1px solid #fecaca;background:#fef2f2;border-radius:12px;margin-bottom:12px;">
      <ul style="margin:0;padding-left:18px;">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('profile.password.update') }}">
    @csrf

    <label>Текущий пароль</label>
    <div class="pw">
      <input id="current_password" type="password" name="current_password" required>
      <button type="button" class="eye" data-toggle="#current_password">👁</button>
    </div>

    <label>Новый пароль</label>
    <div class="pw">
      <input id="password" type="password" name="password" required>
      <button type="button" class="eye" data-toggle="#password">👁</button>
    </div>

    <label>Повтори новый пароль</label>
    <div class="pw">
      <input id="password_confirmation" type="password" name="password_confirmation" required>
      <button type="button" class="eye" data-toggle="#password_confirmation">👁</button>
    </div>

    <button type="submit">Обновить пароль</button>
  </form>
</div>

<style>
  .pw{ display:flex; gap:10px; align-items:center; }
  .eye{ border:1px solid #e5e7eb; background:#fff; border-radius:10px; padding:8px 10px; cursor:pointer; }
</style>

<script>
  document.querySelectorAll('.eye').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      const input = document.querySelector(btn.dataset.toggle);
      if(!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
    });
  });
</script>
@endsection
