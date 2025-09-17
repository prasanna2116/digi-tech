
@extends('layouts.app')

@section('title', 'Home')

@section('content')
    @include('sections.banner')
    @include('sections.about')
    @include('sections.service')
    @include('sections.projects')
@endsection
