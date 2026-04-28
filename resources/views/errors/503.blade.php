@extends('errors.layout')

@section('code', '503')
@section('title', __('auth.service_unavailable'))
@section('message', $exception->getMessage() ?: __('auth.service_unavailable_msg'))
