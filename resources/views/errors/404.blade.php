@extends('layouts.app', ['seo' => ['title' => 'Story not found', 'description' => 'This page is not in the journal.', 'robots' => 'noindex, follow', 'canonical' => url()->current()]])

@section('content')
<section class="wrap page-intro">
    <h1>This story is not here</h1>
    <p class="lede">It may have moved, or the address is incomplete.</p>
    <p><a href="{{ route('home') }}">Back to the journal</a></p>
</section>
@endsection
