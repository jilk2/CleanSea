<x-layout title="CleanSea">
    <div class="page">
        <div class="mx-auto flex max-w-6xl flex-col gap-6">
            @isset($header)
                <header>
                    {{ $header }}
                </header>
            @endisset

            {{ $slot }}
        </div>
    </div>
</x-layout>
