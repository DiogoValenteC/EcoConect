{{-- resources/views/components/guest-layout.blade.php --}}
<!doctype html>
<html lang="pt-BR" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $title ?? 'EcoConect' }}</title>
  @vite(['resources/js/app.js'])  {{-- carrega Twind via app.js --}}
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-slate-900 dark:text-slate-100">
  <div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md">
      {{ $slot }}
    </div>
  </div>
</body>
</html>
