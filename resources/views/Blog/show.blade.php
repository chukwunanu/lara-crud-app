<x-app-layout>
    <div class="container px-4 py-8 mx-auto">
    <!-- Page Heading -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📖 Blog Details</h2>
        <a href="#" class="px-4 py-2 text-sm font-semibold text-white transition bg-gray-600 rounded-lg shadow-md hover:bg-gray-700">
            ← Back to Blogs
        </a>
    </div>
    <!-- Blog Details Card -->
    <div class="max-w-2xl p-6 mx-auto bg-white rounded-lg shadow-lg">
        <!-- Banner Image -->
        <div class="mb-6">
            <img src="https://via.placeholder.com/600x300" 
                 alt="Banner Image" class="object-cover w-full rounded-lg shadow-md h-60">
        </div>
        <!-- Title -->
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700">📌 Title:</h3>
            <p class="p-3 text-gray-900 bg-gray-100 rounded-lg shadow-sm">Sample Blog Title</p>
        </div>
        <!-- Description -->
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700">📝 Description:</h3>
            <p class="p-3 text-gray-900 bg-gray-100 rounded-lg shadow-sm">This is a sample description for the blog post. It provides an overview of the content.</p>
        </div>
        <!-- Created At -->
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700">📅 Created At:</h3>
            <p class="p-3 text-gray-900 bg-gray-100 rounded-lg shadow-sm">February 28, 2025, 10:00 AM</p>
        </div>
        <!-- Action Buttons -->
        <div class="flex justify-end mt-6 space-x-4">
            <a href="#" class="px-4 py-2 text-sm font-semibold text-white transition bg-blue-600 rounded-lg shadow-md hover:bg-blue-700">
                ✏️ Edit Blog
            </a>
            <button type="button" class="px-4 py-2 text-sm font-semibold text-white transition bg-red-600 rounded-lg shadow-md hover:bg-red-700">
                🗑 Delete
            </button>
        </div>
    </div>
    </div>
</x-app-layout>