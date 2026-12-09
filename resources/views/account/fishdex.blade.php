<x-dlayout>
    <div class="min-h-screen bg-[#f4f4f6] pt-16">
        <div class="mx-auto flex max-w-4xl gap-24">

            {{--left--}}
            <div class="flex flex-col items-center">
                <div class="mb-3 flex items-center gap-4">
                    <span>{{ $user->name }}</span>
                    <span class="bg-[#0026FF] px-5 py-1 text-black">Tag</span>
                </div>

                <div class="flex h-44 w-44 items-center justify-center rounded-full border border-[#170812]">
                    <img src="{{asset('storage/images/profile-placeholder.png')}}"
                         alt="Profile picture"
                         class="h-full w-full rounded-full object-cover">
                </div>

                {{--circles for badges later--}}
                <div class="mt-3 flex gap-3">
                    <div class="h-10 w-10 rounded-full bg-gray-400"></div>
                    <div class="h-10 w-10 rounded-full bg-gray-400"></div>
                    <div class="h-10 w-10 rounded-full bg-gray-400"></div>
                </div>

                <p class="mt-8">Member since {{ $user->created_at->format('d-m-Y') }}</p>

                <button class="rounded bg-[#003755] px-3 py-1 text-[#f4f4f6]">
                    Edit profile
                </button>

            </div>


            {{--tabs--}}
            <div class="flex-1">
                <div class="relative z-10 -mb-0.5 flex gap-1">
                    <a href="{{ route('account') }}"
                       class="rounded-t-xl border-2 border-[#170812] bg-[#002D46] px-10 py-2 text-[#f4f4f6]">
                        Info
                    </a>

                    <a href="{{ route('account.fishdex') }}"
                       class="relative z-20 rounded-t-xl border-2 border-b-0 border-[#170812] bg-[#003755] px-8 py-2 text-[#f4f4f6]">
                        Fishdex
                    </a>
                </div>

                {{--fishdex container--}}
                <div class="rounded-b-xl rounded-tr-xl rounded-tl-none border-2 border-[#170812] bg-[#003755] p-6 text-[#f4f4f6]">
                    <p>Find all the fish you've collected here!</p>
                    <p>Hover over a fish for more info.</p>

                    <div class="mt-6 grid grid-cols-6 gap-3">
                        @foreach ($fish as $fishItem)
                            <div class="aspect-square overflow-hidden rounded-xl bg-[#01CBE1]">
                                @if ($fishItem->collected)
                                    <img src="{{ asset('storage/' . $fishItem->image_path) }}"
                                         alt="{{ $fishItem->name }}"
                                         class="h-full w-full object-cover">
                                @else
                                    <img src="{{ asset('storage/images/fish-question.png') }}"
                                         alt="Undiscovered fish"
                                         class="h-full w-full object-cover">
                                @endif
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-dlayout>
