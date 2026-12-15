<footer class="on-dark bg-[#003755] font-['Fira_Sans',sans-serif] leading-relaxed text-white">
    <div class="mx-auto grid max-w-[1440px] gap-9 px-6 py-10 lg:grid-cols-[auto_auto_minmax(0,560px)] lg:justify-between">
        <div class="flex items-center gap-10">
            <img src="{{ asset('images/logo-without-name.png') }}" alt="CleanSea" class="h-10 w-auto sm:h-32">
            <nav aria-label="Footer">
                <ul class="space-y-3 text-lg">
                    <li><a href="{{ url('/') }}" class="underline underline-offset-4 hover:text-[#00cbe1]">About us</a></li>
                    <li><a href="{{ url('/updates') }}" class="underline underline-offset-4 hover:text-[#00cbe1]">Updates</a></li>
                    <li><a href="{{ url('/faq') }}" class="underline underline-offset-4 hover:text-[#00cbe1]">Support</a></li>
                </ul>
            </nav>
        </div>

        <div>
            <h2 class="mb-4 border-b-2 border-white/35 pb-3 font-['Fira_Code',monospace] text-xl font-bold" >Follow us</h2>
            <ul class="flex flex-wrap gap-2">
                @foreach ([
                    'Instagram' => ['fa-instagram', '#'],
                    'Facebook'  => ['fa-facebook-f', '#'],
                    'X'         => ['fa-x-twitter', '#'],
                    'YouTube'   => ['fa-youtube', '#'],
                    'LinkedIn'  => ['fa-linkedin-in', '#'],
                    'TikTok'    => ['fa-tiktok', '#'],
                ] as $name => [$icon, $url])
                    <li>
                        <a href="{{ $url }}" aria-label="{{ $name }} (opens in a new tab)" target="_blank" rel="noopener"
                           class="flex size-12 items-center justify-center rounded-full bg-white text-2xl text-ink transition-colors hover:bg-ink hover:text-mist">
                            <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <section>
            <h2 class="mb-4 border-b-2 border-white/35 pb-3 font-['Fira_Code',monospace] text-xl font-bold">Newsletter</h2>
            <p>Sign up now and get a free fish for your FishDex.</p>
            <form class="mt-4 flex flex-wrap gap-3" method="POST" action="{{ url('/newsletter') }}">
                @csrf
                <label class="sr-only" for="newsletter-email">Email address</label>
                <input id="newsletter-email" type="email" name="email" value="{{ old('email') }}" placeholder="Your email address..." required
                       class="min-w-0 flex-[1_1_200px] rounded-md border border-gray-400 bg-white px-4 py-3.5 text-[#1a0610] focus-visible:outline-2 focus-visible:outline-[#00cbe1]">
                <button type="submit"
                        class="cursor-pointer rounded-md bg-[#f4f4f4] px-6 py-3.5 font-bold text-[#04223f] hover:brightness-110 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white inline-flex items-center justify-center gap-3 whitespace-nowrap shrink-0">
                    Subscribe
                    <img src="{{ asset('images/icons/arrow-dark.svg') }}" alt="" aria-hidden="true">
                </button>
            </form>
            @error('email')
            <p class="mt-3" role="alert">{{ $message }}</p>
            @enderror
            @if (session('newsletter'))
                <p class="mt-3" role="status">{{ session('newsletter') }}</p>
            @endif
        </section>
    </div>
    <div class="bg-[#04223f] px-6 py-4 text-center text-sm">© {{ date('Y') }} CleanSea. All rights reserved.</div>
</footer>
