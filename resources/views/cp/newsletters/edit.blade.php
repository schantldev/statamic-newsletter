@extends('statamic::layout')

@section('title', __('newsletter::newsletter.general') . ' > ' . __('newsletter::misc.edit'))
@section('wrapper_class', 'max-w-3xl')

@section('content')
    <publish-form
        title="{{ __('newsletter::misc.edit') }}"
        action="{{ cp_route('newsletter.newsletters.update', $newsletter->id()) }}"
        method="put"
        :blueprint='@json($blueprint)'
        :meta='@json($meta)'
        :values='@json($values)'
    ></publish-form>

    <send-utility 
        current-user-email="{{ auth()->user()->email }}"
        newsletter="{{ $newsletter->id() }}" 
        action-test="{{ __('newsletter::newsletter.send_test') }}"
        action-tests="{{ __('newsletter::newsletter.send_tests') }}"
        action-send="{{ __('newsletter::newsletter.send') }}"
        test-route="{{ cp_route('newsletter.send_test') }}"
        test-all-route="{{ cp_route('newsletter.send_tests') }}"
        send-route="{{ cp_route('newsletter.send') }}"
        success-test-sent="{{ __('newsletter::newsletter.success_send_test') }}"
        success-test-all-sent="{{ __('newsletter::newsletter.success_send_tests') }}"
        success-sent="{{ __('newsletter::newsletter.success_send') }}"
        :sending-status="{{ $newsletter->sent() != null ? 'true' : 'false' }}"
    />
@stop