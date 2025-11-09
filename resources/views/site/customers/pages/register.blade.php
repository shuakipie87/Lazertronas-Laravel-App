@extends('site.layout')

@section('content')

	<div class="page text-center page-customer page-register">
					@if (Session::get('message'))
						<p class="alert alert-success">{{ Session::get('message') }}</p> 
					@else
						@if (count($errors) > 0)
							<div class="alert alert-danger">
								<ul>
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						@endif
						{!! Form::open(array('action' => 'Frontend\CustomerController@registerStore')) !!}
							<?php $pageRegister = TRUE; ?>
							@include('admin/customers/form')

						{!! Form::close() !!}
					@endif
			
		</div>
	
@endsection 