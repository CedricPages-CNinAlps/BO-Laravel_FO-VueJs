<?php echo '<?xml version="1.0" encoding="UTF-8"?>' ?>

{{-- N5 : une <url> par page publique (SitemapsController), avec ses images et vidéos --}}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:news="http://www.google.com/schemas/sitemap-news/0.9"
        xmlns:video="http://www.google.com/schemas/sitemap-video/1.1"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach($pages as $path => $page)
    <url>
        <loc>{{ config('app.url') }}{{ $path }}</loc>
        <lastmod>{{ $page['lastmod'] }}</lastmod>
@if($page['priority'] !== null)
        <priority>{{ $page['priority'] }}</priority>
@endif
@if($page['news'])
        <news:news>
            <news:publication>
                <news:name>{{ $page['news']->name }}</news:name>
                <news:language>fr</news:language>
            </news:publication>
            <news:publication_date>{{ $page['lastmod'] }}</news:publication_date>
            <news:title>{{ $page['news']->name }}</news:title>
        </news:news>
@endif
@foreach(array_keys($page['images']) as $image)
        <image:image>
            <image:loc>{{ config('app.url') }}{{ $image }}</image:loc>
        </image:image>
@endforeach
@foreach($page['videos'] as $video)
        <video:video>
            <video:thumbnail_loc>{{ config('app.url') }}{{ $video->pathimage }}</video:thumbnail_loc>
            <video:title>{{ $video->name }}</video:title>
            <video:description>{{ $video->detail }}</video:description>
            <video:content_loc>{{ config('app.url') }}{{ $video->path }}</video:content_loc>
            <video:platform relationship="allow">web mobile tv</video:platform>
            <video:requires_subscription>no</video:requires_subscription>
            <video:uploader info="https://www.groupe-demo.example">Groupe Démo</video:uploader>
            <video:live>no</video:live>
            <video:family_friendly>yes</video:family_friendly>
        </video:video>
@endforeach
    </url>
@endforeach
</urlset>
