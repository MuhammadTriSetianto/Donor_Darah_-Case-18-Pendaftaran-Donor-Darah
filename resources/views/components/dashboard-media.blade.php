{{-- File: resources/views/components/dashboard-media.blade.php | Fungsi: Media dashboard bersama semua role. --}}
@php($mediaItems = \App\Models\DashboardMedia::latest('id')->limit(6)->get())
@if ($mediaItems->isNotEmpty())
<section class="my-6 space-y-4" aria-label="Informasi dan edukasi">
    <h2 class="text-xl font-bold">Informasi dan edukasi</h2>
    <div class="grid gap-5 md:grid-cols-2">
        @foreach ($mediaItems as $media)
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                @if ($media->image_path)
                    <img src="{{ route('dashboard-media.image', $media) }}" alt="{{ $media->title }}" class="aspect-video w-full object-contain" loading="lazy">
                @else
                    <iframe src="https://www.youtube-nocookie.com/embed/{{ $media->youtube_id }}" title="{{ $media->title }}" class="aspect-video w-full border-0" loading="lazy" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    <a class="m-4 inline-block text-primary underline" href="https://www.youtube.com/watch?v={{ $media->youtube_id }}" target="_blank" rel="noopener noreferrer">Tonton di YouTube</a>
                @endif
                <h3 class="p-4 font-semibold">{{ $media->title }}</h3>
            </article>
        @endforeach
    </div>
</section>
@endif
