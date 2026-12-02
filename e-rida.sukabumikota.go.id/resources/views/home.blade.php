@extends('layouts.layout')

@section('title', 'Home')

@section('content')

@include('Dashboard.Landing')
@include('Dashboard.Content')
@include('Dashboard.Survey')
@include('Dashboard.Galeri')
@include('Dashboard.Berita')



@endsection
