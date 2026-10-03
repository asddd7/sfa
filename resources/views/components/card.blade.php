<section {{ $attributes->merge(['class' => 'overflow-hidden bg-white shadow-sm sm:rounded-lg']) }}>
    @isset($header)
        <header class="border-b border-gray-200 px-6 py-4">
            {{ $header }}
        </header>
    @endisset

    <div class="px-6 py-4">
        {{ $slot }}
    </div>

    @isset($footer)
        <footer class="border-t border-gray-200 px-6 py-4">
            {{ $footer }}
        </footer>
    @endisset
</section>
