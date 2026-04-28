@extends('errors.layout')

@section('code', '404')
@section('title', __('auth.page_not_found'))
@section('message', $exception->getMessage() ?: __('auth.page_not_found_msg'))
