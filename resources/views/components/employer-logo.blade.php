@props(['employer','width' => 90])
<img src="{{ Storage::url($employer->logo) }}" alt="" width="{{ $width }}" class="rounded-xl">
