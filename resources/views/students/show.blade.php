@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Students Page</div>
    <div class="card-body">

        <div class="card-body">
        <h5 class="card-title">Name : {{ $students->name }}</h5>
        <p class="card-text">Address : {{$students->address }}</p>
        <p class="card-text">Mobile : {{$students->mobile }}</p>
    </div>

     <hr>

      <!-- Download PDF Button -->
      {{-- <form action="{{ route('students.download', $students->id) }}" method="GET">
            <button type="submit" class="btn btn-primary">Download PDF</button>
        </form> --}}

    </div>
</div>
@endsection