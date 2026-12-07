<x-layout lang="en">

<div class="flex flex-col items-center bg-[#F4F4F6] min-h-[calc(100vh-4rem)] pt-12">
    <header class="lg:mb-20">
        <section class="bg-[#003755] px-10 py-2 lg:rounded-[10px]">
            <p class="text-white">You have donated X times, thank you for your help</p>
        </section>
    </header>
    <div class="flex">
        <table class="border-2 border-solid justify-center lg:w-[76vw]">
            <thead>
                <tr class="border-2 border-solid">
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Project</th>
                    <th>Country</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td class="bg-[#003755]">03/12/2026</td>
                    <td class="bg-[#003755]/70">€5</td>
                    <td class="bg-[#003755]/70">Montego Bay</td>
                    <td class="bg-[#003755]/70">Jamaica </td>
                    <td class="bg-[#003755]/70"><a href="{{ route('account.donations.pdf') }}"><img class="h-10 mx-auto" src="{{ asset('images/download.png') }}" alt="download button"></a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</x-layout>
