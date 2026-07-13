<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Quick actions</x-slot>
        <x-slot name="description">Jump straight to the content you edit most.</x-slot>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($this->getLinks() as $link)
                <a
                    href="{{ $link['url'] }}"
                    @class([
                        'group flex flex-col items-center justify-center gap-2 rounded-xl border p-4 text-center transition',
                        'border-gray-200 bg-white hover:border-primary-400 hover:bg-primary-50 hover:shadow-sm',
                        'dark:border-white/10 dark:bg-white/5 dark:hover:border-primary-500 dark:hover:bg-white/10',
                    ])
                >
                    <span @class([
                        'flex h-11 w-11 items-center justify-center rounded-full transition group-hover:scale-105',
                        'bg-primary-50 text-primary-600 dark:bg-primary-500/10 dark:text-primary-400',
                    ])>
                        <x-filament::icon :icon="$link['icon']" class="h-6 w-6" />
                    </span>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
                        {{ $link['label'] }}
                    </span>
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
