@extends('layouts.app')

@section('title','Admin — Feedbacks')

@section('content')
<div class="wrap" style="max-width:980px; margin:0 auto; padding:0 18px;">

  <h1>Сообщения пользователей</h1>

  @if(session('reply_saved'))
    <div style="margin:12px 0; padding:12px 14px; border-radius:14px; background:rgba(34,197,94,.10); border:1px solid rgba(34,197,94,.25); color:#065f46; font-weight:900;">
      Ответ сохранён ✅
    </div>
  @endif

  @foreach($items as $it)
    <div style="background:#fff; border:1px solid rgba(0,0,0,.08); border-radius:16px; padding:14px; margin:12px 0;">
      <div style="font-weight:900;">
        #{{ $it->id }} • {{ $it->name }} • {{ $it->email ?? '—' }}
        <span style="color:#6b7280; font-weight:700; margin-left:8px; font-size:13px;">
          {{ $it->created_at->format('d.m.Y H:i') }}
        </span>
      </div>

      <div style="margin-top:8px; line-height:1.6;">{{ $it->message }}</div>

      <div style="margin-top:12px;">
        <form method="POST" action="{{ route('admin.feedbacks.reply', $it) }}">
          @csrf
          @method('PUT')

          <textarea name="admin_reply" style="width:100%; min-height:90px; padding:12px 14px; border-radius:14px; border:1px solid #e5e7eb;">{{ old('admin_reply', $it->admin_reply) }}</textarea>

          <div style="margin-top:10px;">
            <button type="submit" class="btn btn-primary">Ответить</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

  <div style="margin-top:14px;">
    {{ $items->links() }}
  </div>

</div>
@endsection
