<!-- Profile dropdown -->
<div class="relative flex ms-3">
    @foreach (Config::get('languages.available') as $code => $lang)
    @if($code != Config::get('app.locale'))
    <a href="{{route('set-locale', $code)}}" class="w-7 ms-3">
        <img src="{{ asset('images/locales/'.$code.'.png')}}" title="{{ $lang }}">
    </a>
    @endif
    @endforeach
</div>
