@extends('layouts.app')

@section('title', __('reports.reportResults'))

@section('content')
    <h1>{{ __('reports.reportResults') }}</h1>

    @if (isset($msg))
        <p><font class="error">{{ $msg }}</font></p>
    @endif

    @if ($count == 0)
        <p>{{ __('reports.noResultsFound') }}</p>
    @else
        <p>{{ $count }} {{ __('reports.resultsFound') }}</p>

        @if ($format == 'paged')
            {{-- Pagination links --}}
            {{ $results->links() }}
        @endif

        <table class="resultshead">
            <tr>
                <th>{{ __('reports.reportResults') }}:</th>
                <td class="resultshead">
                    <table class="buttons">
                        <tr>
                            {{-- Report actions --}}
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- Results table --}}
        {{-- This part needs to be implemented based on the Table class --}}
        {{-- For now, I will just display the results array for debugging --}}
        <pre>{{ print_r($results, true) }}</pre>

        @if ($format == 'paged')
            {{-- Pagination links --}}
            {{ $results->links() }}
        @endif
    @endif
@endsection
