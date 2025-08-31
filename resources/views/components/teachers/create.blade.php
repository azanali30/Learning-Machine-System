<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 style="color:gray;" class="text-xl font-semibold">Add New Teacher</h2>
                <p class="text-sm text-gray-500 mt-1">Create a teacher profile with subject and contact.</p>
            </div>
            <a href="{{ route('teachers.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-medium border border-gray-300 text-gray-700 hover:bg-gray-50">Back to list</a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 px-4">
        @if ($errors->any())
            <div class="mb-4 rounded-md border border-red-200 bg-red-50 p-3 text-red-700">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-900">Teacher Details</h3>
            </div>
            <form action="{{ route('teachers.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                <x-teachers.form />
                <div class="flex items-center justify-end gap-2 pt-2">
                    <a href="{{ route('teachers.index') }}" class="inline-flex items-center px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 shadow-sm">Add Teacher</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
