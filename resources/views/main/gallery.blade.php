@extends('layout')

@section('content')
    <img src="{{ URL::asset('/images/' . $img) }}" alt="" class="img-fluid">
@endsection
