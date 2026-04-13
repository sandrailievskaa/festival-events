<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ config('app.name') }} — {{ __('Blog') }}</title>
        <link>{{ route('blog.index') }}</link>
        <description>{{ config('seo.default_description') }}</description>
        <language>{{ str_replace('_', '-', app()->getLocale()) }}</language>
        <atom:link href="{{ route('blog.feed') }}" rel="self" type="application/rss+xml"/>
        <lastBuildDate>{{ $updated->toRssString() }}</lastBuildDate>
@foreach ($posts as $post)
        <item>
            <title>{{ $post['title'] }}</title>
            <link>{{ route('blog.show', $post['slug']) }}</link>
            <guid isPermaLink="true">{{ route('blog.show', $post['slug']) }}</guid>
            <pubDate>{{ $updated->toRssString() }}</pubDate>
            <description>{{ e($post['description']) }}</description>
        </item>
@endforeach
    </channel>
</rss>
