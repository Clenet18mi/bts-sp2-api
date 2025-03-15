@props([
    'id' => '',
    'icon' => '',
    'iconColor' => 'bg-gray-700',
    'title' => '',
    'count' => '',
    'countColor' => 'gray',
    'countText' => '',
    'onClick' => '',
])

<div
    id="{{ $id }}"
    class="glow-card bg-gray-800 rounded-xl p-6 flex items-center shadow-lg cursor-pointer hover:bg-gray-700 transition-colors"
    onclick="{{ $onClick }}"
>
    <div class="w-12 h-12 rounded-lg {{ $iconColor }} flex items-center justify-center mr-4">
        <i class="{{ $icon }} text-2xl text-white"></i>
    </div>
    <div>
        <h3 class="text-lg font-semibold text-gray-100">{{ $title }}</h3>
        <p class="text-{{ $countColor }}-400 font-semibold text-xl">{{ $count }} {{ $countText }}</p>
    </div>
</div>
