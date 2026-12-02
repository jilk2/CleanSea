<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dontations history</title>
    @vite(["resources/css/app.css", "resources/js/app.js"])
</head>

<body class="flex flex-col items-center bg-[#F4F4F6] ">
    <nav class="lg:border-b-[#003755] lg:border-solid lg:border-2 lg:py-8 lg:mb-20 lg:w-full"></nav>
    <header class="lg:mb-20">
        <section class="bg-[#003755] px-10 py-2 lg:rounded-[10px]">
            <p class="text-white">You have donated X times, thank you for your help</p>
        </section>
    </header>
    <main class="flex">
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
                    <td class="bg-[#003755]/70">€20</td>
                    <td class="bg-[#003755]/70">Montego Bay</td>
                    <td class="bg-[#003755]/70">Jamaica </td>
                    <td class="bg-[#003755]/70"><a href="{{ route('profile.donations.pdf') }}"><img class="h-10 mx-auto" src="{{ asset('images/download.png') }}" alt="download button"></a>
                    </td>
                </tr>
            </tbody>
        </table>
    </main>
</body>

</html>