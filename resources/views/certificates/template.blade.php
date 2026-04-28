<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate of Completion</title>
    <style>
        body {
            font-family: Georgia, serif;
            background: #f5f3ea;
            margin: 0;
            padding: 32px;
        }
        .certificate {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border: 10px solid #c8a96b;
            padding: 48px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }
        .title {
            text-align: center;
            font-size: 42px;
            margin-bottom: 12px;
            color: #2c2a24;
            letter-spacing: 1px;
        }
        .subtitle {
            text-align: center;
            font-size: 20px;
            color: #5f5a4d;
            margin-bottom: 36px;
        }
        .name {
            text-align: center;
            font-size: 36px;
            color: #1f3a5f;
            margin: 18px 0;
            font-weight: 700;
        }
        .course {
            text-align: center;
            font-size: 28px;
            color: #2d2d2d;
            margin: 14px 0 24px;
        }
        .content {
            text-align: center;
            font-size: 18px;
            color: #333;
            line-height: 1.6;
        }
        .meta {
            margin-top: 42px;
            display: flex;
            justify-content: space-between;
            font-size: 15px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="title">Certificate of Completion</div>
        <div class="subtitle">E-Learning Course Sharing Platform</div>

        <div class="content">This is to certify that</div>
        <div class="name">{{ $student->name }}</div>

        <div class="content">has successfully completed the course</div>
        <div class="course">{{ $course->title }}</div>

        <div class="content">with all required completion criteria fulfilled.</div>

        <div class="meta">
            <div>
                <strong>Certificate No:</strong> {{ $certificate->certificate_no }}
            </div>
            <div>
                <strong>Issued On:</strong> {{ optional($certificate->issued_at)->format('d M Y') }}
            </div>
        </div>
    </div>
</body>
</html>
