<!DOCTYPE html>
<html>
<head>
    <title>QR Code Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
<div class="card p-4 shadow-lg" style="width: 400px;">
    <h3 class="text-center mb-4">QR Code Generator</h3>

    <form action="{{ route('qrcode.generate') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="text" class="form-control" placeholder="Enter text or URL" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Generate QR Code</button>
    </form>

    @if(isset($qrCode))
        <div class="text-center mt-4">
            {!! $qrCode !!}

            <div class="mt-3">
                <a href="{{ route('qrcode.download', ['text' => $text]) }}" class="btn btn-success w-100">
                    Download as PNG
                </a>
            </div>
        </div>
    @endif
</div>
</body>
</html>
