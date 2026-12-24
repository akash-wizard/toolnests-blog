@extends('layouts.app', ['dir' => $post['dir'] ?? 'ltr'])

@section('content')
<article class="article wrap">
    <p class="eyebrow">
        <a href="{{ route('category', $post['category']) }}">{{ $post['category_label'] }}</a>
        <span>{{ $post['language_label'] }}</span>
    </p>
    <h1>{{ $post['title'] }}</h1>
    <p class="dek">{{ $post['excerpt'] }}</p>
    <p class="meta">
        <time datetime="{{ $post['published_at'] }}">{{ \App\Support\BlogUrls::date($post['published_at'] ?? null, 'F j, Y') }}</time>
        <span>{{ $post['reading_time'] }} min read</span>
        <span>{{ number_format((int) $post['views']) }} views</span>
        <button class="text-btn" type="button" data-share="{{ url('/'.$post['slug']) }}">Share</button>
        <button class="text-btn" type="button" data-bookmark="{{ $post['slug'] }}">Save</button>
    </p>

    @if (!empty($post['image_url']))
        <figure class="article-hero">
            <img src="{{ $post['image_url'] }}" alt="" width="1200" height="675">
        </figure>
    @endif

    @include('partials.ad', ['slot' => 'in_article', 'label' => 'Advertisement'])

    <div class="article-body">
        @php
            $body = \App\Support\BlogHtml::injectMidAd($content, view('partials.ad', ['slot' => 'in_article', 'label' => 'Advertisement'])->render());
        @endphp
        {!! $body !!}
    </div>

    @include('partials.ad', ['slot' => 'multiplex', 'label' => 'Advertisement'])

    @if (!empty($relatedTools))
        <aside class="tool-strip">
            <h2>Useful ToolNests tools</h2>
            <div>
                @foreach ($relatedTools as $tool)
                    <a href="{{ \App\Support\BlogUrls::toolnests($tool['url'] ?? '/') }}">{{ $tool['name'] ?? 'Tool' }}</a>
                @endforeach
            </div>
        </aside>
        @include('partials.ad', ['slot' => 'display', 'label' => 'Advertisement'])
    @endif
</article>

@if (!empty($related))
<section class="wrap section">
    <div class="section-head">
        <h2>Keep reading</h2>
    </div>
    <div class="card-grid">
        @foreach ($related as $item)
            @include('partials.card', ['post' => $item])
        @endforeach
    </div>
</section>
@endif
@endsection
