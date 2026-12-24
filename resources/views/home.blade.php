@extends('layouts.app')

@section('content')
<section class="hero wrap">
    <div class="hero-copy">
        <p class="kicker">The ToolNests reading room</p>
        <h1>Clear writing for money, tech, travel, and everyday India.</h1>
        <p class="lede">Explainers, guides, and practical notes from the ToolNests newsroom, written for readers who want the useful version first.</p>
        <form class="search-hero" action="{{ route('search') }}" method="get">
            <label class="sr-only" for="q">Search articles</label>
            <input id="q" type="search" name="q" placeholder="Search GST, SIP, travel, AI…">
            <button type="submit">Search</button>
        </form>
    </div>
    @if ($featured)
        <div class="hero-feature">
            @include('partials.card', ['post' => $featured, 'size' => 'is-hero', 'eager' => true])
        </div>
    @endif
</section>

<section class="wrap section">
    <div class="section-head">
        <h2>Latest</h2>
        <a href="{{ route('latest') }}">All latest</a>
    </div>
    <div class="card-grid">
        @foreach ($latest as $post)
            @include('partials.card', ['post' => $post])
        @endforeach
    </div>
</section>

@include('partials.ad', ['slot' => 'display', 'label' => 'Advertisement'])

<section class="wrap section split">
    <div>
        <div class="section-head">
            <h2>Trending</h2>
            <a href="{{ route('trending') }}">See ranking</a>
        </div>
        <ol class="rank-list">
            @foreach ($popular as $index => $post)
                <li>
                    <span>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <div>
                        <a href="{{ route('article', $post['slug']) }}">{{ $post['title'] }}</a>
                        <p>{{ number_format((int) $post['views']) }} views · {{ $post['reading_time'] }} min</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
    <div>
        <div class="section-head">
            <h2>Topics</h2>
        </div>
        <div class="topic-cloud">
            @foreach ($categories as $category)
                <a href="{{ route('category', $category['slug']) }}">
                    {{ $category['label'] }}
                    <small>{{ $category['total'] }}</small>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if (!empty($more))
<section class="wrap section">
    <div class="section-head">
        <h2>More to read</h2>
    </div>
    <div class="card-grid">
        @foreach ($more as $post)
            @include('partials.card', ['post' => $post])
        @endforeach
    </div>
</section>
@endif
@endsection
