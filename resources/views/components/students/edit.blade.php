<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold">Edit Student</h2>
                <p class="text-sm text-gray-500 mt-1">Update student details or class assignment.</p>
            </div>
            <a href="{{ route('students.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-medium border border-gray-300 text-gray-700 hover:bg-gray-50">Back to list</a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6 px-4">
        <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-900">Student Details</h3>
            </div>
            <div class="p-6">
                <x-students.form :action="route('students.update', $student->id)" method="PUT" :student="$student" :classes="$classes" />
            </div>
        </div>
    </div>
</x-app-layout>
