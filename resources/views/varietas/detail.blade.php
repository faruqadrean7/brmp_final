{{-- resources/views/varietas/detail.blade.php --}}
@extends('layouts.app')

@section('title', $varietas->nama_varietas)

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('varietas