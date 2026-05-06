<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Certificate of Completion</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            color: #1f2937;
            text-align: center;
            border: 10px solid #4f46e5;
            padding: 40px;
            height: 100%;
            box-sizing: border-box;
        }

        .header {
            margin-bottom: 40px;
        }

        .title {
            font-size: 50px;
            font-weight: bold;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 20px;
            color: #6b7280;
        }

        .content {
            margin-bottom: 50px;
        }

        .recipient-name {
            font-size: 40px;
            font-weight: bold;
            color: #4f46e5;
            margin: 20px 0;
            border-bottom: 2px solid #e5e7eb;
            display: inline-block;
            padding-bottom: 10px;
        }

        .course-name {
            font-size: 30px;
            font-weight: bold;
            color: #111827;
            margin: 20px 0;
        }

        .footer {
            margin-top: 60px;
            width: 100%;
        }

        .signature-block {
            float: left;
            width: 40%;
            text-align: center;
        }

        .date-block {
            float: right;
            width: 40%;
            text-align: center;
        }

        .line {
            border-bottom: 1px solid #9ca3af;
            margin-bottom: 10px;
            width: 80%;
            margin-left: 10%;
        }

        .label {
            font-size: 14px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .id {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">Certificate of Completion</div>
        <div class="subtitle">This is to certify that</div>
    </div>

    <div class="content">
        <div class="recipient-name">{{ $user->name }}</div>
        <div class="subtitle">has successfully completed the course</div>
        <div class="course-name">{{ $course->title }}</div>
    </div>

    <div class="footer">
        <div class="signature-block">
            <div class="line"></div>
            <div class="label">Instructor</div>
        </div>
        <div class="date-block">
            <div class="line"></div>
            <div class="label">{{ $issueDate }}</div>
        </div>
    </div>

    <div class="id">
        Certificate ID: {{ $certificateNumber }}
    </div>
</body>

</html>
