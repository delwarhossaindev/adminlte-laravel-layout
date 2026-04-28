@extends('errors.layout')

@section('code', '403')
@section('title', __('auth.forbidden'))
@section('message', $exception->getMessage() ?: __('auth.forbidden_message'))
