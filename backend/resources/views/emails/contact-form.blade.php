<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Baru dari Contact Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #f97316;
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px 20px;
            background-color: #f9f9f9;
        }
        .field {
            margin-bottom: 20px;
            background-color: white;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #f97316;
        }
        .label {
            font-weight: bold;
            color: #555;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .value {
            color: #333;
            font-size: 16px;
        }
        .message-box {
            background-color: white;
            padding: 20px;
            border-left: 4px solid #f97316;
            margin-top: 20px;
            border-radius: 5px;
        }
        .message-content {
            white-space: pre-wrap;
            color: #333;
            font-size: 15px;
            line-height: 1.8;
        }
        .footer {
            background-color: #f4f4f4;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h2>Pesan Baru dari Contact Form</h2>
        </div>
        <div class="content">
            <div class="field">
                <div class="label">Nama</div>
                <div class="value">{{ $name }}</div>
            </div>
            <div class="field">
                <div class="label">Email</div>
                <div class="value">{{ $email }}</div>
            </div>
            @if($subject)
            <div class="field">
                <div class="label">Subject</div>
                <div class="value">{{ $subject }}</div>
            </div>
            @endif
            <div class="message-box">
                <div class="label">Pesan</div>
                <div class="message-content">{{ $messageText ?? '' }}</div>
            </div>
        </div>
        <div class="footer">
            <p>Email ini dikirim dari form contact website Villa Agency</p>
            <p>Anda dapat membalas email ini langsung ke: {{ $email }}</p>
        </div>
    </div>
</body>
</html>
