<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Video Uploader</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center px-4">
<main class="w-full max-w-2xl">
    <h1 class="text-4xl font-extrabold text-green-400 text-center mb-10">
        Upload Your Video
    </h1>
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-green-500 text-slate-900
                   text-lg font-bold tracking-wide text-white text-center">
            {{ session('success') }}
        </div>
        @if (session('link'))
            <div class="mt-8 text-center mb-8">
                <a
                    href="{{ session('link') }}"
                    target="_blank"
                    class="inline-flex items-center text-yellow-400 text-lg font-semibold hover:underline"
                >
                    Watch Video
                    <svg class="ml-2 w-5 h-5"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        @endif
    @endif
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-500/10 text-red-400">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form
        action="{{ route('video.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-slate-800 rounded-3xl shadow-2xl p-10 space-y-8"
    >
        @csrf
        <div>
            <label class="block text-sm font-semibold text-slate-300 mb-2">
                Video Title
            </label>
            <input
                type="text"
                name="title"
                required
                placeholder="Enter video title"
                class="w-full rounded-xl bg-slate-900 border border-slate-700
                       text-green px-5 py-3 text-lg
                       focus:outline-none focus:ring-2 focus:ring-green-500"
            >
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-300 mb-3">
                Upload Video
            </label>

            <label
                for="video"
                class="flex flex-col items-center justify-center
                       border-2 border-dashed border-slate-600
                       rounded-2xl p-10
                       cursor-pointer
                       hover:border-green-500 transition relative"
            >
                <svg class="h-16 w-16 text-green-400 mb-4"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4a1 1 0 011-1h8a1 1 0 011 1v12m-5 4v-4m0 0l-3 3m3-3l3 3"/>
                </svg>

                <p class="text-lg text-slate-300 mb-1">
                    Click to upload or drag & drop
                </p>
                <p class="text-sm text-slate-500 mb-2">
                    MP4 only
                </p>
                <input
                    type="file"
                    name="video"
                    id="video"
                    accept="video/mp4"
                    required
                    class="hidden"
                >
                <span id="file-name" class="mt-2 text-green-300 text-sm font-medium"></span>
            </label>
        </div>
        <button
            type="submit"
            class="w-full py-4 rounded-2xl
                   bg-green-500 text-slate-900
                   text-lg font-bold tracking-wide text-white
                   hover:bg-green-400 transition
                   focus:outline-none focus:ring-2 focus:ring-green-500"
        >
            Upload Video
        </button>
    </form>
</main>
<script>
    const fileInput = document.getElementById('video');
    const fileName = document.getElementById('file-name');

    fileInput.addEventListener('change', () => {
        if (fileInput.files.length > 0) {
            fileName.textContent = fileInput.files[0].name;
        } else {
            fileName.textContent = '';
        }
    });
</script>
</body>
</html>
