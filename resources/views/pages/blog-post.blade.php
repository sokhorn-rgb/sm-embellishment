@extends('layouts.app')

@section('content')

{{-- Breadcrumb Header --}}
<section class="bg-[#faf6f0] dark:bg-[#14100c] border-b border-stone-200/60 dark:border-stone-800/80 py-12 transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <p class="text-xs font-sans tracking-widest text-[#9b7529] dark:text-[#d4af37] uppercase">
            <a href="{{ route('home') }}" class="hover:text-[#b38728] transition-colors">ទំព័រដើម</a>
            <span class="mx-2">/</span>
            <a href="{{ route('blog') }}" class="hover:text-[#b38728] transition-colors">អត្ថបទ</a>
            <span class="mx-2">/</span>
            <span class="text-stone-700 dark:text-stone-300 font-semibold">{{ $post->title }}</span>
        </p>

        @if($post->category)
            <span class="text-[10px] font-sans font-semibold uppercase tracking-wider text-[#b38728] dark:text-[#d4af37] bg-[#b38728]/10 px-3 py-0.5 rounded-sm border border-[#b38728]/20 inline-block">
                {{ $post->category->name }}
            </span>
        @endif

        <h1 class="text-2xl sm:text-3xl md:text-4xl font-serif text-[#241e17] dark:text-stone-100 leading-snug tracking-tight">
            {{ $post->title }}
        </h1>

        <div class="flex items-center gap-3 pt-4 border-t border-stone-200 dark:border-stone-800 text-xs font-sans text-stone-500 dark:text-stone-400">
            <span>{{ $post->author->name ?? 'អ្នករចនាម៉ូដ SM' }}</span>
            <span>•</span>
            <span>{{ $post->published_at ? $post->published_at->format('d/m/Y') : $post->created_at->format('d/m/Y') }}</span>
            <span>•</span>
            <span>ទស្សនា {{ $post->view_count }} ដង</span>
        </div>
    </div>
</section>

{{-- Article Body --}}
<article class="py-16 md:py-20 bg-white dark:bg-[#0c0a08] transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Feature Image --}}
        @if($post->thumbnail)
            <div class="rounded-sm overflow-hidden shadow-md border border-stone-200 dark:border-stone-800 mb-12 aspect-[16/9] max-h-[500px] bg-stone-100 dark:bg-stone-900">
                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        @if($post->excerpt)
            <p class="text-base sm:text-lg text-stone-800 dark:text-stone-200 font-serif leading-relaxed mb-10 pb-8 border-b border-stone-200 dark:border-stone-800 italic">
                {{ $post->excerpt }}
            </p>
        @endif

        <div class="text-xs sm:text-sm text-stone-700 dark:text-stone-300 font-sans leading-relaxed space-y-6">
            {!! nl2br(e($post->content)) !!}
        </div>

        {{-- Tags --}}
        @php
            $tags = is_array($post->tags) ? $post->tags : (json_decode($post->tags, true) ?? []);
        @endphp
        @if(!empty($tags))
        <div class="mt-12 pt-8 border-t border-stone-200 dark:border-stone-800 flex flex-wrap gap-2 items-center">
            <span class="text-xs font-sans font-bold text-stone-400 dark:text-stone-500 mr-2">ស្លាកពាក្យគន្លឹះ:</span>
            @foreach($tags as $tag)
                <span class="text-xs bg-[#faf6f0] dark:bg-[#18130e] text-stone-700 dark:text-stone-300 px-3 py-1 rounded-sm border border-stone-200 dark:border-stone-800 font-sans">
                    #{{ $tag }}
                </span>
            @endforeach
        </div>
        @endif

        {{-- Back Navigation --}}
        <div class="mt-12 pt-8 border-t border-stone-200 dark:border-stone-800 flex justify-between items-center text-xs font-sans font-semibold">
            <a href="{{ route('blog') }}" class="text-stone-700 dark:text-stone-300 hover:text-[#b38728] dark:hover:text-[#d4af37] transition-colors">
                ← ត្រឡប់ទៅទំព័រអត្ថបទ
            </a>
            <a href="{{ route('contact') }}" class="text-[#b38728] dark:text-[#d4af37] hover:underline">
                ទំនាក់ទំនងកុម្ម៉ង់ម៉ូដ →
            </a>
        </div>
    </div>
</article>

{{-- Related Articles --}}
@if($relatedPosts->isNotEmpty())
<section class="py-16 bg-[#faf6f0] dark:bg-[#14100c] border-t border-stone-200/60 dark:border-stone-800/80 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-serif text-stone-900 dark:text-stone-100 mb-8">អត្ថបទដែលទាក់ទង</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $rel)
                <a href="{{ route('blog.post', $rel->slug) }}" class="group bg-white dark:bg-[#18130e] rounded-sm p-6 border border-stone-200 dark:border-stone-800 hover:border-[#b38728] dark:hover:border-[#d4af37] hover:shadow-md transition-all">
                    <span class="text-[11px] font-sans text-stone-400 dark:text-stone-500 block mb-2">{{ $rel->published_at ? $rel->published_at->format('d/m/Y') : '' }}</span>
                    <h3 class="text-base font-serif font-bold text-stone-900 dark:text-stone-100 group-hover:text-[#b38728] dark:group-hover:text-[#d4af37] transition-colors mb-2 line-clamp-2">
                        {{ $rel->title }}
                    </h3>
                    <p class="text-xs text-stone-500 dark:text-stone-400 font-sans line-clamp-2 leading-relaxed">{{ $rel->excerpt ?? Str::limit(strip_tags($rel->content), 80) }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
