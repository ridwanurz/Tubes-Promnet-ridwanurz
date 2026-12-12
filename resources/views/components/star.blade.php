@props(['color' => 'lime', 'class' => 'w-12 h-12'])

@php
    $fill = $color === 'violet' ? '#7C3AED' : '#A3E635';
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 721 721" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M456.002 128.962L547.107 37.8564L682.573 173.323L590.898 264.998H721V456.576H591.469L682.573 547.681L547.107 683.147L456.002 592.042V721H264.424V591.473L172.75 683.147L37.2832 547.681L128.388 456.576H0V264.998H128.958L37.2832 173.323L172.75 37.8564L264.424 129.53V0H456.002V128.962Z"
          fill="{{ $fill }}"
          stroke="#000000"
          stroke-width="24"
          stroke-linejoin="miter"/>
</svg>