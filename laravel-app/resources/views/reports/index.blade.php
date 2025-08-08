@extends('layouts.app')

@section('title', __('reports.reportListHdr'))

@section('content')
    <h1>{{ __('reports.reportListHdr') }}</h1>

    <p>{{ __('reports.reportListDesc') }}</p>
    <ul>
        @foreach ($reports as $category => $reportList)
            <li class="report_category">
                <strong>{{ __($category) }}</strong>
                <ul>
                    @foreach ($reportList as $type => $title)
                        <li><a href="{{ route('reports.criteria', ['type' => $type]) }}">{{ $title }}</a></li>
                    @endforeach
                </ul>
            </li>
        @endforeach
        @if ($errors)
            <li class="report_category">
                <strong>{{ __('reports.reportErrors') }}</strong>
                <ul>
                    @foreach ($errors as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </li>
        @endif
    </ul>
@endsection
