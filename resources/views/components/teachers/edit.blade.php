<x-app-layout>
    <x-slot name="header">
        <h2 style="color:gray;"  class="text-xl font-semibold">Edit Teacher</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 px-4">
        <form action="{{ route('teachers.update', $teacher) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <x-teachers.form :teacher="$teacher" />
            <div>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update Teacher</button>
            </div>
        </form>
    </div>
</x-app-layout>
