<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav style='position: sticky; background-color: white; top: 0;'>
        <x-nav-link href='/home' style='text-decoration:none'>Home  |</x-nav-link>
        <x-nav-link href='/about' style='text-decoration:none'>About  |</x-nav-link>
        <x-nav-link href='/contact' style='text-decoration:none'>Contact |</x-nav-link>
        <x-nav-link href='/jobs' style='text-decoration:none'>Jobs |</x-nav-link>
        <hr>
    </nav>
    {{ $slot }}
</body>
</html>