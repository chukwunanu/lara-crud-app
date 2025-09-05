<x-app-layout>
    <div class="container px-4 py-8 mx-auto">
    <!-- Page Heading -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">✏️ Update Blog</h2>
        <a href="blog-list.html" 
           class="px-4 py-2 text-sm font-semibold text-white transition bg-gray-600 rounded-lg shadow-md hover:bg-gray-700">
            ← Back to Blogs
        </a>
    </div>
    <!-- Form Container -->
    <div class="max-w-2xl p-6 mx-auto bg-white rounded-lg shadow-lg">
        <form action="#" method="post" enctype="multipart/form-data">
            <!-- Title Field -->
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700">Title:</label>
                <input type="text" id="title" name="title" value="Sample Blog Title" 
                       class="w-full p-3 mt-1 border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200" 
                       placeholder="Enter title">
            </div>
            <!-- Description Field -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Description:</label>
                <textarea id="description" name="description" rows="4" 
                          class="w-full p-3 mt-1 border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200" 
                          placeholder="Enter description">This is a sample blog description.</textarea>
            </div>
            <!-- Banner Image Preview -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Current Banner Image:</label>
                <img src="banner-image.jpg" 
                     alt="Banner Image" class="object-cover w-full h-48 rounded-lg shadow-md">
            </div>
            <!-- Banner Image Upload -->
            <div class="mb-4">
                <label for="banner_image" class="block text-sm font-medium text-gray-700">Upload New Banner Image:</label>
                <input type="file" id="banner_image" name="banner_image" 
                       class="w-full p-2 mt-1 border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200">
            </div>
            <!-- Submit Button -->
            <div class="mt-6">
                <button type="submit" 
                        class="w-full py-3 font-semibold text-white transition bg-green-600 rounded-lg shadow-md hover:bg-green-700">
                    ✅ Update Blog
                </button>
            </div>
        </form>
    </div>
    </div>
</x-app-layout