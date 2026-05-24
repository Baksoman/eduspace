<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'EduSpace' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-950 antialiased">
    @php($active = $active ?? '')
    @if(isset($user))
        <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
            <aside class="border-b border-stone-200 bg-white/80 px-5 py-4 backdrop-blur lg:sticky lg:top-0 lg:h-screen lg:border-b-0 lg:border-r">
                <div class="flex items-center justify-between gap-4 lg:block">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-lg bg-stone-950 text-sm font-bold text-white">ES</span>
                        <span>
                            <span class="block text-sm font-semibold">EduSpace</span>
                            <span class="block text-xs text-stone-500">{{ $user['email'] }}</span>
                        </span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                        @csrf
                        <button class="rounded-md border border-stone-200 px-3 py-2 text-xs font-medium">Logout</button>
                    </form>
                </div>

                <nav class="mt-6 grid gap-1 text-sm">
                    @if($user['role'] === 'lecturer')
                        <a class="{{ $active === 'helicopter' ? 'bg-stone-950 text-white' : 'text-stone-600 hover:bg-stone-100' }} rounded-md px-3 py-2 font-medium" href="{{ route('lecturer.helicopter') }}">Helicopter View</a>
                        <a class="{{ $active === 'grading' ? 'bg-stone-950 text-white' : 'text-stone-600 hover:bg-stone-100' }} rounded-md px-3 py-2 font-medium" href="{{ route('lecturer.grading') }}">One-Screen Grading</a>
                        <a class="{{ $active === 'materials' ? 'bg-stone-950 text-white' : 'text-stone-600 hover:bg-stone-100' }} rounded-md px-3 py-2 font-medium" href="{{ route('lecturer.materials') }}">Bank Materi</a>
                    @else
                        <a class="{{ $active === 'dashboard' ? 'bg-stone-950 text-white' : 'text-stone-600 hover:bg-stone-100' }} rounded-md px-3 py-2 font-medium" href="{{ route('dashboard') }}">Zen Dashboard</a>
                        <a class="{{ $active === 'vault' ? 'bg-stone-950 text-white' : 'text-stone-600 hover:bg-stone-100' }} rounded-md px-3 py-2 font-medium" href="{{ route('vault') }}">Auto-Vault</a>
                        @if($user['role'] === 'group_leader')
                            <a class="{{ $active === 'group' ? 'bg-stone-950 text-white' : 'text-stone-600 hover:bg-stone-100' }} rounded-md px-3 py-2 font-medium" href="{{ route('groups.show', 'inventaris') }}">Group Hub</a>
                        @endif
                    @endif
                </nav>

                @if(isset($upcoming))
                    <section class="mt-8 rounded-lg border border-stone-200 bg-stone-50 p-4">
                        <div class="text-xs font-semibold uppercase text-stone-500">Upcoming Bulan Ini</div>
                        <div class="mt-3 grid gap-3">
                            @foreach($upcoming as $item)
                                <div>
                                    <div class="text-sm font-medium">{{ $item['title'] }}</div>
                                    <div class="text-xs text-stone-500">{{ $item['date'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="mt-8 hidden lg:block">
                    @csrf
                    <button class="w-full rounded-md border border-stone-200 px-3 py-2 text-sm font-medium text-stone-600 hover:bg-stone-100">Logout</button>
                </form>
            </aside>

            <main class="px-4 py-6 sm:px-6 lg:px-10 lg:py-8">
                @if(session('status'))
                    <div class="mb-5 rounded-lg border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 shadow-sm" role="status">
                        {{ session('status') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    @else
        {{ $slot }}
    @endif
</body>
</html>
