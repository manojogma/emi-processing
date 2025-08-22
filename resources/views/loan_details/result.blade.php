@extends('layouts.app')

@section('content')
<div class="container">
    <h3>EMI Details</h3>

    @if($emiData->isEmpty())
        <p>No EMI data available.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    @foreach(array_keys((array)$emiData->first()) as $col)
                        <th>{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($emiData as $row)
                    <tr>
                        @foreach((array)$row as $value)
                            <td>{{ is_numeric($value) ? number_format($value, 2) : $value }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
