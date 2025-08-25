@props(['employer', 'width' => 90])

<img src="{{ asset($employer->logo) }}" alt="Laracasts Logo" class="rounded-xl" width="{{ $width }}">