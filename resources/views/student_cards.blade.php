@extends('layout.default')

@section('content')
<style>
     body {
            font-size: 14px;
            margin: 0;
            padding: 0;
        }

        .id-card-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* Two cards per row */
            gap: 20px;
            justify-content: center;
            padding: 20px;
        }

        .id-card {
            width: 390px; /* Standard ID card width */
            height: 240px; /* Standard ID card height */
            border: 2px solid #2b1873;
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
            
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: flex-start;
            position: relative;
        }

        .id-card .info p {
            font-size: 0.9em;
            margin: 2px 3px;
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
                gap: 8px;
            }

            @page {
                size: auto;
                margin: 8mm; /* Adjust the margins for print */
            }

            /* Hide print margins and page breaks */
            .id-card {
                page-break-inside: avoid;
            }
        }
</style>

<div class="container-fluid p-0">
    <div class="row">
        <div class="col-12">
            <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
                <div class="page_title_left d-flex align-items-center">
                    <h3 class="f_s_25 f_w_700 dark_text mr_30">
                        <button class="btn_1" target="_blank" onclick="printTable()">Print</button>
                    </h3>
                    <ol class="breadcrumb page_bradcam mb-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Home</a></li>
                        <li class="breadcrumb-item active">Analytic</li>
                    </ol>
                </div>
                <div class="page_title_right d-flex align-items-center">
                    <div class="dropdown">
                        <select class="form-select" aria-label="Select Class" id="classSelect">
                            <option value="">Select a class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="page_date_button d-flex align-items-center ml-3">
                        <img src="img/icon/calender_icon.svg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="white_card card_height_100 mb_30">
                <div class="white_card_body">
                    <div class="QA_section">
                        <div class="id-card-container" id="student">
                            <!-- Student cards will be injected here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" async></script>

<script>
function printTable() {
    let classId = $('#classSelect').val();

    // Open new window with limited student data
    if (classId) {
        let url = `/cardsprint/${classId}`;
        window.open(url, '_blank');
    } else {
        alert("Please select a class to print the cards.");
    }
}


$(document).ready(function() {
    // Trigger fetching students when the class selection changes
    $('#classSelect').on('change', function() {
        let classId = $(this).val();
console.log(classId);

        fetchStudents(classId);

    });

    function fetchStudents(classId) {
        $.ajax({
            url: '/students/class/' + classId + '/',
            method: 'GET',
            //data: { class_id: classId },
            success: function(response) {
                let studentCards = '';
                
                if (response.length > 0) {
                    response.forEach(student => {
                        let createdAt = new Date(student.created_at);
                        let formattedDate = createdAt.getFullYear() + '-' + 
                                            ('0' + (createdAt.getMonth() + 1)).slice(-2) + '-' + 
                                            ('0' + createdAt.getDate()).slice(-2);

                        let photoUrl = `{{ asset('students') }}/${student.photo}`;
                        let logoUrl = `{{ asset('assets/logo.png') }}`;

                        studentCards += `
                            <div class="id-card">
                                <div class="header">
                                    <img src="${logoUrl}" alt="University Logo">
                                </div>
                                <div class="photo">
                                    <img src="${photoUrl}" alt="${student.name}">
                                </div>
                                <div class="info">
                                    <p class="name"><strong>${student.name}</strong></p>
                                    <p><strong>ID #:</strong> ${student.reg_id}</p>
                                    <p><strong>Class:</strong>${student.class.name}</p>
                                   {{-- <p><strong>Grade/Year:</strong> 11/2024</p>--}}
                                    <p><strong>Issued On:</strong> ${formattedDate}</p>
                                </div>
                                <div class="footer">
                                    ${student.address}
                                </div>
                            </div>
                        `;
                    });
                } else {
                    studentCards = '<p>No students found for the selected class.</p>';
                }

                $('#student').html(studentCards);
                lazySizes.init();
            },
            error: function(error) {
                console.error('Error fetching student data:', error);
            }
        });
    }
});


</script>


