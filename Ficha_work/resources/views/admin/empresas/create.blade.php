@extends('layouts.admin')

@section('title', 'Nueva empresa')

@section('content')

    <div class="page-header">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.empresas.index') }}">Empresas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nueva</li>
                </ol>
            </nav>
            <h1>Nueva empresa</h1>
        </div>
    </div>

    <div class="wt-card">
        <div class="wt-card-body">
            <form method="POST" action="{{ route('admin.empresas.store') }}">
                @csrf
                @include('admin.empresas._form')
            </form>
        </div>
    </div>

@endsection
