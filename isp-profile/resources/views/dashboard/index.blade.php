@extends('layout.app')

@section('title', 'Beranda - ISP Connect')

@section('content')
@for($i = 1; $i <= 20; $i++)
    <h1>Dashboard {{ $i }}</h1>
@endsection
