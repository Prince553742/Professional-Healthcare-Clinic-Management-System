<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Student') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('student.update', $student->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div>
                            <label>Name</label>
                            <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="border p-2 w-full">
                        </div>
                        <div class="mt-2">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $student->email) }}" required class="border p-2 w-full">
                        </div>
                        <div class="mt-2">
                            <label>Course</label>
                            <input type="text" name="course" value="{{ old('course', $student->course) }}" required class="border p-2 w-full">
                        </div>
                        <div class="mt-2">
                            <label>Year Level (1-4)</label>
                            <input type="number" name="year_level" value="{{ old('year_level', $student->year_level) }}" min="1" max="4" required class="border p-2 w-full">
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
                            <a href="{{ route('dashboard') }}" class="ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>