
@extends('layout.default')

@section('content')
<style>
.card {
    height: 300px; /* Set a fixed height for the cards */
}
.card-img-top {
    object-fit: cover; /* Ensure the image covers the entire card without distortion */
    height: 40%; /* Make the image take up the full height of the card */
    width: 100%; /* Make the image take up the full width of the card */
}

@media print {
    .btn_1 {
        display: none;
    }

    .card {
        page-break-inside: avoid; /* Avoid page breaks inside the cards */
    }

    .container {
        display: block;
    }

    .container-fluid {
        display: none;
    }

    footer {
        display: none;
    }

    .card {
        height: 300px; /* Set a fixed height for the cards */
    }

    .card-img-top {
        object-fit: cover; /* Ensure the image covers the entire card without distortion */
        height: 40%; /* Make the image take up the full height of the card */
        width: 100%; /* Make the image take up the full width of the card */
    }
}
</style>

<div class="container">
    <div class="row">
        <button class="btn_1" onclick="printTable()">Print</button>
        @foreach($students as $student)
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('students/' . $student->photo) }}" class="card-img-top lazyload" alt="{{ $student->name }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $student->name }}</h5>
                    <p class="card-text">
                        <strong>Registration ID:</strong> {{ $student->reg_id }}<br>
                        <strong>Father's Name:</strong> {{ $student->fname }}<br>
                        <strong>Class:</strong> {{ $student->class->name }}<br>
                        <strong>Address:</strong> {{ $student->address }}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" async></script>

<script>
function printTable() {
    // Open the print dialog
    window.print();
}
</script>
@endsection










