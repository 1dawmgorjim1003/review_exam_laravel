<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>
     <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg text-center">
                <h1 class="text-4xl font-bold text-center text-blue-600 pb-3">Create new user</h1>
        
        <!-- Formulario de Creación -->
        <form action="{{ route('products.store') }}" method="POST" class="pb-3">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" class="flowbite-input form-input mt-1 block w-full" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <input type="text" id="description" name="description" class="flowbite-input form-input mt-1 block w-full" required>
            </div>

            <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                <input type="number" step="0.01" id="price" name="price" class="flowbite-input form-input mt-1 block w-full" required>
            </div>

            <div class="mb-4">
                <label for="user_id" class="block text-sm font-medium text-gray-700">
                    User that have this product
                </label>

                <select
                    id="user_id"
                    name="user_id"
                    class="flowbite-input form-select mt-1 block w-full"
                    required
                >
                    <option value="">Select a user</option>
                    @foreach ($users as $s)
                        <option value="{{ $s['id'] }}">{{ $s['name'] }} ({{ $s['email'] }})</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="flowbite-btn bg-blue-500 text-white hover:bg-blue-700 w-full">Create user</button>
        </form>
        <a class="btn btn-primary" href="{{ route('products.index') }}">Go to index</button>
            </div>
        </div>
    </div>
</x-app-layout>