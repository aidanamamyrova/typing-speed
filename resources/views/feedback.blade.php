@extends('layouts.app')

@section('title', 'Обратная связь')

@section('content')
<div class="wrap">

  <h1>Обратная связь</h1>
  <p style="color:#6b7280;">Если есть вопрос или предложение — напиши нам.</p>

  @if(session('feedback_sent'))
    <div style="margin:12px 0; padding:12px 14px; border-radius:14px; background:rgba(34,197,94,.10); border:1px solid rgba(34,197,94,.25); color:#065f46; font-weight:900;">
      Сообщение отправлено ✅
    </div>
  @endif

  <div class="card" style="padding:18px; border-radius:18px; background:#fff;">
    <form method="POST" action="{{ route('feedback.store') }}">
      @csrf

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
        <div>
          <label style="font-weight:900;">Имя</label>
          <input name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                 style="width:100%; padding:12px 14px; border-radius:14px; border:1px solid #e5e7eb;">
          @error('name') <div style="color:#b91c1c;">{{ $message }}</div> @enderror
        </div>

        <div>
          <label style="font-weight:900;">Email</label>
          <input name="email" type="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                 style="width:100%; padding:12px 14px; border-radius:14px; border:1px solid #e5e7eb;">
          @error('email') <div style="color:#b91c1c;">{{ $message }}</div> @enderror
        </div>
      </div>

      <div style="margin-top:12px;">
        <label style="font-weight:900;">Сообщение</label>
        <textarea name="message" required
                  style="width:100%; min-height:140px; padding:12px 14px; border-radius:14px; border:1px solid #e5e7eb;">{{ old('message') }}</textarea>
        @error('message') <div style="color:#b91c1c;">{{ $message }}</div> @enderror
      </div>

      <div style="margin-top:12px;">
        <button type="submit" class="btn btn-primary">Отправить</button>
      </div>
    </form>
  </div>

  {{-- список отзывов ниже --}}
  <div style="margin-top:22px;">
    <h2 style="margin:0 0 10px;">Сообщения</h2>

    @forelse($items as $it)
      <div style="background:#fff; border:1px solid rgba(0,0,0,.08); border-radius:16px; padding:14px; margin-bottom:10px;">
        <div style="font-weight:900;">{{ $it->name }}
          <span style="color:#6b7280; font-weight:700; margin-left:8px; font-size:13px;">
            {{ $it->created_at->format('d.m.Y H:i') }}
          </span>
        </div>

        <div style="margin-top:8px; color:#111827; line-height:1.6;">
          {{ $it->message }}
        </div>

        @if($it->admin_reply)
          <div style="margin-top:10px; padding:12px; border-radius:14px; background:rgba(139,92,246,.08); border:1px solid rgba(139,92,246,.22);">
            <div style="font-weight:900; color:#4c1d95;">Ответ администратора</div>
            <div style="margin-top:6px; color:#111827; line-height:1.6;">{{ $it->admin_reply }}</div>
          </div>
        @endif
      </div>
    @empty
      <div style="color:#6b7280;">Пока нет сообщений.</div>
    @endforelse
  </div>

</div>
@endsection
