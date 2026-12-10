@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-stone-300 focus:border-teal-600 focus:ring-teal-500 rounded-md shadow-sm']) }}>
