<!-- RATING SECTION -->
<div class="mt-10 bg-white/10 border border-white/20 rounded-3xl p-8 backdrop-blur-xl">

    <h2 class="text-3xl font-bold text-white mb-6">
        ⭐ Rating Buku
    </h2>

    {{-- RATA RATA RATING --}}
    <div class="mb-8">

        @php
            $avg = $buku->ratings->avg('rating');
        @endphp

        <div class="flex items-center gap-4">

            <div class="text-5xl font-bold text-yellow-400">
                {{ number_format($avg,1) ?: '0.0' }}
            </div>

            <div>

                <div class="text-yellow-400 text-2xl">
                    @for($i = 1; $i <= 5; $i++)

                        @if($avg >= $i)
                            ★
                        @else
                            ☆
                        @endif

                    @endfor
                </div>

                <p class="text-gray-300">
                    {{ $buku->ratings->count() }} review
                </p>

            </div>

        </div>

    </div>

    {{-- FORM RATING --}}
    @auth

    <form action="{{ route('rating.store', $buku->id_buku) }}"
          method="POST"
          class="space-y-6">

        @csrf

        <div>

            <label class="block text-white mb-3 font-semibold">
                Beri Rating
            </label>

            <div class="flex gap-3 text-4xl">

                <input type="radio" name="rating" value="1" id="s1" hidden>
                <label for="s1" class="cursor-pointer text-yellow-400">★</label>

                <input type="radio" name="rating" value="2" id="s2" hidden>
                <label for="s2" class="cursor-pointer text-yellow-400">★</label>

                <input type="radio" name="rating" value="3" id="s3" hidden>
                <label for="s3" class="cursor-pointer text-yellow-400">★</label>

                <input type="radio" name="rating" value="4" id="s4" hidden>
                <label for="s4" class="cursor-pointer text-yellow-400">★</label>

                <input type="radio" name="rating" value="5" id="s5" hidden>
                <label for="s5" class="cursor-pointer text-yellow-400">★</label>

            </div>

        </div>

        <div>

            <textarea
                name="review"
                rows="4"
                placeholder="Tulis review buku..."
                class="w-full rounded-2xl bg-white/10 border border-white/20 p-4 text-white placeholder-gray-400"
            ></textarea>

        </div>

        <button
            type="submit"
            class="px-8 py-4 rounded-2xl bg-gradient-to-r from-violet-600 via-fuchsia-500 to-cyan-500 text-white font-bold hover:scale-105 transition"
        >
            Kirim Rating
        </button>

    </form>

    @else

    <div class="bg-yellow-500/20 border border-yellow-500/30 p-5 rounded-2xl text-yellow-200">
        Login dulu untuk memberi rating.
    </div>

    @endauth

</div>