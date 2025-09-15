<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    {{-- 
    This is a comment in Blade template
    This is second line of the comment
     --}}

    @for ($i = 0; $i < 5; $i++)
        <p>{{ $i }}</p>

        @if ($i==5)
            <h1>Value of x is 5</h1>
        @endif
    @endfor

    <h1>This page is about us </h1>
    <h2>Name: {{ $name }}</h2>
    <h2>Email: {{ $email }}</h2>

    @include('SubViews.Input', ['myName' => 'This is my name'])
</body>
</html>