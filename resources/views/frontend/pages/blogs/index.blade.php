@extends('frontend.layouts.app')

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp
{{-- @php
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
@endphp --}}

@section('content')

<section class="py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Featured Blog --}}
        @if ($featuredPost)
            <article
                class="mb-4 sm:mb-8 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 hover:shadow-md transition-shadow duration-300">

                {{-- Featured Image --}}
                <div class="lg:col-span-7 relative aspect-video lg:aspect-auto">
                    <a href="{{ route('blog-details', ['slug' => $featuredPost['slug']]) }}" class="block h-full">
                        <img
                            src="{{ asset($featuredPost['image']) }}"
                            alt="{{ $featuredPost['title'] }}"
                            class="w-full h-full object-cover"
                        >
                    </a>
                </div>

                {{-- Featured Content --}}
                <div class="lg:col-span-5 p-6 sm:p-8 lg:p-10 flex flex-col justify-between">

                    <div>
                        {{-- Category & Reading Time --}}
                        <div class="flex flex-wrap items-center gap-3 text-xs font-medium">

                            <span class="px-2.5 py-1 rounded-md bg-brand-50 text-brand-700">
                                {{ $featuredPost['category'] }}
                            </span>

                            <span class="text-slate-500">
                                {{ $featuredPost['reading_time_minutes'] }} min read
                            </span>

                            @if (!empty($featuredPost['qualification_code']))
                                <span class="text-slate-500">
                                    {{ $featuredPost['qualification_code'] }}
                                </span>
                            @endif

                        </div>

                        {{-- Title --}}
                        <h2 class="mt-4 text-2xl sm:text-3xl font-bold text-slate-900 leading-snug">
                            <a href="{{ route('blog-details', ['slug' => $featuredPost['slug']]) }}"
                                class="hover:text-brand-600 transition-colors">
                                {{ $featuredPost['title'] }}
                            </a>
                        </h2>

                        {{-- Description --}}
                        <p class="mt-3 text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $featuredPost['sort_description'] }}
                        </p>

                        {{-- Tags --}}
                        @if (!empty($featuredPost['tags']))
                            <div class="flex flex-wrap gap-2 mt-5">
                                @foreach (array_slice($featuredPost['tags'], 0, 3) as $tag)
                                    <span class="text-xs text-slate-500 bg-slate-50 border border-slate-200 rounded-full px-3 py-1">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Featured Footer --}}
                    <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between gap-3">

                        <div class="flex items-center gap-3 min-w-0">

                            <img
                                src="{{ asset($featuredPost['author_image']) }}"
                                alt="{{ $featuredPost['author_name'] }}"
                                class="h-10 w-10 rounded-full object-cover ring-2 ring-slate-100"
                            >

                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">
                                    {{ $featuredPost['author_name'] }}
                                </p>

                                <time
                                    datetime="{{ \Carbon\Carbon::parse($featuredPost['created_at'])->toDateString() }}"
                                    class="text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($featuredPost['created_at'])->format('M d, Y') }}
                                </time>
                            </div>

                        </div>

                        <a href="{{ route('blog-details', ['slug' => $featuredPost['slug']]) }}"
                            class="shrink-0 text-sm font-semibold text-brand-600 hover:text-brand-500 inline-flex items-center gap-1">

                            Read
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                    </div>
                </div>
            </article>
        @endif


        {{-- Standard Blog Grid --}}
        @if ($posts->isNotEmpty())

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">

                @foreach ($posts as $post)

                    <article
                        class="group bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">

                        <div>

                            {{-- Thumbnail --}}
                            <a href="{{ route('blog-details', ['slug' => $post['slug']]) }}"
                                class="block relative aspect-[16/10] overflow-hidden bg-slate-100">

                                <img
                                    src="{{ asset($post['image']) }}"
                                    alt="{{ $post['title'] }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >

                            </a>

                            {{-- Card Body --}}
                            <div class="p-6">

                                {{-- Category & Reading Time --}}
                                <div class="flex items-center justify-between gap-2 text-xs font-medium">

                                    <a href="{{ request()->fullUrlWithQuery(['category' => $post['category']]) }}"
                                        class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 hover:bg-brand-50 hover:text-brand-700 transition">

                                        {{ $post['category'] }}

                                    </a>

                                    <span class="text-slate-400 shrink-0">
                                        {{ $post['reading_time_minutes'] }} min read
                                    </span>

                                </div>

                                {{-- Title --}}
                                <h3 class="mt-3 text-xl font-bold text-slate-900 line-clamp-2 leading-snug">

                                    <a href="{{ route('blog-details', ['slug' => $post['slug']]) }}"
                                        class="hover:text-brand-600 transition-colors">

                                        {{ $post['title'] }}

                                    </a>

                                </h3>

                                {{-- Description --}}
                                <p class="mt-2.5 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $post['sort_description'] }}
                                </p>

                            </div>
                        </div>


                        {{-- Card Footer --}}
                        <div class="px-6 pb-6 pt-4 border-t border-slate-100 flex items-center gap-3">

                            <img
                                src="{{ asset($post['author_image']) }}"
                                alt="{{ $post['author_name'] }}"
                                loading="lazy"
                                class="h-8 w-8 rounded-full object-cover"
                            >

                            <div class="text-xs">

                                <p class="font-semibold text-slate-900">
                                    {{ $post['author_name'] }}
                                </p>

                                <time
                                    datetime="{{ \Carbon\Carbon::parse($post['created_at'])->toDateString() }}"
                                    class="text-slate-500">

                                    {{ \Carbon\Carbon::parse($post['created_at'])->format('M d, Y') }}

                                </time>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            {{-- Empty State --}}
            <div class="text-center py-20 bg-white rounded-2xl border border-slate-200/80">

                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />

                </svg>

                <h3 class="mt-4 text-lg font-semibold text-slate-900">
                    No articles found
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    We couldn't find any posts matching
                    "{{ request('search') ?? request('category') }}".
                </p>

                <a href="{{ url()->current() }}"
                    class="mt-6 inline-flex items-center px-4 py-2 bg-brand-600 text-white text-sm font-medium rounded-lg hover:bg-brand-700 transition">

                    Clear filters

                </a>

            </div>

        @endif

    </div>
</section>

@endsection
