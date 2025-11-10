<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','CRUD Estudiantes')</title>
  @vite(['resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
  <nav class="bg-white shadow">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="{{ route('students.index') }}" class="font-semibold">Estudiantes</a>
      <a href="{{ route('careers.index') }}" class="text-sm">Carreras</a>
    </div>
  </nav>
  <main class="max-w-5xl mx-auto px-4 py-6">
    @include('partials.flash')
    @yield('content')
  </main>
</body>
</html>
