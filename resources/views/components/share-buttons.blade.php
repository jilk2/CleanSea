@props(['url' => null, 'title' => null])

@php
    $url = $url ?? url()->current();
    $title = $title ?? config('app.name');

    $u = rawurlencode($url);
    $t = rawurlencode($title);

    $links = [
        'Facebook' => ['fa-facebook-f', "https://www.facebook.com/sharer/sharer.php?u={$u}"],
        'X'        => ['fa-x-twitter', "https://twitter.com/intent/tweet?url={$u}&text={$t}"],
        'LinkedIn' => ['fa-linkedin-in', "https://www.linkedin.com/sharing/share-offsite/?url={$u}"],
        'WhatsApp' => ['fa-whatsapp', "https://wa.me/?text={$t}%20{$u}"],
    ];
    $button = 'flex size-10 cursor-pointer items-center justify-center rounded-full border border-gray-300 bg-white text-[#003755] hover:bg-[#00cbe1]';
@endphp

<div class="flex flex-wrap items-center gap-2">
    @foreach ($links as $name => [$icon, $href])
        <a href="{{ $href }}" target="_blank" rel="noopener" class="{{ $button }}"
           aria-label="Share {{ $title }} on {{ $name }}">
            <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
        </a>
    @endforeach

    <button type="button" class="{{ $button }}" data-copy="{{ $url }}" aria-label="Copy link to {{ $title }}">
        <i class="fa-solid fa-link" aria-hidden="true"></i>
    </button>
    <span class="text-sm" role="status"></span>
</div>

@once
    <script>
        document.addEventListener('click', async (e) => {
            const button = e.target.closest('[data-copy]');
            if (!button) return;

            const status = button.nextElementSibling;
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
                status.textContent = 'Link copied!';
            } catch {
                window.prompt('Copy this link:', button.dataset.copy);
            }
            setTimeout(() => status.textContent = '', 2000);
        });
    </script>
@endonce
