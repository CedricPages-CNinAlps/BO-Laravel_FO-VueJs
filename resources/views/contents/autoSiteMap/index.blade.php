<?php echo '<?xml version="1.0" encoding="UTF-8"?>' ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:news="http://www.google.com/schemas/sitemap-news/0.9"
        xmlns:video="http://www.google.com/schemas/sitemap-video/1.1"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <!-- URLS PRINCIPALES -->
    @foreach($headers as $header)
        <url>
            <loc>{{config('app.url')}}{{$header['route']}}</loc>
            <lastmod>@if( $header['created_at'] !== $header['updated_at'] && $header->updated_at !== null){{$header->updated_at->format('Y-m-d')}}@else{{$header->created_at->format('Y-m-d')}}@endif</lastmod>
            @switch($header['route'])
                @case('/')
                    <priority>1</priority>
                    @break
                @case('/le-groupe')
                    <priority>1</priority>
                    @break
                @case('/agences')
                    <priority>0.9</priority>
                    @break
                @case('/nos-produits')
                    <priority>0.8</priority>
                    @break
                @case('/nos-marques')
                    <priority>0.7</priority>
                    @break
                @case('/actualites')
                    <priority>0.6</priority>
                    @break
                @case('/contact-prenons-un-cafe')
                    <priority>0.5</priority>
                    @break
                @default
            @endswitch
        </url>
    @endforeach
    <url>
        <loc>{{config('app.url')}}/bo-groupe-mo/login</loc>
        <lastmod>2022-05-31</lastmod>
    </url>

    <!-- URLS ARTICLES -->
    @foreach($posts as $post)
        @if ($post['visibility'] === 'on')
            <url>
                <loc>{{config('app.url')}}/actualites/{{$post['urlSEO']}}</loc>
                <news:news>
                    <news:publication>
                        <news:name>{{$post['name']}}</news:name>
                        <news:language>fr</news:language>
                    </news:publication>
                <news:publication_date>@if( $post['created_at'] !== $post['updated_at'] && $post['updated_at'] !== null){{$post['updated_at']->format('Y-m-d')}}@else{{$post['created_at']->format('Y-m-d')}}@endif</news:publication_date>
                    <news:title>{{$post['name']}}</news:title>
                </news:news>
            </url>
        @endif
    @endforeach

    <!-- URLS MARQUES -->
    @foreach($brands as $brand)
        @if($brand['visibility'] === 'on')
        <url>
            <loc>{{config('app.url')}}/nos-marques/{{$brand['urlBrand']}}</loc>
            <lastmod>@if( $brand['created_at'] !== $brand['updated_at'] && $brand['updated_at'] !== null){{$brand['updated_at']->format('Y-m-d')}}@else{{$brand['created_at']->format('Y-m-d')}}@endif</lastmod>
        </url>
        @endif
    @endforeach

    <!-- URLS PRODUITS -->
    @foreach($products as $product)
        @if($product['visibility'] === 'on')
        <url>
            <loc>{{config('app.url')}}/nos-produits/{{$product['urlProduct']}}</loc>
            <lastmod>@if( $product['created_at'] !== $product['updated_at'] && $product['updated_at'] !== null){{$product['updated_at']->format('Y-m-d')}}@else{{$product['created_at']->format('Y-m-d')}}@endif</lastmod>
        </url>
        @endif
    @endforeach

    <!-- URLS VIDEOS -->
    @foreach($videos as $video)
        @if($video['visibility'] === 'on')
            <url>
                <loc>{{config('app.url')}}{{$video['path']}}</loc>
                <lastmod>@if( $video['created_at'] !== $video['updated_at'] && $video['updated_at'] !== null){{$video['updated_at']->format('Y-m-d')}}@else{{$video['created_at']->format('Y-m-d')}}@endif</lastmod>
                <video:video>
                    <video:thumbnail_loc>{{config('app.url')}}{{$video['pathimage']}}</video:thumbnail_loc>
                    <video:title>{{$video['name']}}</video:title>
                    <video:description>{{$video['detail']}}</video:description>
                    <video:platform relationship="allow">web mobile tv</video:platform>
                    <video:requires_subscription>no</video:requires_subscription>
                    <video:uploader info="https://www.groupe-mo.fr">Groupe MO</video:uploader>
                    <video:live>no</video:live>
                    <video:family_friendly>yes</video:family_friendly>
                </video:video>
            </url>
        @endif
    @endforeach

    <!-- URLS IMAGES -->
    @foreach($images as $image)
        @if($image['visibility'] === 'on')
            @php
                $url = config('app.url') . $image['path'];
                $folderMappings = [
                    '/activities/' => '/le-groupe',
                    '/agencies/' => '/agences',
                    '/brands/' => '/nos-marques',
                    '/employees/' => '/le-groupe',
                    '/networks/' => '/agences',
                    '/other/' => '/',
                    '/pillars/' => '/le-groupe',
                    '/post-articles/' => '/actualites',
                    '/products/' => '/nos-produits',
                    '/teams/' => '/le-groupe',
                ];
                $newUrl = $url;
                foreach ($folderMappings as $folder => $mappedUrl) {
                    if (strpos($url, $folder) !== false) {
//                        $newUrl = str_replace($folder, $mappedUrl, $url);
                                            $newUrl = str_replace($url, config('app.url') . $mappedUrl, $url);
                        break;
                    }
                }
            @endphp
            <url>
                <loc>{{ $url }}</loc>
                <image:image>
                    <image:loc>{{ $newUrl }}</image:loc>
                </image:image>
                <lastmod>
                    @if($image['created_at'] !== $image['updated_at'] && $image['updated_at'] !== null)
                        {{ $image['updated_at']->format('Y-m-d') }}
                    @else
                        {{ $image['created_at']->format('Y-m-d') }}
                    @endif
                </lastmod>
            </url>
        @endif
    @endforeach

{{--    @foreach($images as $image)--}}
{{--        @if($image['visibility'] === 'on')--}}
{{--            <url>--}}
{{--                <loc>{{config('app.url')}}{{$image['path']}}</loc>--}}
{{--                <image:image>--}}
{{--                    <image:loc>{{config('app.url')}}{{$image['path']}}</image:loc>--}}
{{--                </image:image>--}}
{{--                <lastmod>@if( $image['created_at'] !== $image['updated_at'] && $image['updated_at'] !== null){{$image['updated_at']->format('Y-m-d')}}@else{{$image['created_at']->format('Y-m-d')}}@endif</lastmod>--}}
{{--            </url>--}}
{{--        @endif--}}
{{--    @endforeach--}}
</urlset>

