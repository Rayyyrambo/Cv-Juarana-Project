  <div
        class="conatiner w-4/5 scroll-animatedtwo rounded-xl relative bg-gradient-to-br shadow-2xl shadow-blue-300 mb-12 from-sky-500 via-sky-300 to-sky-500 mx-auto  px-2 py-8">

        <div class="flex flex-wrap justify-center mb-5 ">
            <div class="flex mb-12">
                <svg class="w-40 lg:w-40  mx-auto  text-sky-800" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24" xmlns="http://w3.org">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.966L3 20l1.326-3.945A8.963 8.963 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                    </path>
                </svg>

            </div>
            <hr class="h-48 lg:flex lg:justify-center lg:items-center bg-black hidden  mx-5" style="width: 3px; ">
            <div class="flex  flex-col justify-center items-center mx-5">
                <p class="lg:text-6xl text-3xl text-center text-gray-800  font-semibold">Kata Mareka untuk</p>
                <p class="lg:text-5xl text-3xl text-center text-blue-800 font-bold">Juarana Mandiri</p>

            </div>
        </div>



        <div class="relative max-w-4xl  mx-auto">
            <!-- Prev Button -->
            <button id="prevBtn"
                class="absolute  left-12 top-1/2 -translate-y-1/2 -translate-x-12 z-50  hover:bg-blue-700 hover:bg-opacity-25 hover:text-white text-blue-600 text-bold p-3 rounded-lg transition duration-300 ease-out focus:outline-none ">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Slider Container -->
            <div id="sliderContainer"
                class="flex  py-3 px-2 gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory scrollbar-none pb-4">

                @forelse ($messages as $item)
                    <div
                        class="flex-shrink-0 w-80 bg-white p-6 lg:rounded-lg shadow-md border border-cyan-300 snap-center">
                        <h3
                            class="text-lg text-blue-800 font-semibold mb-2 bg-sky-300 px-2 py-2 w-20 text-center rounded-xl">
                            {{ $item->user }}</h3>
                        <h3 class="text-lg  mb-2">{{ $item->email }}</h3>
                        <p class="text-gray-600 text-sm font-semibold">{{ $item->description }}</p>
                    </div>
                @empty
                    <div class="flex-shrink-0 w-80 bg-white p-6 shadow-md border border-cyan-300 snap-center">
                        <h3 class="text-lg font-semibold mb-2">Belum ada pesan</h3>
                    </div>
                @endforelse

            </div>

            <!-- Next Button -->
            <button id="nextBtn"
                class="absolute ml-5 right-12 top-1/2 -translate-y-1/2 translate-x-12 z-50  hover:bg-blue-700 hover:bg-opacity-25 hover:text-white text-blue-600 text-bold p-3 rounded-lg transition-colors focus:outline-none ">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>