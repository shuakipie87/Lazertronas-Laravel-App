<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    <url>
        <loc>{{ Request::root() }}</loc>
        <lastmod>{{ date('Y-m-d') }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.80</priority>
    </url>
    @foreach (App\Http\Modules\Category::getSubmenu(0, false) as $k=>$item)
        <url>
            <loc>{{ Request::root() }}{{ $item->link }}</loc>
            <lastmod>{{ date('Y-m-d') }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.60</priority>
        </url>
    @endforeach
    @foreach (App\Http\Modules\Category::getSubmenu(11, false) as $k=>$item)
        <url>
            <loc>{{ Request::root() }}{{ $item->link }}</loc>
            <lastmod>{{ date('Y-m-d') }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.60</priority>
        </url>
        @foreach (App\Http\Modules\Category::getSubmenu($item->id, false) as $k=>$item2)
            <url>
                <loc>{{ Request::root() }}{{ $item2->link }}</loc>
                <lastmod>{{ date('Y-m-d') }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.60</priority>
            </url>
            @foreach (App\Http\Modules\Category::getSubmenu($item2->id, false) as $k=>$item3)
                <url>
                    <loc>{{ Request::root() }}{{ $item3->link }}</loc>
                    <lastmod>{{ date('Y-m-d') }}</lastmod>
                    <changefreq>weekly</changefreq>
                    <priority>0.60</priority>
                </url>
                @foreach (App\Http\Modules\Category::getSubmenu($item3->id, false) as $k=>$item4)
                    <url>
                        <loc>{{ Request::root() }}{{ $item4->link }}</loc>
                        <lastmod>{{ date('Y-m-d') }}</lastmod>
                        <changefreq>weekly</changefreq>
                        <priority>0.60</priority>
                    </url>
                @endforeach
            @endforeach
        @endforeach
    @endforeach
    @foreach (App\Http\Modules\Product::all() as $item)
        <url>
            <loc>{{ Request::root() }}{{ $item->link }}</loc>
            <lastmod>{{ date('Y-m-d') }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.20</priority>
        </url>
    @endforeach
</urlset>