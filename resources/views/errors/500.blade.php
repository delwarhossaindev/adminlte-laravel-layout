@extends('errors.layout')

@section('code', '500')
@section('title', __('auth.server_error'))
@section('message', $exception->getMessage() ?: __('auth.server_error_msg'))
