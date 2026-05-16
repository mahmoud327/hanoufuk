<!DOCTYPE html>
<html>
<head>
    <title>Upload Translations</title>
</head>
<body>
    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="{{ url('/upload-translations') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>اختر ملف الإكسل:</label>
        <input type="file" name="file" required>
        <button type="submit">رفع</button>
    </form>
</body>
</html>
