
<x-dashboard-layout>

    <div class="space-y-7">

        {{-- HEADER --}}
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-amber-600 mb-2">
                My Library
            </p>

            <h1 class="text-3xl font-bold text-gray-900">
                Konten Tersimpan
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Semua artikel dan audiobook favorit yang kamu simpan.
            </p>
        </div>


        {{-- SUMMARY --}}
        <div class="grid grid-cols-2 gap-4">

            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Artikel</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2">
                            {{ $posts->count() }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-book-open text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Audiobook</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2">
                            {{ $audiobooks->count() }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-headphones text-xl"></i>
                    </div>
                </div>
            </div>

        </div>


        {{-- SAVED POSTS --}}
        <section>

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">
                        Artikel Tersimpan
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Artikel yang ingin kamu baca kembali.
                    </p>
                </div>
            </div>

            @if($posts->count())

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                    @foreach($posts as $post)

                        <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition">

                            <a href="{{ route('posts.show', $post->slug) }}"
                               class="block">

                                <div class="h-48 bg-gray-100 overflow-hidden">

                                    <img
                                        src="{{ $post->cover ? asset('storage/'.$post->cover) : asset('img/bukuasli1.png') }}"
                                        alt="{{ $post->title }}"
                                        class="w-full h-full object-cover hover:scale-105 transition duration-500"
                                    >

                                </div>

                                <div class="p-5">

                                    <h3 class="font-bold text-gray-900 text-lg line-clamp-2">
                                        {{ $post->title }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-3 line-clamp-3">
                                        {{ $post->excerpt ?? strip_tags($post->content ?? '') }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-4">
                                        <i class="fa-solid fa-calendar mr-1"></i>
                                        {{ $post->created_at?->format('d M Y') }}
                                    </p>

                                </div>

                            </a>

                            <div class="px-5 pb-5">

                                <form action="{{ route('bookmarks.toggle') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="type" value="post">
                                    <input type="hidden" name="id" value="{{ $post->id }}">

                                    <button type="submit"
                                            class="w-full py-2.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 text-sm font-semibold transition">

                                        <i class="fa-solid fa-bookmark mr-2"></i>
                                        Hapus dari Tersimpan

                                    </button>
                                </form>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="bg-white border border-dashed border-gray-300 rounded-2xl p-10 text-center">

                    <i class="fa-regular fa-bookmark text-4xl text-gray-300"></i>

                    <p class="font-semibold text-gray-700 mt-4">
                        Belum ada artikel tersimpan
                    </p>

                    <p class="text-sm text-gray-400 mt-1">
                        Artikel yang kamu simpan akan muncul di sini.
                    </p>

                </div>

            @endif

        </section>


        {{-- SAVED AUDIOBOOKS --}}
        <section>

            <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-900">
                    Audiobook Tersimpan
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Dengarkan kembali audiobook favoritmu.
                </p>
            </div>

            @if($audiobooks->count())

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                    @foreach($audiobooks as $audiobook)

                        <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition">

                            <a href="{{ route('audiobook.show', $audiobook->id) }}">

                                <div class="h-48 bg-gray-100 overflow-hidden">

                                    <img
                                        src="{{ $audiobook->cover ? asset('storage/'.$audiobook->cover) : asset('img/bukuasli1.png') }}"
                                        alt="{{ $audiobook->title }}"
                                        class="w-full h-full object-cover hover:scale-105 transition duration-500"
                                    >

                                </div>

                                <div class="p-5">

                                    <h3 class="font-bold text-gray-900 text-lg line-clamp-2">
                                        {{ $audiobook->title }}
                                    </h3>

                                    <p class="text-sm text-amber-600 mt-2 font-medium">
                                        <i class="fa-solid fa-headphones mr-1"></i>
                                        Audiobook
                                    </p>

                                    <p class="text-sm text-gray-500 mt-3 line-clamp-3">
                                        {{ $audiobook->description ?? 'Belum ada deskripsi.' }}
                                    </p>

                                </div>

                            </a>

                            <div class="px-5 pb-5">

                                <form action="{{ route('bookmarks.toggle') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="type" value="audiobook">
                                    <input type="hidden" name="id" value="{{ $audiobook->id }}">

                                    <button type="submit"
                                            class="w-full py-2.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 text-sm font-semibold transition">

                                        <i class="fa-solid fa-bookmark mr-2"></i>
                                        Hapus dari Tersimpan

                                    </button>
                                </form>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="bg-white border border-dashed border-gray-300 rounded-2xl p-10 text-center">

                    <i class="fa-solid fa-headphones text-4xl text-gray-300"></i>

                    <p class="font-semibold text-gray-700 mt-4">
                        Belum ada audiobook tersimpan
                    </p>

                    <p class="text-sm text-gray-400 mt-1">
                        Audiobook yang kamu simpan akan muncul di sini.
                    </p>

                </div>

            @endif

        </section>

    </div>

</x-dashboard-layout>
