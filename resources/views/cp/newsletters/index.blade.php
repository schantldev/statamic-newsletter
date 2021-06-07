@extends('statamic::layout')
@section('title', __('newsletter::newsletter.general'))

@section('content')

<div class="flex mb-3">
    <h1 class="flex-1">{{ __('newsletter::newsletter.general') }}</h1>
    <a href="{{ cp_route('newsletter.newsletters.create') }}" class="btn-primary">{{ __('newsletter::newsletter.create') }}</a>
</div>

@unless($newsletters->isEmpty())

<newsletter-listing :initial-rows="{{ json_encode($newsletters) }}" :columns="{{ json_encode($columns) }}" :endpoints="{}">
</newsletter-listing >

@else 

<div class="card text-sm text-center">
    <h1 class="text-3xl pb-4">¯\_(ツ)_/¯</h1>
    {{ __('newsletter::newsletter.no_newsletters') }}
</div>

@endunless
@endsection