<x-layouts::app :title="__('Dashboard')">
    <div class="space-y-6">
        {{-- Page Header --}}
        <div class="flex items-center justify-between">
            <flux:heading size="2xl">Dashboard</flux:heading>
            <div class="flex items-center gap-2">
                <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">
                    Welcome back, {{ auth()->user()->name }}
                </flux:text>
            </div>
        </div>

        {{-- Stats Section --}}
        @include('partials.stats')

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Search Section --}}
            @include('partials.search-bar')

            {{-- Quick Ingest Section --}}
            @include('partials.ingest-form')
        </div>

    </div>
</x-layouts::app>
