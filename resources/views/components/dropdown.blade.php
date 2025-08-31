@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-white dark:bg-gray-700', 'attendance' => null])

@php
switch ($align) {
    case 'left':
        $alignmentClasses = 'origin-top-left left-0';
        break;
    case 'top':
        $alignmentClasses = 'origin-top';
        break;
    case 'right':
    default:
        $alignmentClasses = 'origin-top-right right-0';
        break;
}

switch ($width) {
    case '48':
        $width = 'w-48';
        break;
}
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }}"
            style="display: none;"
            @click="open = false">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            @if(!is_null($attendance))
                @php
                    $att = max(0, min(100, (int) $attendance));
                @endphp
                <div
                    x-data="{
                        attendance: {{ $att }},
                        barHeight: 0,
                        init() { requestAnimationFrame(() => { this.barHeight = this.attendance; }); }
                    }"
                    class="px-3 pt-3 pb-2 border-b border-gray-200 dark:border-gray-600"
                >
                    <div class="flex items-end h-24">
                        <div class="w-6 mx-auto rounded-sm overflow-hidden bg-gray-100 dark:bg-gray-800 flex items-end">
                            <div
                                class="w-full transition-all duration-700 ease-out rounded-sm"
                                :class="attendance < 40 ? 'bg-red-500' : 'bg-green-500'"
                                :style="`height: ${barHeight}%;`"
                            ></div>
                        </div>
                    </div>
                    <div class="mt-2 text-center text-xs text-gray-600 dark:text-gray-300">
                        Attendance: <span x-text="attendance"></span>%
                    </div>
                </div>
            @endif
            {{ $content }}
        </div>
    </div>
</div>
