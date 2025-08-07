
<button {{ $attributes->merge(['class' => 'px-5 py-2 rounded-lg bg-gray-200 text-gray-800 font-semibold hover:bg-gray-300 transition']) }}>
    {{ $slot }}
</button>