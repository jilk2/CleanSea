@props(['fish'])

{{-- The given fish swimming back and forth. Place it inside an element with "relative overflow-hidden". --}}
@foreach ($fish as $fishItem)
    <img src="{{ asset('storage/' . $fishItem->image_path) }}"
         alt=""
         class="swimming-fish absolute w-16 md:w-20"
         style="top: {{ rand(10, 65) }}%; animation-duration: {{ rand(14, 28) }}s; animation-delay: -{{ rand(0, 20) }}s;">
@endforeach
