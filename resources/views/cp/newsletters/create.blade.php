@extends('statamic::layout')

@section('title', __('newsletter::newsletter.general') . ' > ' . __('newsletter::misc.create'))
@section('wrapper_class', 'max-w-3xl')

@section('content')
    <redirect-form
        redirect="{{ cp_route('newsletter.newsletters.index') }}"
        title="{{ __('newsletter::misc.create') }}"
        action="{{ cp_route('newsletter.newsletters.store') }}"
        :blueprint='@json($blueprint)'
        :meta='@json($meta)'
        :values='@json($values)'
    ></redirect-form>
@stop