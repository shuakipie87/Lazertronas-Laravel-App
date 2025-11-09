@extends('admin/layout')

@section('content')

	<div class="col-md-6 col-md-offset-3">
		<h1>{{ $item->name }} {{ $item->surname }}</h1>
		El. paštas: {{ $item->email }}<br />
		Telefonas: {{ $item->phone }}<br />
		Registracijos data: {{ $item->created_at->format('Y-m-d') }}<br />
		Sutinku gauti naujienas: {{ ($item->newsletter==1)?'Taip':'Ne' }}<br />
		@if($item->activeAffiliate)
			<br />
			<b>Dalyvauja lojalumo programoje</b><br />
			Sukauptas balansas: {{ $item->activeAffiliate->moneyTotal }}
		@else
			<br />Lojalumo programoje nedalyvauja
		@endif
	</div>
	
@endsection