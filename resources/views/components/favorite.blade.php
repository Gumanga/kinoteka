@auth
<form method="post" action="{{ url('movies/'.$movie->slug.'/favorite') }}">@csrf
@if(auth()->user()->favorites->contains($movie->id))
@method('DELETE')<button class="pill">✓ Убрать из избранного</button>
@else
<button class="pill">＋ В избранное</button>
@endif
</form>
@else
<a class="pill" href="{{ url('join/'.$movie->slug) }}">＋ В избранное</a>
@endauth
