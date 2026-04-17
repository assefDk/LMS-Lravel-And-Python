@props(['title'=>'', 'value'=>'', 'color'=>'bg-blue-500'])

<div class="p-4 rounded shadow bg-white">
  <p class="text-gray-500 text-sm">{{ $title }}</p>
  <p class="text-2xl font-bold mt-1">{{ $value }}</p>
  <div class="mt-2 h-1 rounded {{ $color }}"></div>
</div>
