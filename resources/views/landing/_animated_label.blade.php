@php
    $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
    $startOffset = $offset ?? 0;
@endphp
@foreach ($chars as $index => $letter)<span class="button-char" data-char="{{ $letter }}" style="--letter: {{ $startOffset + $index }}"><span>{{ $letter }}</span></span>@endforeach
