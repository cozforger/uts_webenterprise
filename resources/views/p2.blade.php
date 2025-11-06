<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Frame Layout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            padding: 40px;
        }
        .frame {
            border: 1px solid #ddd;
            padding: 20px;
            background-color: #fde6da;
            text-align: center;
            font-weight: 500;
        }
        .frame-header {
            background-color: #f77f00;
            color: white;
            font-weight: bold;
        }
        marquee {
            color: #000000ff;
            font-weight: bold;
        }
        .blink {
            animation: blink 1s infinite;
        }
        @keyframes blink {
            50% { opacity: 0; }
        }
        img {
            width: 40%;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container text-center">

    <div class="row mb-3">
        <div class="col frame frame-header">
            First Frame: Name and NIM <br>
            <small>Muhafidh<br>41521010019</small>
            <div class="next-btn">
        <a href="/quiz" class="btn btn-primary">Next →</a>
      </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6 frame">
            <strong>Second Frame</strong><br>
            <ul class="text-start mt-3">
                <li>Lalalala</li>
                <li>Lililili</li>
            </ul>
        </div>
        <div class="col-md-6 frame">
            <strong>Third Frame</strong><br>
            
            <a href="https://www.youtube.com/" target="_blank"><p>Links to favourite sites</p></a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 frame">
            <strong>Fourth Frame</strong><br>
            <marquee behavior="scroll" direction="left">UTS Pemrograman Web Enterprise</marquee>
        </div>
        <div class="col-md-4 frame">
            <strong>Fifth Frame</strong><br>
            <p class="blink mt-2">UTS Pemrograman Web Enterprise</p>
        </div>
        <div class="col-md-4 frame">
            <strong>Sixth Frame</strong><br>
            <img src="thumbnails\flo1.jpg" alt="Example Image">
        </div>
    </div>

</div>

</body>
</html>
