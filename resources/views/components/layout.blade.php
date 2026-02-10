<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GreenTech | Professional Farming & Gardening Supplies</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    @include('config.tailwind')
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#fcfdfb] text-slate-800 font-sans min-h-screen flex flex-col">
@include('components.header')
    {{ $slot }}
@include('components.footer')
</body>
</html>
