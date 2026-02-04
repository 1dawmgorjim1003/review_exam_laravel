<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }}
        </h2>
    </x-slot>
     <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg text-center">
            <h1 class="text-4xl font-bold text-center text-blue-600 pb-3">Create new user</h1>
            @if ($errors->any())
                <div class="mb-4 rounded bg-red-100 p-4 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                </div>
                <br>
            @endif

        <!-- Formulario de Creación -->
        <form action="{{ route('users.store') }}" method="POST" class="pb-3">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" class="flowbite-input form-input mt-1 block w-full" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="text" id="email" name="email" class="flowbite-input form-input mt-1 block w-full" required>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                <input type="password" id="password" name="password" class="flowbite-input form-input mt-1 block w-full" required>
            </div>

            <button type="submit" class="flowbite-btn bg-blue-500 text-white hover:bg-blue-700 w-full">Create user</button>
        </form>
        <a class="btn btn-primary" href="{{ route('users.index') }}">Go to index</button>
            </div>
        </div>
    </div>
</x-app-layout>