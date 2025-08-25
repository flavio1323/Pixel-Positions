<button 
    {{ $attributes->merge([
        'type' => 'submit',
        'class' => 'bg-blue-800 text-white rounded py-2 px-6 font-bold hover:bg-blue-700 transition-colors'
    ]) }}
>
    {{ $slot }}
</button>
