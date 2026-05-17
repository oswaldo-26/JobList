<x-layout>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Listing</title>
</head>
<body>
    <h1 align='center'>These are the In Demand IT Jobs Today</h1>
    <hr>

    <ul>
        @foreach($jobs as $job)
            <li>
                <a href="/jobs/{{ $job->id }}" style="color: green;">
                    <strong>{{ $job->title }}</strong> - {{ number_format($job->salary, 2) }}
                </a>
                <hr>
            </li>
        @endforeach
    </ul>
</body>
</html>
</x-layout>