@extends('newsletter::layout')

@section('content')
    @foreach ($newsletterBuilder as $set)
        <s:partial src="newsletter::newsletter_builder/{{$set->type}}"/>
    @endforeach
@endsection