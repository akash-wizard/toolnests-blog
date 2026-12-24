@extends('layouts.app')

@section('content')
<article class="article wrap">
    <h1>{{ $title }}</h1>
    <div class="article-body">{!! $body !!}</div>
</article>
@endsection
