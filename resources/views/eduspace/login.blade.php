<x-layouts.eduspace title="Login EduSpace">
    <main class="grid min-h-screen place-items-center px-4 py-10">
        <section class="w-full max-w-md rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-lg bg-stone-950 text-sm font-bold text-white">ES</span>
                <div>
                    <h1 class="text-xl font-semibold">Masuk ke EduSpace</h1>
                    <p class="text-sm text-stone-500">Pilih akun usability test yang tersedia.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('login') }}" class="mt-6 grid gap-4">
                @csrf
                <label class="grid gap-2 text-sm font-medium">
                    Email
                    <input id="email" name="email" type="email" value="{{ old('email', 'raka@eduspace.id') }}" class="rounded-md border border-stone-300 bg-white px-3 py-2 outline-none ring-stone-950/10 focus:ring-4">
                </label>
                @error('email')
                    <p class="text-sm text-red-700">{{ $message }}</p>
                @enderror
                <button class="rounded-md bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">Login</button>
            </form>

            <div class="mt-5 grid gap-2">
                @foreach($accounts as $account)
                    <button type="button" data-fill-email="{{ $account['email'] }}" class="flex items-center justify-between rounded-md border border-stone-200 px-3 py-2 text-left text-sm hover:bg-stone-50">
                        <span>
                            <span class="block font-medium">{{ $account['name'] }}</span>
                            <span class="text-xs text-stone-500">{{ $account['email'] }}</span>
                        </span>
                        <span class="text-xs uppercase text-stone-400">{{ str_replace('_', ' ', $account['role']) }}</span>
                    </button>
                @endforeach
            </div>
        </section>
    </main>
</x-layouts.eduspace>
