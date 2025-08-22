@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Process Loan Data</h2>
    <form method="POST" action="{{ route('loan.process.data') }}">
        @csrf
        <button type="submit" class="btn btn-primary">Process Data</button>
    </form>
</div>
@endsection
