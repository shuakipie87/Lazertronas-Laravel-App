@extends('site.layout')

@section('content')

    <div class="page page-duk">
        <div class="page-blog">
            @foreach($items as $item)
                <?php $item = $item->translate() ?>
                <article class="row mb-5" onclick="location.href='{{ url($item->link) }}'">
                    <div class="col-sm-6 col-12">
                        <figure class="thumbnail">{!! $item->img !!}</figure>
                    </div>
                    <div class="col-sm-6 col-12">
                        <div class="vertical-center">
                            <p class="data">{{ $item->data }}</p>
                            <h3>{{ $item->name }}</h3>
                            {!! $item->description !!}
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

@endsection 