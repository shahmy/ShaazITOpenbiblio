@extends('layouts.app')

@section('title', $title)

@section('content')
    <h1>{{ $title }}</h1>

    @if (isset($msg))
        <p><font class="error">{{ $msg }}</font></p>
    @endif

    <form name="reportcriteriaform" method="GET" action="{{ route('reports.run') }}">
        <input type="hidden" name="type" value="{{ $type }}" />

        @foreach ($params as $param)
            {{-- This part needs to be implemented based on the printForm method --}}
            {{-- For now, I will just display the param array for debugging --}}
            <pre>{{ print_r($param, true) }}</pre>
        @endforeach

        <input type="submit" value="Submit" class="button" />
    </form>
@endsection
