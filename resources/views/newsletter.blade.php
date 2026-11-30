@extends('pigeon::layout')

@section('content')
    @foreach ($newsletterBuilder as $set)
        <s:partial src="pigeon::newsletter_builder/{{$set->type}}"/>
    @endforeach
@endsection