<x-app-layout>
    <div class="container px-4 mx-auto">
        <!-- Create Blog Button -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">📜 Blog Posts</h2>
            <a href="{{ route('blog.create') }}" class="px-4 py-2 text-sm font-semibold text-white transition bg-blue-600 rounded-lg shadow-md hover:bg-blue-700">
                ➕ Create New Blog
            </a>
        </div>
        <!-- Blog Table -->
        <div class="overflow-hidden bg-white rounded-lg shadow-lg">
            <table class="w-full border-collapse">
                <thead class="text-sm text-gray-700 uppercase bg-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Title</th>
                        <th class="px-4 py-3 text-left">Description</th>
                        <th class="px-4 py-3 text-left">Created At</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr class="transition hover:bg-gray-100">
                        <td class="px-4 py-3">1</td>
                        <td class="px-4 py-3 font-semibold text-gray-900">Sample Blog Title</td>
                        <td class="px-4 py-3 text-gray-700">This is a short description of the blog...</td>
                        <td class="px-4 py-3 text-gray-600">01 Mar, 2025</td>
                        <td class="flex justify-center px-4 py-3 space-x-2">
                            <a href="#" class="px-3 py-1 text-xs font-semibold text-white transition bg-blue-500 rounded shadow-md hover:bg-blue-600">
                                👁 View
                            </a>
                            <a href="#" class="px-3 py-1 text-xs font-semibold text-white transition bg-yellow-500 rounded shadow-md hover:bg-yellow-600">
                                ✏️ Edit
                            </a>
                            <button onclick="return confirm('Are you sure you want to delete this blog?')" 
                                    class="px-3 py-1 text-xs font-semibold text-white transition bg-red-500 rounded shadow-md hover:bg-red-600">
                                🗑 Delete
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="flex justify-center mt-6">
            <button class="px-4 py-2 text-gray-700 bg-gray-300 rounded-lg">Previous</button>
            <button class="px-4 py-2 ml-2 text-gray-700 bg-gray-300 rounded-lg">Next</button>
        </div>
    </div>
</x-app-layout>