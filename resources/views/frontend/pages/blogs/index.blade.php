@extends('frontend.layouts.app')

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp
@php
    // Dummy Categories
    $categories = collect([
        (object) ['name' => 'Laravel', 'slug' => 'laravel'],
        (object) ['name' => 'Tailwind CSS', 'slug' => 'tailwind-css'],
        (object) ['name' => 'Architecture', 'slug' => 'architecture'],
        (object) ['name' => 'DevOps', 'slug' => 'devops'],
        (object) ['name' => 'Performance', 'slug' => 'performance'],
    ]);

    // Dummy Featured Post
    $featuredPost = (object) [
        'title' => 'Scaling Laravel Queues to Handle 10 Million Jobs Daily Without Breaking a Sweat',
        'slug' => 'scaling-laravel-queues-10-million-jobs',
        'excerpt' =>
            'A deep dive into Redis horizon configurations, memory leak prevention, database deadlock mitigation, and zero-downtime worker deployments in high-throughput production environments.',
        'featured_image_url' =>
            'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1400&q=80',
        'read_time' => 8,
        'published_at' => now()->subDays(2),
        'category' => (object) ['name' => 'Architecture', 'slug' => 'architecture'],
        'author' => (object) [
            'name' => 'Tariq Rahman',
            'avatar_url' =>
                'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
        ],
    ];

    // Dummy Standard Posts Collection
    $allPosts = collect([
        (object) [
            'title' => 'Mastering Blade Components & Slots for Maintainable Design Systems',
            'slug' => 'mastering-blade-components-slots',
            'excerpt' =>
                'Stop repeating complex Tailwind utility strings across your views. Learn how to encapsulate UI patterns into clean, reusable anonymous and class-based Blade components.',
            'featured_image_url' =>
                'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80',
            'read_time' => 6,
            'published_at' => now()->subDays(4),
            'category' => (object) ['name' => 'Laravel', 'slug' => 'laravel'],
            'author' => (object) [
                'name' => 'Sarah Jenkins',
                'avatar_url' =>
                    'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
            ],
        ],
        (object) [
            'title' => 'Eliminating N+1 Queries: Advanced Eloquent Eager Loading Patterns',
            'slug' => 'eliminating-n-plus-1-queries-eloquent',
            'excerpt' =>
                'Even experienced developers fall into hidden N+1 traps with polymorphic relationships and nested accessors. Here is how to audit and lock down your database queries.',
            'featured_image_url' =>
                'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
            'read_time' => 7,
            'published_at' => now()->subDays(7),
            'category' => (object) ['name' => 'Performance', 'slug' => 'performance'],
            'author' => (object) [
                'name' => 'David Chen',
                'avatar_url' =>
                    'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
            ],
        ],
        (object) [
            'title' => 'Structuring Tailwind CSS v4 Themes for Multi-Tenant SaaS Applications',
            'slug' => 'tailwind-css-multi-tenant-themes',
            'excerpt' =>
                'Allow enterprise customers to customize brand colors, fonts, and border radii dynamically at runtime using CSS variables seamlessly mapped to Tailwind utilities.',
            'featured_image_url' =>
                'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80',
            'read_time' => 5,
            'published_at' => now()->subDays(11),
            'category' => (object) ['name' => 'Tailwind CSS', 'slug' => 'tailwind-css'],
            'author' => (object) [
                'name' => 'Elena Rostova',
                'avatar_url' =>
                    'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
            ],
        ],
    ]);

    // Simulate filtering on the dummy collection so search & category pills actually work!
    $posts = $allPosts
        ->when(request('category'), fn($col) => $col->filter(fn($p) => $p->category->slug === request('category')))
        ->when(
            request('search'),
            fn($col) => $col->filter(
                fn($p) => str_contains(strtolower($p->title . ' ' . $p->excerpt), strtolower(request('search'))),
            ),
        );
@endphp

