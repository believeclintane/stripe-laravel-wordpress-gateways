<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }}</title>
</head>
<body>
  <main style="max-width: 640px; margin: 40px auto; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial; line-height: 1.5;">
    <h1>{{ $title }}</h1>
    <p>{{ $message }}</p>
    @if(!empty($ref))
      <p><strong>Reference:</strong> {{ $ref }}</p>
    @endif
    <p style="color:#555; font-size: 0.95rem;">
      If you need help, provide your reference to support.
    </p>
  </main>
</body>
</html>
