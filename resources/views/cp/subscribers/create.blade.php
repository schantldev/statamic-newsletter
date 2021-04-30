@extends('statamic::layout')

@section('title', __('newsletter::misc.create') . __('newsletter::subscriber.general'))
@section('wrapper_class', 'max-w-3xl')

@section('content')
    <redirect-form
        redirect="{{ cp_route('newsletter.subscribers.index') }}"
        title="{{ __('newsletter::misc.create') }}"
        action="{{ cp_route('newsletter.subscribers.store') }}"
        :blueprint='@json($blueprint)'
        :meta='@json($meta)'
        :values='@json($values)'
    ></redirect-form>
@stop