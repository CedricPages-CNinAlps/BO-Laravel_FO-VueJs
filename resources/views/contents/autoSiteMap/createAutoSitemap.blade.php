<xml version="1.0" encoding="UTF-8">
    <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
        <div xmlns="http://www.w3.org/1999/xhtml" class="header"><span>This XML file does not appear to have any style information associated with it. The document tree is shown below.</span><br /></div>
        <!-- BASE URLS -->
        <url>
            <loc>{{env('APP_URL')}}</loc>
            <lastmod>2022-05-31</lastmod>
            <priority>1</priority>
        </url>
        <url>
            <loc>{{env('APP_URL')}}/bo-groupe-mo/login</loc>
            <lastmod>2022-05-31</lastmod>
        </url>

        <!-- URLS PRINCIPALES -->
        @foreach($headers as $header)
            <url>
                <loc>{{env('APP_URL')}}{{$header['route']}}</loc>
                <lastmod>
                    @if( $header['created_at'] !== $header['updated_at'])
                        {{$header['updated_at']}}
                    @else
                        {{$header['created_at']}}
                    @endif
                </lastmod>
            </url>
        @endforeach

        <!-- URLS ARTICLES -->
        @foreach($posts as $post)
            <url>
                <loc>{{env('APP_URL')}}/actualites/{{$post['urlSEO']}}</loc>
                <lastmod>
                    @if( $post['created_at'] !== $post['updated_at'])
                        {{$post['updated_at']}}
                    @else
                        {{$post['created_at']}}
                    @endif
                </lastmod>
            </url>
        @endforeach

        <!-- URLS MARQUES -->
        @foreach($brands as $brand)
            <url>
                <loc>{{env('APP_URL')}}/nos-marques/{{$brand['urlBrand']}}</loc>
                <lastmod>
                    @if( $brand['created_at'] !== $brand['updated_at'])
                        {{$brand['updated_at']}}
                    @else
                        {{$brand['created_at']}}
                    @endif
                </lastmod>
            </url>
        @endforeach

        <!-- URLS PRODUITS -->
        @foreach($products as $product)
            <url>
                <loc>{{env('APP_URL')}}/nos-produits/{{$product['urlProduct']}}</loc>
                <lastmod>
                    @if( $product['created_at'] !== $product['updated_at'])
                        {{$product['updated_at']}}
                    @else
                        {{$product['created_at']}}
                    @endif
                </lastmod>
            </url>
        @endforeach

    </urlset>
</xml>
