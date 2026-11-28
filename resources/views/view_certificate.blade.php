<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Achievement</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<style>body {
    font-family: Roboto;
}


.certificate {
    border: 20px solid #0C5280;
    padding: 25px;
    height: auto;
    position: relative;
}
/*
.body:after {
    content: '';
    top: 0px;
    left: 0px;
    bottom: 0px;
    right: 0px;
    position: absolute;
    background-image: url({{asset('public/assets/kcs.jpeg')}});

    background-image: url({{asset('public/assets/watermark.png')}});
    
    https://image.ibb.co/ckrVv7/water_mark_logo.png
    
    background-repeat: no-repeat;
    background-size: 100%;
    z-index: -1;
}

*/

.image-wrapper {
   
    width: 100%;
    height: auto; /* Adjust the height as per your need */
    overflow: hidden;
}

.image-wrapper img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: contain; /* Ensures the image covers the container */
    z-index: -1; /* Places the image behind other content */
}

body {
    position: relative;
    z-index: 1; /* Ensures body content is on top of the image */
}


.certificate-header > .logo {
    width: 80px;
    height: 80px;
}

.certificate-title {
    text-align: center;    
}

.certificate-body {
    text-align: center;
}

h1 {

    font-weight: 400;
    font-size: 48px;
    color: #0C5280;
}

.student-name {
    font-size: 24px;
}

.certificate-content {
    margin: 0 auto;
    width: 750px;
}

.about-certificate {
    margin: 0 auto;
}
.certificate-footer {
   
    padding: 40px; /* Adds some space inside the footer */
    text-align: right;
  
}

.certificate-footer a {
    color: #007bff; /* Link color */
    text-decoration: none; /* Removes underline from links */
}
.text-right{
    text-align: right;
}
.text-left{
    text-align: left;
}
@print {

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">


}

</style>
<body class="body">
    
<div class="certificate-container">
   
    <div class="certificate">
         <div class="image-wrapper">
    <img src="{{asset('public/assets/kcs.jpeg')}}" alt="Watermark Image">
</div>
        <div class="water-mark-overlay"></div>
        <div class="certificate-header">
            <img src="{!! asset('assets/logo.png') !!}" class="logo" alt="">
        </div>

        <div class="text-right">
                        <p>Date: ____________</p>
                    </div>
        <div class="certificate-body">
    
    
            <h1>{{ $certificates->title }}</h1>
            <p class="student-name">{{ $certificates->recipient }}</p>
            <h4>To whom it may concern</h4>
            <div class="certificate-content">
                <div class="about-certificate">
                    <p>{!! $certificates->description !!}</p>
                </div>
            </div>
                
                  
            <div class="certificate-footer text-muted">
                <div class="row ">
            <div class="col-md-6" style="text-align: left;">
                    
                    <p>Stamp & Signature ______________</p>
                
                    </div>
                <div class="col-md-6">
                    
                        <p>Principal: ______________</p>
                    
                        </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
    </body>

</html>