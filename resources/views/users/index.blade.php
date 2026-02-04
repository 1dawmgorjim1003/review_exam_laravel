<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }}
        </h2>
    </x-slot>
     <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
                <br>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg text-center">
                <x-table :d='$d' :h='$h' :o='$o' />
                <br>
                <a href="{{ route('users.create') }}">Create new User</a>
            </div>
        </div>
    </div>
</x-app-layout>
