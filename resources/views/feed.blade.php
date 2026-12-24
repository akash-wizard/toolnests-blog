{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0">
    <channel>
        <title>ToolNests Journal</title>
        <link>{{ url('/') }}</link>
        <description>Latest stories from ToolNests.</description>
        @foreach ($posts as $post)
            <item>
                <title>{{ $post['title'] }}</title>
                <link>{{ url('/'.$post['slug']) }}</link>
                <guid>{{ url('/'.$post['slug']) }}</guid>
                <pubDate>{{ \Illuminate\Support\Carbon::parse($post['published_at'])->toRssString() }}</pubDate>
                <description>{{ $post['excerpt'] }}</description>
            </item>
        @endforeach
    </channel>
</rss>
