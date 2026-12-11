@extends('layout')

@section('content')
    <h1>Контакты</h1>
    <p><strong>Организация:</strong> {{ $contact['name'] }}</p>
    <p><strong>Адрес:</strong> {{ $contact['address'] }}</p>
    <p><strong>Телефон:</strong> {{ $contact['phone'] }}</p>
    <p><strong>Email:</strong> {{ $contact['email'] }}</p>
@endsection