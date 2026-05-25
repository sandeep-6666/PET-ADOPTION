@extends('layouts.frontend')

@section('title', 'Pet Care Blog')

@section('content')
<section class="py-12 sm:py-16">
    <div class="container-shell">
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Pet Care Resources</h1>
            <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">
                Expert tips and practical guides to help your pets live happy, healthy lives.
            </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($blogs as $blog)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    @if($blog->image_path)
                        <div>
                            <img class="h-52 w-full object-cover" src="{{ asset('storage/' . $blog->image_path) }}" alt="{{ $blog->title }}">
                        </div>
                    @endif
                    <div class="flex h-full flex-col justify-between p-6">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-orange-600">
                                Guide
                            </p>
                            <a href="{{ route('blogs.show', $blog) }}" class="block mt-2">
                                <p class="text-xl font-semibold text-slate-900">{{ $blog->title }}</p>
                                <p class="mt-3 text-sm leading-6 text-slate-600 line-clamp-3">{{ Str::limit($blog->content, 150) }}</p>
                            </a>
                        </div>
                        <div class="mt-6 flex items-center">
                            <div class="flex-shrink-0">
                                <span class="sr-only">{{ $blog->admin->name }}</span>
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100">
                                    <span class="font-bold text-slate-600">{{ substr($blog->admin->name, 0, 1) }}</span>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-slate-900">
                                    {{ $blog->admin->name }}
                                </p>
                                <div class="flex space-x-1 text-sm text-slate-500">
                                    <time datetime="{{ $blog->created_at->format('Y-m-d') }}">
                                        {{ $blog->created_at->format('M d, Y') }}
                                    </time>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <x-frontend.empty-state title="No articles found yet" description="We are preparing fresh pet-care content. Please check back soon." />
            @endforelse
        </div>
        
        <div class="mt-10">
            {{ $blogs->links() }}
        </div>
    </div>
</section>
@endsection
