@props(['decorated' => true])

{{-- Shared page shell of the donate flow: the ocean gradient background, optionally with soft light blobs. --}}
<main class="relative isolate min-h-[calc(100vh-4rem)] overflow-hidden bg-gradient-to-br from-[#003b55] via-[#087d98] to-[#8ed3dc] px-4 py-8 sm:px-6 lg:py-12">
    @if ($decorated)
        <div aria-hidden="true" class="pointer-events-none absolute -left-24 top-0 h-80 w-80 rounded-full bg-cyan-100/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -right-12 h-96 w-96 rounded-full bg-blue-950/20 blur-3xl"></div>
    @endif

    {{ $slot }}
</main>
