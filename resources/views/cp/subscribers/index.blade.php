@extends('statamic::layout')
@section('title', __('newsletter::subscriber.general'))

@section('content')

<div class="flex mb-3">
    <h1 class="flex-1">{{ __('newsletter::subscriber.general') }}</h1>
    <a href="{{ cp_route('newsletter.subscribers.create') }}" class="btn-primary">
        {{ __('newsletter::subscriber.create') }}
    </a>
</div>

@unless($subscribers->isEmpty())

<list :initial-rows="{{ json_encode($subscribers->items()) }}" :columns="{{ json_encode($columns) }}">
</list>

{{ $subscribers->links('newsletter::cp.pagination') }}

@else

<div class="card text-sm text-center">
    <h1 class="text-3xl pb-4">¯\_(ツ)_/¯</h1>
    {{ __('newsletter::subscriber.no_subscribers') }}
</div>

@endunless
@endsection