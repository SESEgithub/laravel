{{--<!DOCTYPE html>--}}
{{--<html lang="en">--}}

{{--<head>--}}
{{--    <meta charset="UTF-8">--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1.0">--}}
{{--    <title>job lists</title>--}}
{{--</head>--}}

{{--<body>--}}

<x-layout>
    <h1>{{$title}}</h1>
    {{-- @if(!empty($jobs))
    <ul>
         @foreach ($jobs as $job)
            <li>{{$job }}</li>
         @endforeach
    </ul>
    @else
       <p>No Jobs Are Available</p>
    @endif --}}


    <ul>
         @forelse ($jobs as $job)
            <li>{{$loop->iteration}}-{{$job }}</li>
    @empty
       <li>No Jobs Are Available</li>
    @endforelse
</ul>
    </x-layout>
{{--</body>--}}

{{--</html>--}}
