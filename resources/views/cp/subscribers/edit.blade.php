@extends('statamic::layout')

@section('title', __('newsletter::subscriber.general') . ' > ' . __('newsletter::misc.edit'))
@section('wrapper_class', 'max-w-3xl')

@section('content')
    <publish-form
        title="{{ __('newsletter::misc.edit') }}"
        action="{{ cp_route('newsletter.subscribers.update', $subscriber->id) }}"
        method="put"
        :blueprint='@json($blueprint)'
        :meta='@json($meta)'
        :values='@json($values)'
    ></publish-form>
@stop