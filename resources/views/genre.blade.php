<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="max-w-7xl mx-auto  py-5">

        {{-- Editorial Header --}}
        <div class="border-b border-gray-200 pb-8 mb-10">

            <p class="text-xs uppercase tracking-[0.25em] text-gray-500 mb-4">
                The Reading Room
            </p>

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                <h1 class="text-4xl md:text-6xl font-semibold tracking-tight text-gray-900">
                    Explore by <span class="text-gray-400 font-normal">genre.</span>
                </h1>

                <p class="text-gray-500 text-sm md:max-w-xs leading-relaxed">
                    Different worlds, perspectives, and ideas.
                    Find the kind of books you want to spend time with.
                </p>
            </div>

        </div>


        {{-- Genre List --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-12">

            @foreach ($category as $index => $item)



                <a href="/posts?category={{ $item->slug }}"
                   class="group block rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 p-3">

                    {{-- Image --}}
                    <div class="relative overflow-hidden bg-gray-100 aspect-[4/3]">

                     <img
    src="{{ asset('img/genres/' . $item->slug . '.png') }}"
    alt="{{ $item->name }}"
    class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
>

                    </div>

                    {{-- Text --}}
                    <div class="pt-4">

                        <div class="flex items-center justify-between border-t border-gray-200 pt-3">

                            <span class="text-xs tracking-widest text-gray-400">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <span class="text-gray-400 text-sm transition-transform duration-300 group-hover:translate-x-1">
                                ↗
                            </span>

                        </div>

                        <h2 class="text-2xl md:text-3xl font-medium tracking-tight text-gray-900 mt-3 group-hover:text-gray-500 transition-colors">
                            {{ $item->name }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-2">
                            Discover books in this collection
                        </p>

                    </div>

                </a>

            @endforeach

        </div>


        {{-- Footer --}}
        <div class="border-t border-gray-200 mt-16 pt-6">
            <p class="text-xs text-gray-400 tracking-wide">
                BUKU WAKTU — READ MORE, LIVE MORE.
            </p>
        </div>

    </div>
</x-layout>

