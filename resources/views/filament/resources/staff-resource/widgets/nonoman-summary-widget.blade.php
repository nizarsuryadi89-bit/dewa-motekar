<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-gray-950 dark:text-white">
                        Rekap Data Nonoman
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Ringkasan jumlah total nonoman dan sebaran per kategori kelas.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 rounded-xl bg-primary-50 px-4 py-2 dark:bg-primary-950/50 border border-primary-200 dark:border-primary-800">
                    <span class="text-xs font-medium text-primary-700 dark:text-primary-300">Total Nonoman:</span>
                    <span class="text-lg font-extrabold text-primary-700 dark:text-primary-200">{{ number_format($total) }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5">
                @foreach ($byCategory as $row)
                    <div class="flex items-center justify-between rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/70 dark:bg-gray-900/50 px-3 py-2">
                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300 truncate pr-2" title="{{ $row->category_name }}">
                            {{ $row->category_name }}
                        </span>
                        <span class="inline-flex items-center rounded-lg bg-white dark:bg-gray-800 px-2 py-0.5 text-xs font-bold text-gray-900 dark:text-white shadow-sm border border-gray-200 dark:border-gray-700">
                            {{ number_format($row->total) }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
