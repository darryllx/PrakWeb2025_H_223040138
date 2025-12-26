@extends('layouts.dashboard')

@section('container')
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Kategori Postingan</h1>
        <p class="text-gray-600">Kelola kategori untuk mengorganisir konten</p>
    </div>
    <a href="/dashboard/categories/create" class="mt-4 md:mt-0 inline-flex items-center px-5 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Buat Kategori Baru
    </a>
</div>

<!-- Success Alert -->
@if(session()->has('success'))
<div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-lg shadow-sm mb-6 flex items-center max-w-3xl" role="alert">
    <svg class="h-5 w-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
    </svg>
    <span class="font-medium">{{ session('success') }}</span>
</div>
@endif

<!-- Categories Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    @foreach ($categories as $category)
    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-300 p-6 border border-gray-100 group">
        <div class="flex items-start justify-between mb-4">
            <div class="h-12 w-12 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg group-hover:scale-110 transition-transform duration-300">
                {{ strtoupper(substr($category->name, 0, 1)) }}
            </div>
            <div class="flex space-x-2">
                <a href="/dashboard/categories/{{ $category->slug }}/edit" class="p-2 rounded-lg text-amber-600 bg-amber-50 hover:bg-amber-100 transition-colors" title="Edit">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </a>
                <button onclick="openDeleteModal('{{ $category->slug }}', '{{ $category->name }}')" class="p-2 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 transition-colors" title="Hapus">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $category->name }}</h3>
        <p class="text-sm text-gray-500 mb-4">
            <span class="inline-flex items-center">
                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                </svg>
                /{{ $category->slug }}
            </span>
        </p>
        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <span class="text-sm text-gray-600">
                <span class="font-semibold text-blue-600">{{ $category->posts->count() }}</span> Postingan
            </span>
            <a href="/posts?category={{ $category->slug }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center group">
                Lihat Post
                <svg class="h-4 w-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
    @endforeach
</div>

<!-- Statistics Card -->
<div class="bg-blue-50 rounded-xl p-6 border border-blue-100 max-w-3xl">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <div class="h-12 w-12 bg-blue-600 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
        </div>
        <div class="ml-4 flex-1">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Statistik Kategori</h3>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <p class="text-2xl font-bold text-blue-600">{{ $categories->count() }}</p>
                    <p class="text-sm text-gray-600">Total Kategori</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-indigo-600">{{ \App\Models\Post::count() }}</p>
                    <p class="text-sm text-gray-600">Total Postingan</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-purple-600">{{ $categories->count() > 0 ? number_format(\App\Models\Post::count() / $categories->count(), 1) : 0 }}</p>
                    <p class="text-sm text-gray-600">Rata-rata Post</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-6 transform transition-all">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Hapus Kategori?</h3>
            <p class="text-sm text-gray-600 mb-6">Apakah Anda yakin ingin menghapus kategori "<strong id="categoryName"></strong>"? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex space-x-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition-colors">
                    Batal
                </button>
                <form id="deleteForm" action="" method="post" class="flex-1">
                    @method('delete')
                    @csrf
                    <button type="submit" class="w-full px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-colors">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(slug, name) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        const categoryName = document.getElementById('categoryName');
        
        form.action = `/dashboard/categories/${slug}`;
        categoryName.textContent = name;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection