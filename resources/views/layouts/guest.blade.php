{{-- Account pages outside the login modal: password reset, email verification and password confirmation. --}}
<x-layout :title="$title">
    <div class="page flex justify-center">
        <div class="card w-full max-w-md self-start">
            {{ $slot }}
        </div>
    </div>
</x-layout>
