<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Management') }}
        </h2>
    </x-slot>

    <div>
        <form action="{{route('studnet.store')}}" method="POST">
            @csrf
            <div>
                <label for="name">Name</label>
                <input type="text" name="name" required>
            </div>
            <div>
                <label for=""></label>
            </div>
        </form>
    </div>
</x-app-layout>