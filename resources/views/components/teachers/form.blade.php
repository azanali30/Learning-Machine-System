@props(['teacher' => null])

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="name" class="block font-medium text-sm text-gray-700">Full Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $teacher->name ?? '') }}" class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" placeholder="e.g. Ayesha Khan" required>
        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $teacher->email ?? '') }}" class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" placeholder="e.g. ayesha@example.com" required>
        @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="subject" class="block font-medium text-sm text-gray-700">Subject</label>
        <input type="text" name="subject" id="subject" value="{{ old('subject', $teacher->subject ?? '') }}" class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-600 focus:border-indigo-600" placeholder="e.g. Mathematics" required>
        @error('subject') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>
