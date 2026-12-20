<form class="stack" method="post" action="{{ $review ? url('reviews/'.$review->id) : url('movies/'.$movie->slug.'/reviews') }}">@csrf
@if($review) @method('PUT') @endif
<label>Заголовок<input required name="title" maxlength="120" value="{{ old('title',$review?->title) }}"></label>
<label>Отзыв, от 20 до 5000 символов<textarea required name="body" minlength="20" maxlength="5000">{{ old('body',$review?->body) }}</textarea></label>
<button>Отправить на модерацию</button></form>
@if($review)
<form method="post" action="{{ url('reviews/'.$review->id) }}">@csrf @method('DELETE')<button class="pill">Удалить отзыв</button></form>
@endif
