@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-paippa-azul focus:ring-paippa-azul rounded-md shadow-sm']) }}>
