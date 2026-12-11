@extends('frontend.layouts.app')

@php
    // Handle both Eloquent model (with array cast) or raw array/JSON
    $data = is_array($blog) ? $blog : $blog->toArray();

    $image = !empty($data['image'])
        ? asset($data['image'])
        : (!empty($data['featured_image']) ? asset($data['featured_image']) : asset('images/default-blog.jpg'));

    $authorImage = !empty($data['author_image'])
        ? asset($data['author_image'])
        : asset('images/default-avatar.png');

    $sections = $data['content'] ?? [];
    $tocItems = collect($sections)->filter(fn($sec) => ($sec['show_in_toc'] ?? false) === true);
@endphp

@section('content')
<section class="py-12 bg-neutral-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            {{-- Main Blog Content --}}
            <div class="lg:col-span-8">
                <article class="bg-white rounded-2xl shadow-sm border border-neutral-200/80 overflow-hidden">

                    {{-- Featured Image --}}
                    <div class="relative">
                        <img
                            src="{{ $image }}"
                            alt="{{ $data['title'] ?? 'Blog Image' }}"
                            class="w-full h-64 md:h-96 object-cover"
                        >
                        @if(!empty($data['category']))
                            <span class="absolute top-4 left-4 bg-brand-600 text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow">
                                {{ $data['category'] }}
                            </span>
                        @endif
                    </div>

                    <div class="p-5 md:p-8 lg:p-10">

                        {{-- Qualification Badge & Meta Info --}}
                        <div class="flex flex-wrap items-center gap-3 md:gap-5 text-xs sm:text-sm text-neutral-500 mb-5 pb-5 border-b border-neutral-100">
                            {{-- Author --}}
                            <div class="flex items-center gap-2">
                                <img
                                    src="{{ $authorImage }}"
                                    alt="{{ $data['author_name'] ?? 'Admin' }}"
                                    class="w-7 h-7 rounded-full object-cover border border-neutral-200"
                                >
                                <span class="font-medium text-neutral-800">
                                    {{ $data['author_name'] ?? 'Admin' }}
                                </span>
                            </div>

                            <span>&bull;</span>

                            {{-- Created At --}}
                            @if(!empty($data['created_at']))
                                <span>
                                    {{ \Carbon\Carbon::parse($data['created_at'])->format('d M, Y') }}
                                </span>
                            @endif

                            {{-- Reading Time --}}
                            @if(!empty($data['reading_time_minutes']))
                                <span>&bull;</span>
                                <span>{{ $data['reading_time_minutes'] }} min read</span>
                            @endif

                            {{-- Qualification Code --}}
                            @if(!empty($data['qualification_code']))
                                <span class="ml-auto bg-neutral-100 text-neutral-700 font-mono text-xs font-semibold px-2.5 py-1 rounded-md border border-neutral-200">
                                    Code: {{ $data['qualification_code'] }}
                                </span>
                            @endif
                        </div>

                        {{-- Title --}}
                        <h1 class="text-2xl md:text-4xl font-bold text-neutral-900 leading-tight mb-4">
                            {{ $data['title'] ?? '' }}
                        </h1>

                        {{-- Short Description --}}
                        @if(!empty($data['sort_description'] ?? $data['short_description']))
                            <p class="text-base md:text-lg text-neutral-600 mb-8 leading-relaxed bg-neutral-50 p-4 rounded-xl border-l-4 border-brand-600">
                                {{ $data['sort_description'] ?? $data['short_description'] }}
                            </p>
                        @endif

                        {{-- Dynamic Content Sections --}}
                        <div class="space-y-10 text-neutral-700 leading-relaxed">
                            @foreach($sections as $section)
                                <div id="{{ $section['id'] ?? '' }}" class="scroll-mt-28 blog-section">

                                    {{-- Section Heading --}}
                                    @if(!empty($section['heading']))
                                        <h2 class="text-xl md:text-2xl font-bold text-neutral-900 mb-4">
                                            {{ $section['heading'] }}
                                        </h2>
                                    @endif

                                    {{-- Section Blocks --}}
                                    <div class="space-y-4">
                                        @foreach(($section['content'] ?? []) as $block)
                                            @switch($block['type'] ?? '')

                                                {{-- Paragraph --}}
                                                @case('paragraph')
                                                    <p class="text-neutral-700 leading-7">
                                                        {{ $block['text'] ?? '' }}
                                                    </p>
                                                    @break

                                                {{-- Sub-heading --}}
                                                @case('heading')
                                                    @if(($block['level'] ?? 3) == 3)
                                                        <h3 class="text-lg md:text-xl font-semibold text-neutral-900 pt-2">
                                                            {{ $block['text'] ?? '' }}
                                                        </h3>
                                                    @else
                                                        <h4 class="text-base md:text-lg font-semibold text-neutral-900 pt-1">
                                                            {{ $block['text'] ?? '' }}
                                                        </h4>
                                                    @endif
                                                    @break

                                                {{-- List (Bullet / Number) --}}
                                                @case('list')
                                                    @if(($block['style'] ?? 'bullet') === 'number')
                                                        <ol class="list-decimal pl-6 space-y-2 text-neutral-700">
                                                            @foreach(($block['items'] ?? []) as $item)
                                                                <li class="pl-1">{{ $item }}</li>
                                                            @endforeach
                                                        </ol>
                                                    @else
                                                        <ul class="list-disc pl-6 space-y-2 text-neutral-700">
                                                            @foreach(($block['items'] ?? []) as $item)
                                                                <li class="pl-1">{{ $item }}</li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                    @break

                                                {{-- Inline Image --}}
                                                @case('image')
                                                    <figure class="my-6">
                                                        <img
                                                            src="{{ asset($block['src'] ?? '') }}"
                                                            alt="{{ $block['alt'] ?? '' }}"
                                                            class="w-full rounded-xl border border-neutral-200 object-cover max-h-96"
                                                        >
                                                        @if(!empty($block['caption']))
                                                            <figcaption class="text-center text-xs sm:text-sm text-neutral-500 mt-2.5 italic">
                                                                {{ $block['caption'] }}
                                                            </figcaption>
                                                        @endif
                                                    </figure>
                                                    @break

                                                {{-- Callout Box --}}
                                                @case('callout')
                                                    @php
                                                        $isSuccess = ($block['style'] ?? 'info') === 'success';
                                                        $boxClasses = $isSuccess
                                                            ? 'bg-emerald-50 border-emerald-500 text-emerald-900'
                                                            : 'bg-brand-50 border-brand-500 text-brand-900';
                                                        $titleClasses = $isSuccess ? 'text-emerald-800' : 'text-brand-800';
                                                    @endphp
                                                    <div class="p-4 md:p-5 rounded-xl border-l-4 {{ $boxClasses }}">
                                                        @if(!empty($block['title']))
                                                            <h4 class="font-bold text-sm md:text-base mb-1 {{ $titleClasses }}">
                                                                {{ $block['title'] }}
                                                            </h4>
                                                        @endif
                                                        <p class="text-sm md:text-base opacity-90">
                                                            {{ $block['text'] ?? '' }}
                                                        </p>
                                                    </div>
                                                    @break

                                                {{-- Blockquote --}}
                                                @case('quote')
                                                    <blockquote class="my-6 p-5 bg-neutral-50 rounded-xl border-l-4 border-neutral-800 italic text-neutral-800 text-base md:text-lg">
                                                        &ldquo;{{ $block['text'] ?? '' }}&rdquo;
                                                    </blockquote>
                                                    @break

                                            @endswitch
                                        @endforeach
                                    </div>

                                </div>
                            @endforeach
                        </div>

                        {{-- Tags --}}
                        @if(!empty($data['tags']))
                            <div class="mt-10 pt-6 border-t border-neutral-200">
                                <span class="text-xs font-semibold uppercase tracking-wider text-neutral-400 block mb-3">
                                    Tags
                                </span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($data['tags'] as $tag)
                                        <span class="px-3 py-1 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 text-xs font-medium rounded-full transition">
                                            #{{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>
                </article>
            </div>

            {{-- Right Sidebar: Table of Contents Tab Menu --}}
            <div class="lg:col-span-4">
                <div class="sticky top-34">
                    @if($tocItems->isNotEmpty())
                        <div class="bg-white border border-neutral-200/80 rounded-2xl shadow-sm p-5">
                            <h3 class="text-lg font-bold text-neutral-900 mb-4 pb-3 border-b border-neutral-100 flex items-center gap-2">
                                <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                                Table of Contents
                            </h3>

                            <nav aria-label="Table of Contents" id="toc-menu" class="flex flex-col space-y-1">
                                @foreach($tocItems as $index => $item)
                                    <a
                                        href="#{{ $item['id'] }}"
                                        data-target="{{ $item['id'] }}"
                                        class="toc-link block px-3.5 py-2.5 text-sm font-medium rounded-lg border-l-2 transition-all duration-150
                                               {{ $loop->first
                                                    ? 'border-brand-600 bg-brand-50/70 text-brand-700 font-semibold'
                                                    : 'border-transparent text-neutral-600 hover:text-neutral-900 hover:bg-neutral-50' }}"
                                    >
                                        {{ $item['heading'] }}
                                    </a>
                                @endforeach
                            </nav>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>
