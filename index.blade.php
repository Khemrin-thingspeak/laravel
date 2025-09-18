@extends('layouts.master')

@section('title', 'Members')

@section('content')
    <h2>Add New Member</h2>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <form action="{{ route('members.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Enter name" required>
        <input type="text" name="age" placeholder="Enter age" required>
        <button type="submit">Save</button>
    </form>

@endsection
