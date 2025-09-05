<x-app-layout>    
    <div class="container px-4 py-8 mx-auto">
    <!-- Page Heading -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Create New Blog</h2>
        <a href="{{ route('blog.index') }}" 
           class="px-4 py-2 text-sm font-semibold text-white transition bg-gray-600 rounded-lg shadow-md hover:bg-gray-700">
            ← Back to Blogs
        </a>
    </div>
    <!-- Form Container -->
    <div class="max-w-2xl p-6 mx-auto bg-white rounded-lg shadow-lg">
        <form action="{{ route('blog.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <!-- Title Field -->
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700">Title:</label>
                <input type="text" id="title" name="title" value="" 
                       class="w-full p-3 mt-1 border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200" 
                       placeholder="Enter title">
            </div>
            <!-- Description Field -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Description:</label>
                <textarea id="description" name="description" rows="4" 
                          class="w-full p-3 mt-1 border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200" 
                          placeholder="Enter description"></textarea>
            </div>
            <!-- Banner Image Upload -->
            <div class="mb-4">
                <label for="banner_image" class="block text-sm font-medium text-gray-700">Banner Image:</label>
                <input type="file" id="banner_image" name="banner_image" 
                       class="w-full p-2 mt-1 border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200">
            </div>
            <!-- Submit Button -->
            <div class="mt-6">
                <button type="submit" 
                        class="w-full py-3 font-semibold text-white transition bg-blue-600 rounded-lg shadow-md hover:bg-blue-700">
                    🚀 Create Blog
                </button>
            </div>
        </form>
    </div>
    </div>
</x-app-layout>