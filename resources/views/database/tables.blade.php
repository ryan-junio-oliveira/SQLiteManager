@extends('layouts.app')

@section('content')
<h1>Tables in {{ $currentDb }}</h1>

<a href="{{ route('database.sql') }}" class="btn btn-primary mb-3">Execute SQL</a>

<div class="row">
    @foreach($tables as $table)
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $table }}</h5>
                    <a href="{{ route('database.table', $table) }}" class="btn btn-primary">View</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection