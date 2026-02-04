<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }}
        </h2>
    </x-slot>
     <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 text-center">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg text-center">
                <h1 class="text-4xl font-bold text-center text-blue-600 pb-3">Update an user</h1>
        
        <!-- Formulario de Creación -->
        <form action="{{ route('users.update', $user) }}" method="POST" class="pb-3 text-center">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" value="{{ $user->name }}" class="flowbite-input form-input mt-1 block w-full text-center">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="text" id="email" name="email" value="{{ $user->email }}" class="flowbite-input form-input mt-1 block w-full text-center">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Contraseña nueva</label>
                <input type="password" id="password" name="password" placeholder="{{ $user->passsword }}" class="flowbite-input form-input mt-1 block w-full text-center">
            </div>

            <button type="submit" class="flowbite-btn bg-blue-500 text-white hover:bg-blue-700 w-full">Update user</button>
        </form>
        <a class="btn btn-primary" href="{{ route('users.index') }}">Go to index</a>
            </div>
        </div>
    </div>
</x-app-layout>