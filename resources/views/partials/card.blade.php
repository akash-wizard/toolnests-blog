@php
    $href = route('article', $post['slug']);
@endphp
<article class="story-card {{ $size ?? '' }}">
    <a class="story-media" href="{{ $href }}">
        @if (!empty($post['image_url']))
            <img src="{{ $post['image_url'] }}" alt="" loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" width="800" height="500">
        @else
            <span class="story-fallback">{{ $post['category_label'] ?? 'Story' }}</span>
        @endif
    </a>
    <div class="story-copy">
        <p class="eyebrow">
            <a href="{{ route('category', $post['category']) }}">{{ $post['category_label'] ?? $post['category'] }}</a>
            <span>{{ $post['language_label'] ?? '' }}</span>
        </p>
        <h3><a href="{{ $href }}">{{ $post['title'] }}</a></h3>
        @if (!empty($post['excerpt']))
            <p class="excerpt">{{ $post['excerpt'] }}</p>
        @endif
        <p class="meta">
            <time datetime="{{ $post['published_at'] ?? '' }}">{{ \App\Support\BlogUrls::date($post['published_at'] ?? null) }}</time>
            <span>{{ $post['reading_time'] ?? 1 }} min read</span>
            <span>{{ number_format((int) ($post['views'] ?? 0)) }} views</span>
        </p>
    </div>
</article>
