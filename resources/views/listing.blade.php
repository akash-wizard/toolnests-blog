@extends('layouts.app')

@section('content')
<section class="wrap page-intro">
    <p class="kicker">ToolNests Journal</p>
    <h1>{{ $heading }}</h1>
    <p class="lede">{{ $intro }}</p>
</section>
<section class="wrap section">
    <div class="card-grid">
        @forelse ($posts as $post)
            @include('partials.card', ['post' => $post])
        @empty
            <p>No published stories in this view yet.</p>
        @endforelse
    </div>
    @include('partials.pagination', ['pagination' => $pagination])
</section>
@include('partials.ad', ['slot' => 'display', 'label' => 'Advertisement'])
@endsection
