<?php echo '<xml version="1.0" encoding="UTF-8">' ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- URLS PRINCIPALES -->
    @foreach($headers as $header)
        <url>
            <loc>{{env('APP_URL')}}{{$header['route']}}</loc>
            <lastmod>
                @if( $header['created_at'] !== $header['updated_at'] && $header->updated_at !== null)
                    {{$header->updated_at->format('Y-m-d')}}
                @else
                    {{$header->created_at->format('Y-m-d')}}
                @endif
            </lastmod>
            @switch($header['route'])
                @case('/')
                    <priority>1</priority>
                    @break
                @case('/le-groupe')
                    <priority>0.9</priority>
                    @break
                @case('/agences')
                    <priority>0.8</priority>
                    @break
                @case('/nos-produits')
                    <priority>0.7</priority>
                    @break
                @case('/nos-marques')
                    <priority>0.6</priority>
                    @break
                @default
            @endswitch
        </url>
    @endforeach
    <url>
        <loc>{{env('APP_URL')}}/bo-groupe-mo/login</loc>
        <lastmod>2022-05-31</lastmod>
    </url>

    <!-- URLS ARTICLES -->
    @foreach($posts as $post)
        <url>
            <loc>{{env('APP_URL')}}/actualites/{{$post['urlSEO']}}</loc>
            <lastmod>
                @if( $post['created_at'] !== $post['updated_at'] && $post['updated_at'] !== null)
                    {{$post['updated_at']->format('Y-m-d')}}
                @else
                    {{$post['created_at']->format('Y-m-d')}}
                @endif
            </lastmod>
        </url>
    @endforeach

    <!-- URLS MARQUES -->
    @foreach($brands as $brand)
        <url>
            <loc>{{env('APP_URL')}}/nos-marques/{{$brand['urlBrand']}}</loc>
            <lastmod>
                @if( $brand['created_at'] !== $brand['updated_at'] && $brand['updated_at'] !== null)
                    {{$brand['updated_at']->format('Y-m-d')}}
                @else
                    {{$brand['created_at']->format('Y-m-d')}}
                @endif
            </lastmod>
        </url>
    @endforeach

    <!-- URLS PRODUITS -->
    @foreach($products as $product)
        <url>
            <loc>{{env('APP_URL')}}/nos-produits/{{$product['urlProduct']}}</loc>
            <lastmod>
                @if( $product['created_at'] !== $product['updated_at'] && $product['updated_at'] !== null)
                    {{$product['updated_at']->format('Y-m-d')}}
                @else
                    {{$product['created_at']->format('Y-m-d')}}
                @endif
            </lastmod>
        </url>
    @endforeach

</urlset>
<?php echo '</xml>' ?>

