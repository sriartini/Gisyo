@extends('layout-admins.layout')

@section('title', $id ?? null ? 'Edit Guide' : 'Create Guide')

@section('content')
    <livewire:admin.guide-form :guideId="$id ?? null" />
@endsection