</section>

{{-- Smooth Scroll & Active TOC Tab Highlight Script --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tocLinks = document.querySelectorAll('.toc-link');
    const sections = document.querySelectorAll('.blog-section');

    if (!tocLinks.length || !sections.length) return;

    const activeClasses = ['border-brand-600', 'bg-brand-50/70', 'text-brand-700', 'font-semibold'];
    const inactiveClasses = ['border-transparent', 'text-neutral-600', 'hover:text-neutral-900', 'hover:bg-neutral-50'];

    function setActiveTab(id) {
        tocLinks.forEach(link => {
            if (link.dataset.target === id) {
                link.classList.remove(...inactiveClasses);
                link.classList.add(...activeClasses);
            } else {
                link.classList.remove(...activeClasses);
                link.classList.add(...inactiveClasses);
            }
        });
    }

    // Smooth scroll on click
    tocLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = link.dataset.target;
            const targetEl = document.getElementById(targetId);
            if (targetEl) {
                targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                setActiveTab(targetId);
                history.replaceState(null, null, `#${targetId}`);
            }
        });
    });

    // Update active tab on scroll using IntersectionObserver
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                setActiveTab(entry.target.id);
            }
        });
    }, {
        rootMargin: '-15% 0px -70% 0px',
        threshold: 0
    });

    sections.forEach(section => observer.observe(section));
});
</script>
@endsection
