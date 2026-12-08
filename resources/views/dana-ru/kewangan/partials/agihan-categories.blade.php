{{-- Agihan Program: category switcher (same URLs as the old select: /dana-ru/kewangan/agihan-program[/{value}], filters reset). --}}
<nav class="dd-tabs" aria-label="Category">
    @foreach ($categories as $option)
        @php($active = (string) $category === (string) $option->value)
        <a href="{{ $option->value ? route('dana-ru.kewangan.agihan-program.index', $option->value) : route('dana-ru.kewangan.agihan-program.index') }}"
            class="dd-tab @if ($active) is-active @endif" @if ($active) aria-current="page" @endif>{{ $option->name }}</a>
    @endforeach
</nav>
