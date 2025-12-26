@extends('layouts.dashboard')

@section('container')
<!-- Page Header -->
<div class="mb-8">
    <div class="flex items-center space-x-3 mb-2">
        <a href="/dashboard/posts" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Edit Postingan</h1>
    </div>
    <p class="text-gray-600">Perbarui konten artikel Anda</p>
</div>

<!-- Form Card -->
<div class="max-w-4xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
    <form method="post" action="/dashboard/posts/{{ $post->slug }}" class="space-y-6 mb-8" enctype="multipart/form-data">
        @method('put')
        @csrf
        <div>
          <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
              <span class="flex items-center">
                  <svg class="h-4 w-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                  </svg>
                  Judul Postingan
              </span>
          </label>
          <input type="text" class="block w-full px-4 py-3 rounded-xl border @error('title') border-red-400 @else border-gray-300 @enderror focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 hover:bg-white" id="title" name="title" required autofocus value="{{ old('title', $post->title) }}" placeholder="Masukkan judul yang menarik...">
          @error('title')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label for="slug" class="block text-sm font-semibold text-gray-700 mb-2">
              <span class="flex items-center">
                  <svg class="h-4 w-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                  </svg>
                  Slug URL
              </span>
          </label>
          <div class="relative">
              <input type="text" class="block w-full px-4 py-3 rounded-xl border @error('slug') border-red-400 @else border-gray-300 @enderror focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 hover:bg-white" id="slug" name="slug" required value="{{ old('slug', $post->slug) }}" placeholder="slug-url-otomatis">
          @error('slug')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">
              <span class="flex items-center">
                  <svg class="h-4 w-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                  </svg>
                  Kategori
              </span>
          </label>
          <select class="block w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 hover:bg-white" name="category_id" id="category">
            @foreach ($categories as $category)
                @if(old('category_id', $post->category_id) == $category->id)
                    <option value="{{ $category->id }}" selected>{{ $category->name }}</option>
                @else
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endif
            @endforeach
          </select>
        </div>

        <!-- Image Upload -->
        <div>
            <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                <span class="flex items-center">
                    <svg class="h-4 w-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Gambar Postingan
                </span>
            </label>
            @if($post->image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Current image" class="max-h-64 rounded-lg border border-gray-300">
                    <p class="mt-2 text-xs text-gray-500">Gambar saat ini</p>
                </div>
            @endif
            <input type="file" 
                class="block w-full px-4 py-3 rounded-xl border @error('image') border-red-400 @else border-gray-300 @enderror focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 hover:bg-white" 
                id="image" 
                name="image"
                accept="image/*"
                onchange="previewImage()">
            @error('image')
            <p class="mt-2 text-sm text-red-600 flex items-center">
                <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ $message }}
            </p>
            @enderror
            <div id="imagePreview" class="mt-3 hidden">
                <img src="" alt="Preview" class="max-h-64 rounded-lg border border-gray-300">
            </div>
            <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, GIF. Maksimal 2MB. Biarkan kosong jika tidak ingin mengubah gambar</p>
        </div>

        <div>
          <label for="body" class="block text-sm font-semibold text-gray-700 mb-2">
              <span class="flex items-center">
                  <svg class="h-4 w-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                  Isi Postingan
              </span>
          </label>
          @error('body')
            <p class="mb-2 text-sm text-red-600">{{ $message }}</p>
          @enderror
          <input id="body" type="hidden" name="body" value="{{ old('body', $post->body) }}">
          <div class="rounded-xl overflow-hidden border border-gray-300 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent transition-all">
              <trix-editor input="body" class="trix-content min-h-[400px] prose max-w-none"></trix-editor>
          </div>
          <p class="mt-2 text-xs text-gray-500">Perbarui konten artikel Anda dengan format yang menarik</p>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
            <a href="/dashboard/posts" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Batal
            </a>
            <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Perbarui Postingan
            </button>
        </div>
    </form>
</div>
</div>

<script>
    const title = document.querySelector('#title');
    const slug = document.querySelector('#slug');

    title.addEventListener('change', function() {
        fetch('/dashboard/posts/checkSlug?title=' + title.value)
            .then(response => response.json())
            .then(data => slug.value = data.slug)
    });

    document.addEventListener('trix-file-accept', function(e) {
        e.preventDefault();
    })

    function previewImage() {
        const image = document.querySelector('#image');
        const preview = document.querySelector('#imagePreview');
        const imgPreview = preview.querySelector('img');

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
            preview.classList.remove('hidden');
        }
    }
</script>
@endsection