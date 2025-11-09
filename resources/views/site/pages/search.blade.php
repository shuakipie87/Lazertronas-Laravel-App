@extends('site.layout')

@section('content')
    <article class="width">

        <h1 class="h1">{{ $page->name }}</h1>

        <div class="text">{!! $page->body !!}</div>
    </article>

    @if($searchResultsTotal == 0)
        <div class="alert alert-danger">Rezultatų nerastas</div>
    @else

        @if(count($searchResults['Category'])>0)
            <h3>Kategorijos</h3>
            @foreach($searchResults['Category'] as $searchResultsByLang)
                @foreach($searchResultsByLang as $item)
                    <a href="{{ $item->link }}">{{ $item->name }}</a><br />
                @endforeach
            @endforeach
        @endif
    @endif

@endsection 