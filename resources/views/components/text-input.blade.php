@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-[#161615] text-[#EDEDEC] border-[#3E3E3A] focus:border-[#EDEDEC] focus:ring-[#EDEDEC] shadow-sm']) }}>
