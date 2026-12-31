@php
    $record = $getRecord();
    $currentStatus = $getState() === 'Hadir' ? 'Hadir' : 'Tidak Hadir';
    $inputName = 'attendance_status_' . $record->id;
@endphp

<div class="flex items-center gap-4 py-1" wire:key="attendance-status-{{ $record->id }}">
    <label class="inline-flex items-center gap-2 cursor-pointer text-sm font-medium {{ $currentStatus === 'Hadir' ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-600 dark:text-gray-400' }}">
        <input
            type="radio"
            name="{{ $inputName }}"
            value="Hadir"
            @checked($currentStatus === 'Hadir')
            wire:change="updateAttendanceStatus({{ $record->id }}, 'Hadir')"
            class="h-4 w-4 border-gray-300 text-emerald-600 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-800"
        >
        <span>Hadir</span>
    </label>

    <label class="inline-flex items-center gap-2 cursor-pointer text-sm font-medium {{ $currentStatus === 'Tidak Hadir' ? 'text-rose-600 dark:text-rose-400' : 'text-gray-600 dark:text-gray-400' }}">
        <input
            type="radio"
            name="{{ $inputName }}"
            value="Tidak Hadir"
            @checked($currentStatus === 'Tidak Hadir')
            wire:change="updateAttendanceStatus({{ $record->id }}, 'Tidak Hadir')"
            class="h-4 w-4 border-gray-300 text-rose-600 focus:ring-rose-500 dark:border-gray-600 dark:bg-gray-800"
        >
        <span>Tidak Hadir</span>
    </label>
</div>
