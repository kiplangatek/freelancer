<textarea rows="4"
    {{ $attributes->merge([
        'class' =>
        'w-full border-2 rounded-md px-4 py-2 leading-5 transition duration-150 ease-in-out
         sm:text-sm sm:leading-5 resize-none focus:outline-none focus:ring-gray-400 min-h-20 h-auto'
    ]) }}>
    {{ $slot }}
</textarea>
