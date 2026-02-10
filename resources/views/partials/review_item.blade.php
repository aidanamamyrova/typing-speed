<div style="border:1px solid rgba(0,0,0,.08); border-radius:14px; padding:12px; margin-top:10px; background:#fff;">
  <div style="font-weight:900;">
    {{ $review->name ?: 'Аноним' }}
    <span style="color:#6b7280; font-weight:700; font-size:12px; margin-left:8px;">
      {{ $review->created_at->format('d.m.Y H:i') }}
    </span>
  </div>

  <div style="margin-top:8px; line-height:1.6; white-space:pre-wrap;">
    {{ $review->text }}
  </div>

  @auth
    <button type="button"
            class="reply-btn"
            data-id="{{ $review->id }}"
            style="margin-top:10px; padding:6px 10px; border-radius:10px; border:1px solid rgba(0,0,0,.12); background:#fff; cursor:pointer; font-weight:800;">
      Ответить
    </button>

    <div class="reply-form" id="reply-form-{{ $review->id }}" style="display:none; margin-top:10px;">
      <form method="POST" action="{{ route('reviews.store') }}">
        @csrf
        <input type="hidden" name="parent_id" value="{{ $review->id }}">

        <input name="name" placeholder="Имя (необязательно)" value="{{ auth()->user()->name ?? '' }}"
               style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid #d1d5db;">

        <textarea name="text" placeholder="Твой ответ..."
                  style="width:100%; margin-top:8px; min-height:90px; padding:10px 12px; border-radius:12px; border:1px solid #d1d5db;"></textarea>

        <div style="margin-top:8px; display:flex; gap:10px;">
          <button type="submit"
                  style="padding:10px 14px; border-radius:999px; border:0; background:#7c3aed; color:#fff; font-weight:900; cursor:pointer;">
            Отправить
          </button>

          <button type="button" class="cancel-reply" data-id="{{ $review->id }}"
                  style="padding:10px 14px; border-radius:999px; border:1px solid rgba(0,0,0,.12); background:#fff; font-weight:900; cursor:pointer;">
            Отмена
          </button>
        </div>
      </form>
    </div>
  @else
    <div style="margin-top:10px;">
      <a href="{{ route('login') }}" style="font-weight:900; color:#7c3aed; text-decoration:none;">
        Войти, чтобы ответить
      </a>
    </div>
  @endauth

  @if($review->replies && $review->replies->count())
    <div style="margin-left:18px; margin-top:8px;">
      @foreach($review->replies as $child)
        @include('partials.review_item', ['review' => $child])
      @endforeach
    </div>
  @endif
</div>
