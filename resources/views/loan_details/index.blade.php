@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Loan Details</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>num_of_payment</th>
                <th>first_payment_date</th>
                <th>last_payment_date</th>
                <th>loan_amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
            <tr>
                <td>{{ $loan->id }}</td>
                <td>{{ $loan->num_of_payment }}</td>
                <td>{{ $loan->first_payment_date->format('Y-m-d') }}</td>
                <td>{{ $loan->last_payment_date->format('Y-m-d') }}</td>
                <td>{{ $loan->loan_amount }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection