<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $job->position }}</title>
</head>
<body>

    <a href="/jobs">Back to Jobs</a>

    <hr>

    <h1>{{ $job->title }}</h1>
    
    <p><strong>Salary:</strong> {{ number_format($job->salary, 2) }}</p>
    
    <p><strong>Description:</strong> {{ $job->description }}</p>
    
</body>
</html>