<h1>Profile page</h1>
<h3>name: {{ $name }}</h3>
<h3>major: {{ $major }}</h3>
<h1>subjects:</h1>
<ul>
    @foreach ($subject as $sub)
        <li>{{ $sub }}</li>
    @endforeach
</ul>
<h1>skills:</h1>
<ul>
    @foreach ($skills as $s)
        <li>{{ $s }}</li>
    @endforeach
</ul>

<h2>All students</h2>
@foreach ($student as $s)
    <h3>{{ $s['name'] }}</h3>
    <ul>
        @foreach ($s['skills'] as $sk)
            <li>{{ $sk }}</li>
        @endforeach
    </ul>
@endforeach