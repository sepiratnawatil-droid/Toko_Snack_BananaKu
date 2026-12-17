@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#DECBB0] focus:border-[#C48200] focus:ring-[#F5B700] rounded-lg shadow-sm']) }}>
