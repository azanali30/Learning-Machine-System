<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold">All Activities</h2>
                <p class="text-sm text-gray-500 mt-1">System-wide recent actions and events.</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto py-6 px-4">
        <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
            <div class="divide-y divide-gray-100">
                @forelse($activities as $activity)
                    <div class="p-4 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center bg-gray-100 text-gray-600 text-sm">
                            @php($icon = match($activity->type){
                                'student' => 'fa-user-plus',
                                'teacher' => 'fa-user-tie',
                                'attendance' => 'fa-calendar-check',
                                'class' => 'fa-school',
                                'schedule' => 'fa-clock',
                                default => 'fa-info'
                            })
                            <i class="fas {{ $icon }}"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm text-gray-900">{{ $activity->message }}</div>
                            @if($activity->description)
                                <div class="text-xs text-gray-500">{{ $activity->description }}</div>
                            @endif
                            <div class="text-xs text-gray-400 mt-1">{{ $activity->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-sm text-gray-500">No activities found.</div>
                @endforelse
            </div>
        </div>

        <div class="mt-4">
            {{ $activities->links() }}
        </div>
    </div>
</x-app-layout>


