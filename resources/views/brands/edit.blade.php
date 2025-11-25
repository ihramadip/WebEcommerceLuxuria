<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Brand') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="max-w-2xl mx-auto bg-white dark:bg-gray-700 p-6 rounded-lg shadow-md">
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Edit Brand</h1>
                        
                        <!-- Form untuk mengedit brand -->
                        <form action="{{ route('brands.update', $brand) }}" method="POST">
                            @csrf // Token CSRF untuk keamanan
                            @method('PUT') // Method spoofing untuk update
                            
                            <!-- Nama Brand -->
                            <div class="mb-4">
                                <label for="name" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                    Name *
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       value="{{ old('name', $brand->name) }}" 
                                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-600 leading-tight focus:outline-none focus:shadow-outline @error('name') border-red-500 @enderror">
                                
                                <!-- Tampilkan pesan error jika validasi gagal -->
                                @error('name')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Deskripsi Brand -->
                            <div class="mb-4">
                                <label for="description" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">
                                    Description
                                </label>
                                <textarea name="description" 
                                          id="description" 
                                          rows="4" 
                                          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-600 leading-tight focus:outline-none focus:shadow-outline @error('description') border-red-500 @enderror">{{ old('description', $brand->description) }}</textarea>
                                
                                <!-- Tampilkan pesan error jika validasi gagal -->
                                @error('description')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Tombol submit dan kembali -->
                            <div class="flex items-center justify-between">
                                <button type="submit" 
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Update Brand
                                </button>
                                
                                <a href="{{ route('brands.index') }}" 
                                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Back to Brands
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>