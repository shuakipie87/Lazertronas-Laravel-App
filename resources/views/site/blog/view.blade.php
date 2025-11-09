@extends('site.layout')

@section('content')

	<div class="page page-duk">
		<article class="row">
			<div class="col-lg-4 col-md-6 col-12">
				<figure class="thumbnail">{!! $pageItem->img !!}</figure>
			</div>
			<div class="col-lg-8 col-md-6 col-12">
				<p class="data">{{ $pageItem->data }}</p>
				{!! $pageItem->body !!}
			</div>
		</article>
	</div>
	
@endsection 