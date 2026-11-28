<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print ID Cards</title>
    <style>
        body {
            font-size: 14px;
            margin: 0;
            padding: 0;
        }

        .id-card-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* Two cards per row */
            gap: 20px;
            justify-content: center;
            padding: 20px;
        }

        .id-card {
            width: 370px; /* Standard ID card width */
            height: 240px; /* Standard ID card height */
            border: 1px solid #2b1873;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            background: white;
            display: flex;
            position: relative;
            font-family: Arial, sans-serif;
            page-break-inside: avoid;
        }

        .id-card .photo {
            width: 30%; /* Standard photo width */
            border-right: 0px solid #ccc;
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 60px;
            padding-left: 10px;
            /* Added padding */
        }

        .id-card .photo img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;

        }

        .id-card .info {
            top : 34px;
            width: 65%;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: flex-start;
        }

        .id-card .info p {
            font-size: 0.9em;
            margin: 7px 3px;
        }

        .id-card .info p strong {
            display: inline-block;
            width: 120px; /* Consistent label width */
        }

        .id-card .info .name {
            font-size: 1.4em;
            font-weight: bold;
            margin-bottom: 0px;
            padding: 1px;
        }

        .id-card .header {
            background-color: #ffff;
            text-align: center;
            padding: 0px;
            position: absolute;
            width: 100%;
            border: 2px solid  #2b1873;
            
        }


        .id-card .header img {
            width: 18%;
        }

        .id-card .footer {
            background-color: #2b1873;
            color: #fff;
            text-align: center;
            padding: 5px;
            font-size: 0.8em;
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            .id-card-container {
                page-break-inside: avoid;
            }

            .id-card-container {
                grid-template-columns: repeat(2, 1fr); /* Two cards per row */
                gap: 10px;
            }

            @page {
                size: auto;
                margin: 5mm; /* Adjust the margins for print */
            }

            /* Hide print margins and page breaks */
            .id-card {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

<div class="id-card-container">
    @foreach ($students as $student)
        <div class="id-card">
        <div class="header">
        <img src="{{ asset('assets/logo.png') }}" alt="School Logo">
    </div>

            <div class="photo">
                <img src="{{ asset('students/' . $student->photo) }}" alt="{{ $student->name }}">
            </div>
            <div class="info">
                <p class="name">{{ $student->name }}</p>
                <p><strong>ID #:</strong> {{ $student->reg_id }}</p>
                <p><strong>Class:</strong> {{ $student->class->name }}</p>
                {{--<p><strong>Grade/Year:</strong> 11/2024</p>--}}
                <p><strong>Issued On:</strong> {{ date('Y-m-d', strtotime($student->created_at)) }}</p>
            </div>
            <div class="footer">
                {{ $student->address }}
            </div>
        </div>
    @endforeach
</div>

<script>
    window.onload = function() {
        window.print();
    };
</script>

</body>
</html>
