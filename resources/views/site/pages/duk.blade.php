@extends('site.layout')

@section('content')

    <div class="page page-duk">
        <div class="row">
            <!--{{var_dump($duk)}}-->
            
            @foreach($duk->sortBy('priority', SORT_REGULAR, true) as $key => $one)
                <div class="col col-md-12 col-12">
                    <div class="duk">
                        @svg('question.svg', 'question')
                        <h3 data-toggle="collapse" href="#collapse{{$key}}" role="button" aria-expanded="false" aria-controls="collapse{{$key}}"><span>{{ $one->name }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-compact-down dukDown" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1.553 6.776a.5.5 0 0 1 .67-.223L8 9.44l5.776-2.888a.5.5 0 1 1 .448.894l-6 3a.5.5 0 0 1-.448 0l-6-3a.5.5 0 0 1-.223-.67z"/>
                            </svg>
                            
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-compact-up dukUp" style="display: none;" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M7.776 5.553a.5.5 0 0 1 .448 0l6 3a.5.5 0 1 1-.448.894L8 6.56 2.224 9.447a.5.5 0 1 1-.448-.894l6-3z"/>
                            </svg>
                        </h3>
                        <div class="dukContent collapse"  id="collapse{{$key}}">
                            <div class="card card-body">
                                {!! $one->body !!}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>


@endsection


@section('footer')
    <script>
        //duk
        @foreach($duk as $one)
        $('#collapseBody-{{ $one->id }}').on('show.bs.collapse', function (e) {
            $(this).parent().find('[data-collapseBody-more]').hide();
        });
        $('#collapseBody-{{ $one->id }}').on('hidden.bs.collapse', function (e) {
            $(this).parent().find('[data-collapseBody-more]').show();
        });
        @endforeach
    </script>
@endsection