@section('content')
<section class="py-8 md:py-12">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">

            {{-- Blog Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse ($blogs as $blog)
                    @php
                        $image = $blog->featured_image
                            ? asset($blog->featured_image)
                            : asset('images/default-blog.jpg');
                    @endphp
                    <a href="{{ route('blog-details', $blog->slug) }}">
                        <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
                            <img class="w-full h-56 object-cover" src="{{ $image }}" alt="{{ $blog->title }}" />

                            {{-- Blog Content --}}
                            <div class="p-5">

                                <p class="text-sm text-neutral-500 mb-2">
                                    By {{ $blog->author?->name ?? 'Admin' }}
                                </p>

                                <h2 class="text-xl font-semibold text-neutral-900 mb-3 line-clamp-1">
                                    {{ $blog->title }}
                                </h2>

                                <p class="text-neutral-600 mb-4 text-sm md:text-base line-clamp-3">
                                    {{ Str::limit($blog->short_description, 120) }}
                                </p>

                            </div>
                        </div>
                    </a>

                @empty
                    <div class="col-span-full text-center py-10">
                        <p class="text-neutral-500">No blogs found.</p>
                    </div>
                @endforelse

            </div>

            {{-- Pagination --}}
            @if ($blogs instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="mt-10">
                    {{ $blogs->links() }}
                </div>
            @endif

        </div>
    </section>
    <section class="py-8 md:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <article
                class="mb-4 sm:mb-8 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 hover:shadow-md transition-shadow duration-300">
                <div class="lg:col-span-7 relative aspect-video lg:aspect-auto">
                    <a href="#{{ $featuredPost->slug }}" class="block h-full">
                        <img src="{{ $featuredPost->featured_image_url }}" alt="{{ $featuredPost->title }}"
                            class="w-full h-full object-cover">
                    </a>
                </div>
                <div class="lg:col-span-5 p-6 sm:p-8 lg:p-10 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 text-xs font-medium">
                            <span class="px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700">
                                {{ $featuredPost->category->name }}
                            </span>
                            <span class="text-slate-500">{{ $featuredPost->read_time }} min read</span>
                        </div>

                        <h2 class="mt-4 text-2xl sm:text-3xl font-bold text-slate-900 leading-snug">
                            <a href="#{{ $featuredPost->slug }}" class="hover:text-indigo-600 transition-colors">
                                {{ $featuredPost->title }}
                            </a>
                        </h2>

                        <p class="mt-3 text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $featuredPost->excerpt }}
                        </p>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img src="{{ $featuredPost->author->avatar_url }}" alt="{{ $featuredPost->author->name }}"
                                class="h-10 w-10 rounded-full object-cover ring-2 ring-slate-100">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $featuredPost->author->name }}</p>
                                <time datetime="{{ $featuredPost->published_at->toDateString() }}"
                                    class="text-xs text-slate-500">
                                    {{ $featuredPost->published_at->format('M d, Y') }}
                                </time>
                            </div>
                        </div>
                        <a href="#{{ $featuredPost->slug }}"
                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-500 inline-flex items-center gap-1">
                            Read
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </article>

            {{-- Standard Post Grid --}}
            @if ($posts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach ($posts as $post)
                        <article
                            class="group bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                            <div>
                                {{-- Thumbnail --}}
                                <a href="#{{ $post->slug }}"
                                    class="block relative aspect-[16/10] overflow-hidden bg-slate-100">
                                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>

                                {{-- Card Body --}}
                                <div class="p-6">
                                    <div class="flex items-center justify-between text-xs font-medium">
                                        <a href="{{ request()->fullUrlWithQuery(['category' => $post->category->slug]) }}"
                                            class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 hover:bg-indigo-50 hover:text-indigo-700 transition">
                                            {{ $post->category->name }}
                                        </a>
                                        <span class="text-slate-400">{{ $post->read_time }} min read</span>
                                    </div>

                                    <h3 class="mt-3 text-xl font-bold text-slate-900 line-clamp-2 leading-snug">
                                        <a href="#{{ $post->slug }}" class="hover:text-indigo-600 transition-colors">
                                            {{ $post->title }}
                                        </a>
                                    </h3>

                                    <p class="mt-2.5 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                        {{ $post->excerpt }}
                                    </p>
                                </div>
                            </div>

                            {{-- Card Footer --}}
                            <div class="px-6 pb-6 pt-4 border-t border-slate-100 flex items-center gap-3">
                                <img src="{{ $post->author->avatar_url }}" alt="{{ $post->author->name }}" loading="lazy"
                                    class="h-8 w-8 rounded-full object-cover">
                                <div class="text-xs">
                                    <p class="font-semibold text-slate-900">{{ $post->author->name }}</p>
                                    <time datetime="{{ $post->published_at->toDateString() }}" class="text-slate-500">
                                        {{ $post->published_at->format('M d, Y') }}
                                    </time>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="text-center py-20 bg-white rounded-2xl border border-slate-200/80">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">No articles found</h3>
                    <p class="mt-1 text-sm text-slate-500">We couldn't find any posts matching
                        "{{ request('search') ?? request('category') }}".</p>
                    <a href="{{ url()->current() }}"
                        class="mt-6 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                        Clear filters
                    </a>
                </div>
            @endif

        </div>
    </section>
@endsection
