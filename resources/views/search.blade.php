@extends('layouts.app')

@section('content')
<section class="wrap page-intro">
    <p class="kicker">Search</p>
    <h1>Find a story</h1>
    <form class="search-hero" action="{{ route('search') }}" method="get">
        <label class="sr-only" for="q">Search articles</label>
        <input id="q" type="search" name="q" value="{{ $query }}" placeholder="Search titles, topics, keywords">
        <button type="submit">Search</button>
    </form>
    @if ($query !== '')
        <p class="lede">{{ (int) ($pagination['total'] ?? count($posts)) }} results for “{{ $query }}”.</p>
    @endif
</section>
<section class="wrap section">
    <div class="card-grid">
        @forelse ($posts as $post)
            @include('partials.card', ['post' => $post])
        @empty
            <p>{{ $query === '' ? 'Type a topic to search the ToolNests archive.' : 'No stories matched that search.' }}</p>
        @endforelse
    </div>
    @include('partials.pagination', ['pagination' => $pagination])
</section>
@include('partials.ad', ['slot' => 'display', 'label' => 'Advertisement'])
@endsection
