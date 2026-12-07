@extends('layouts.publik')
@section('title', 'home')

@section('content')
    {{-- start section1 --}}


    {{-- end section1 --}}

    {{-- strat section2 --}}

    {{-- end section2 --}}

    {{-- start section3 --}}

    {{-- end section3 --}}

    {{-- start section - products --}}
    <section
        class="w-full border border-blue-500 container shadow-lg mx-auto rounded-2xl mt-12 py-12 px-12 bg-gradient-to-r from-slate-200 to-blue-200">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-10">
                <h2 class="text-4xl font-bold text-gray-800 mb-2">
                    Produk Unggulan <span class="text-red-600">Juarana</span> <span class="text-blue-600">Mandiri</span>
                </h2>
                <p class="text-gray-600 text-lg">Lihat koleksi lengkap produk berkualitas kami yang siap memenuhi kebutuhan
                    Anda</p>
            </div>

            <div class="flex justify-center">
                <a href="{{ route('product') }}"
                    class="inline-block bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-bold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transition ease-in-out duration-300 transform hover:-translate-y-1">
                    <span class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                        Lihat Semua Produk
                    </span>
                </a>
            </div>
        </div>
        <hr class="border border-gray-600 mt-12 mb-12 w-full">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-10">
                <h2 class="text-4xl font-bold text-gray-800 mb-2">
                    Ayo liat semua project kami <span class="text-red-600">Juarana</span> <span
                        class="text-blue-600">Mandiri</span>
                </h2>
                <p class="text-gray-600 text-lg">Lihat koleksi lengkap project yang sudah kami selesaikan
                </p>
            </div>

            <div class="flex justify-center">
                <a href="{{ route('project') }}"
                    class="inline-block bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-bold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                    <span class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                        Lihat Semua Project
                    </span>
                </a>
            </div>
        </div>
    </section>
    {{-- end section - products --}}

    <section class="w-full bg-gradient-to-t from-sky-900  to-white mt-12  lg:px-12 py-10">
        <div class="w-full  flex justify-center items-center gap-2  ">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="lg:w-28 lg:h-28 w-16 text-sky-700">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.456-2.456L14.25 6l1.035-.259a3.375 3.375 0 0 0 2.456-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />
            </svg>
            <div class="rounded-tr-3xl rounded-tl-lg rounded-bl-3xl rounded-br-lg bg-blue-400 px-1 py-2">
                <h1
                    class="lg:text-5xl text-2xl px-3 py-3 bg-blue-200 rounded-tr-3xl rounded-tl-lg rounded-bl-3xl rounded-br-lg text-blue-900 font-semibold italic">
                    Location & Message</h1>
            </div>
        </div>
        <h1 class="text-center mt-3 text-blue-600 lg:text-2xl text-xl font-semibold">Kami Siap Melayani Anda Dengan Sepenuh
            Hati</h1>
        <div class=" w-1/2 mx-auto mt-3">
            <hr class="text-center  border border-blue-500 w-full">
            <div class="px-5 mt-2">
                <hr class="text-center  border border-blue-500 w-full  ">
            </div>

        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 lg:mt-12 mt-8 ">
            {{-- Location from Juarana Mandiri --}}
            <div class="w-full  px-5 py-5">
                <div class="container mx-auto py-3   hover:-translate-y-2 transition duration-200 ease-in-out  ">
                    <div
                        class="bg-slate-100 scroll-animated shadow-lg  transition duration-300 ease-in-out hover:shadow-lg hover:shadow-indigo-400 rounded-xl w-full px-3  py-5 relative  border-2 border-indigo-300">

                        <div
                            class="absolute -z-10 top-0 left-0 w-36 h-32 rounded-br-full    bg-gradient-to-br from-sky-500 via-indigo-500 to-sky-800 blur-1xl bg-opacity-30 translate-x-2/2 translate-y-2/2">
                        </div>
                        <div
                            class="absolute bottom-6 right-0 w-24 h-24 rounded-l-full bg-gradient-to-br from-sky-500 via-indigo-500 to-sky-800 blur-3xl bg-opacity-70">
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor"
                                class="lg:w-14 lg:h-14 w-14 h-14  px-2 py-1 text-center  bg-blue-400 rounded-lg text-white">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 6.75V15m6-9v8.25m-12 3.755 6.145-3.067a1.5 1.5 0 0 1 1.342 0l6.026 3.013A1.5 1.5 0 0 0 18.75 16.9V5.1a1.5 1.5 0 0 0-2.25-1.299l-4.145 2.067a1.5 1.5 0 0 1-1.342 0L5.1 2.855A1.5 1.5 0 0 0 2.25 4.15v11.7c0 .568.321 1.087.832 1.342Z" />
                            </svg>
                        </div>
                        <h1 class="lg:text-3xl text-3xl mt-3 text-center text-gray-800 font-bold">Location from <span
                                class="text-red-500 font-bold">Juarana</span> <span
                                class="text-blue-500 font-bold">Mandiri</span>
                        </h1>
                        <p class="w-90 text-center text-gray-600 text-lg lg:text-lg font-bold">Lihat lokasi kami, rute
                            perjalan, dan
                            layanan terbaik yang kami sediakan untuk anda.</p>
                        <hr class="w-full px-2 border border-gray-400 mt-2">
                        <div class=" w-full lg:justify-center   px-2  py-5 flex justify-start  rounded-lg mt-3">
                            <a href="#"
                                class="text-gray-100 lg:w-1/2 lg:text-center bg-blue-500 button-location lg:py-3 lg:px-3 px-2 py-1 text-lg lg:text-2xl font-light rounded-lg hover:bg-blue-700 hover:text-gray-100 hover:shadow-lg hover:shadow-blue-500 tarnsition ease-in-out duration-300 shadow-lg ">View
                                To Locations</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Message For Juarana Mandiri --}}
            <div class="w-full  px-5 py-5 mx-auto">
                <div class="container mx-auto py-3  hover:-translate-y-2 transition duration-200 ease-in-out ">
                    <div
                        class="bg-slate-100 scroll-animated transition duration-300 ease-in-out hover:shadow-lg hover:shadow-indigo-400 rounded-xl w-full px-3 py-5 relative shadow-lg border-2 border-indigo-300">
                        <div
                            class="absolute -z-10 top-0 left-0 w-36 h-32 rounded-br-full bg-gradient-to-br from-sky-500 via-indigo-500 to-sky-800  bg-opacity-70">
                        </div>

                        <div
                            class="absolute bottom-6 right-0 w-24 h-24 rounded-l-full bg-gradient-to-br from-sky-500 via-indigo-500 to-sky-800 blur-3xl bg-opacity-70">
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor"
                            class="lg:w-14 lg:h-14 w-14 h-14   px-2 py-1 text-center  bg-blue-400 rounded-lg text-white">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7.5 8.25h9m-9 3h6m-9.75 6.75 3.75-3.75h9A2.25 2.25 0 0 0 19.5 12V6A2.25 2.25 0 0 0 17.25 3.75H6.75A2.25 2.25 0 0 0 4.5 6v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <h1 class="text-3xl text-center mt-3 text-gray-800 font-bold">Message For <span
                                class="text-red-500 font-bold">Juarana</span> <span
                                class="text-blue-500 font-bold">Mandiri</span>
                        </h1>
                        <p class="w-90 text-center text-gray-600 text-lg font-bold">Kirim pesan, masukan, atau pertanyaan
                            Anda. Kami akan merespon secepat mungkin.</p>
                        <hr class="w-full px-2 border border-gray-400 mt-2">
                        <div class="  w-full   px-2 py-5 flex justify-start lg:justify-center  rounded-lg mt-3">
                            <a href="" id=""
                                class="text-gray-100 lg:text-2xl lg:w-1/2 lg:text-center bg-blue-500 button-Massage py-3 px-3 text-lg font-light rounded-lg hover:bg-blue-700 hover:text-gray-100 hover:shadow-lg hover:shadow-blue-500 tarnsition ease-in-out duration-300 shadow-lg ">
                                Message</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    {{-- <div class="w-full bg-gradient-to-b from-sky-900  to-white h-32">

    </div> --}}

    {{-- star section 4 --}}

    {{-- end section 4 --}}

    {{-- start section 5 --}}
    <section id="comment"
        class="relative  max-h-screen lg:max-h-dvh md:max-h-dvh   overflow-y-auto  bg-gradient-to-b from-sky-900  to-white px-4 py-10  ">
        <section class="w-full flex flex-wrap justify-center   mb-5 ">
            <div class="flex lg:mb-12">
                <svg class="w-40 lg:w-40  mx-auto  text-cyan-200" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24" xmlns="http://w3.org">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.966L3 20l1.326-3.945A8.963 8.963 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                    </path>
                </svg>
            </div>
            <hr class="h-48 lg:flex lg:justify-center lg:items-center bg-cyan-500 hidden  mx-5" style="width: 3px; ">
            <div class="flex  flex-col justify-center items-center mx-5">
                <p class="lg:text-6xl text-3xl text-center text-cyan-200  font-semibold">Kata Mareka untuk</p>
                <p class="lg:text-5xl text-3xl text-center text-cyan-200 font-bold">Juarana Mandiri</p>
            </div>
        </section>
        <div id="sliderContainer"
            class="mx-auto scroll-smooth snap-x snap-mandatory scrollbar-none grid max-w-7xl grid-cols-1 gap-x-5 gap-y-10 md:grid-cols-12">

            @forelse ($messages as $item)
                @php($position = $loop->index % 6)
                <div @class([
                    'w-full rounded-lg border bg-sky-800 border-cyan-300 bg-white p-6 shadow-md transition-transform duration-300',
                    'md:col-span-5 md:col-start-1 md:translate-y-4 md:rotate-2' =>
                        $position === 0,
                    'md:col-span-4 md:col-start-8 md:-translate-y-4 md:-rotate-1' =>
                        $position === 1,
                    'md:col-span-5 md:col-start-3 md:translate-y-1 md:-rotate-1' =>
                        $position === 2,
                    'md:col-span-4 md:col-start-9 md:-translate-y-6 md:rotate-2' =>
                        $position === 3,
                    'md:col-span-4 md:col-start-2 md:translate-y-5 md:-rotate-2' =>
                        $position === 4,
                    'md:col-span-5 md:col-start-7 md:translate-y-1 md:rotate-1' =>
                        $position === 5,
                ])>
                    <h3 class="text-lg text-blue-800 font-semibold mb-2 bg-sky-300 px-2 py-2 w-20 text-center rounded-xl">
                        {{ $item->user }}</h3>
                    <h3 class="text-lg text-sky-400 mb-2">{{ $item->email }}</h3>
                    <p class="text-white lg:text-lg md:text-md text-sm font-semibold">{{ $item->description }}</p>
                </div>
            @empty
                <div class="w-full rounded-lg border border-cyan-300 bg-white p-6 shadow-md md:col-span-4 md:col-start-5">
                    <h3 class="text-lg font-semibold mb-2">Belum ada pesan</h3>
                </div>
            @endforelse
        </div>
        <div class="  bottom-20 z-50 flex fixed lg:right-8 lg:bottom-32 right-2 loncat-loncat">
            <a href="#comment" id="">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                    class="w-20 h-20 text-green-500">
                    <path
                        d="M4.913 2.658c2.075-.27 4.19-.408 6.337-.408 2.147 0 4.262.139 6.337.408 1.922.25 3.291 1.861 3.405 3.727a4.403 4.403 0 0 0-1.032-.211 50.89 50.89 0 0 0-8.42 0c-2.358.196-4.04 2.19-4.04 4.434v4.286a4.47 4.47 0 0 0 2.433 3.984L7.28 21.53A.75.75 0 0 1 6 21v-4.03a48.527 48.527 0 0 1-1.087-.128C2.905 16.58 1.5 14.833 1.5 12.862V6.638c0-1.97 1.405-3.718 3.413-3.979Z" />
                    <path
                        d="M15.75 7.5c-1.376 0-2.739.057-4.086.169C10.124 7.797 9 9.103 9 10.609v4.285c0 1.507 1.128 2.814 2.67 2.94 1.243.102 2.5.157 3.768.165l2.782 2.781a.75.75 0 0 0 1.28-.53v-2.39l.33-.026c1.542-.125 2.67-1.433 2.67-2.94v-4.286c0-1.505-1.125-2.811-2.664-2.94A49.392 49.392 0 0 0 15.75 7.5Z" />
                </svg>
            </a>
        </div>

    </section>
    {{-- end section 5 --}}


    <div class="w-full bg-gradient-to-b from-white  to-sky-700 h-60 mt-24">

    </div>

    {{-- <div
        class="flex max-w-96 border-2 rounded-lg bg-gray-600 border-gray-200 py-3 px-2 gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none pb-4">
        <div class="flex-shrink-0 w-80 bg-white p-6 rounded-xl shadow-md border border-cyan-300 snap-center">
            <h3 class="text-lg text-blue-800 font-semibold mb-2 bg-sky-300 px-2 py-2 w-20 text-center rounded-xl">
                test</h3>
            <h3 class="text-lg  mb-2">nama</h3>
            <p class="text-gray-600 text-sm font-semibold">haii</p>
        </div>
        <div class="flex-shrink-0 w-80 bg-white p-6 rounded-xl shadow-md border border-cyan-300 snap-center">
            <h3 class="text-lg text-blue-800 font-semibold mb-2 bg-sky-300 px-2 py-2 w-20 text-center rounded-xl">
                test</h3>
            <h3 class="text-lg  mb-2">nama</h3>
            <p class="text-gray-600 text-sm font-semibold">haii</p>
        </div>
        <div class="flex-shrink-0 w-80 bg-white p-6 rounded-xl shadow-md border border-cyan-300 snap-center">
            <h3 class="text-lg text-blue-800 font-semibold mb-2 bg-sky-300 px-2 py-2 w-20 text-center rounded-xl">
                test</h3>
            <h3 class="text-lg  mb-2">nama</h3>
            <p class="text-gray-600 text-sm font-semibold">haii</p>
        </div>
        <div class="flex-shrink-0 w-80 bg-white p-6 rounded-xl shadow-md border border-cyan-300 snap-center">
            <h3 class="text-lg text-blue-800 font-semibold mb-2 bg-sky-300 px-2 py-2 w-20 text-center rounded-xl">
                test</h3>
            <h3 class="text-lg  mb-2">nama</h3>
            <p class="text-gray-600 text-sm font-semibold">haii</p>
        </div>
        <div class="flex-shrink-0 w-80 bg-white p-6 rounded-xl shadow-md border border-cyan-300 snap-center">
            <h3 class="text-lg text-blue-800 font-semibold mb-2 bg-sky-300 px-2 py-2 w-20 text-center rounded-xl">
                test</h3>
            <h3 class="text-lg  mb-2">nama</h3>
            <p class="text-gray-600 text-sm font-semibold">haii</p>
        </div>
        <div class="flex-shrink-0 w-80 bg-white p-6 rounded-xl shadow-md border border-cyan-300 snap-center">
            <h3 class="text-lg text-blue-800 font-semibold mb-2 bg-sky-300 px-2 py-2 w-20 text-center rounded-xl">
                test</h3>
            <h3 class="text-lg  mb-2">nama</h3>
            <p class="text-gray-600 text-sm font-semibold">haii</p>
        </div>

    </div> --}}


@endsection
