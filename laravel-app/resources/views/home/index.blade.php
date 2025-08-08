@extends('layouts.app')

@section('title', __('home.indexHeading'))

@section('content')
    <h1>{{ __('home.indexHeading') }}</h1>

    <p>{{ __('home.indexIntro') }}</p>

    <br><br>
    <table class="primary">
        <tr>
            <th>{{ __('home.indexTab') }}</th>
            <th align="left">{{ __('home.indexDesc') }}</th>
        </tr>
        <tr>
            <td align="center" valign="top" class="primary">
                <a href="{{ route('circ.index') }}">{{ __('home.indexCirc') }}</a><br><br>
                <a href="{{ route('circ.index') }}"><img src="{{ asset('images/circ.png') }}" border="0" width="30" height="30"></a>
            </td>
            <td class="primary">
                {{ __('home.indexCircDesc1') }}
                <ul>
                    <li>{{ __('home.indexCircDesc2') }}</li>
                    <li>{{ __('home.indexCircDesc3') }}</li>
                    <li>{{ __('home.indexCircDesc4') }}</li>
                </ul>
            </td>
        </tr>
        <tr>
            <td align="center" valign="top" class="primary">
                <a href="{{ route('catalog.index') }}">{{ __('home.indexCat') }}</a><br><br>
                <a href="{{ route('catalog.index') }}"><img src="{{ asset('images/catalog.png') }}" border="0" width="30" height="30"></a><br><br>
            </td>
            <td valign="top" class="primary">
                {{ __('home.indexCatDesc1') }}
                <ul>
                    <li>{{ __('home.indexCatDesc2') }}</li>
                </ul>
            </td>
        </tr>
        <tr>
            <td align="center" valign="top" class="primary">
                <a href="{{ route('admin.index') }}">{{ __('home.indexAdmin') }}</a><br><br>
                <a href="{{ route('admin.index') }}"><img src="{{ asset('images/admin.png') }}" border="0" width="30" height="30"></a>
            </td>
            <td class="primary">
                {{ __('home.indexAdminDesc1') }}
                <ul>
                    <li>{{ __('home.indexAdminDesc2') }}</li>
                    <li>{{ __('home.indexAdminDesc3') }}</li>
                    <li>{{ __('home.indexAdminDesc4') }}</li>
                    <li>{{ __('home.indexAdminDesc5') }}</li>
                    <li>{{ __('home.indexAdminDesc6') }}</li>
                </ul>
            </td>
        </tr>
        <tr>
            <td align="center" valign="top" class="primary">
                <a href="{{ route('reports.index') }}">{{ __('home.indexReports') }}</a><br><br>
                <a href="{{ route('reports.index') }}"><img src="{{ asset('images/reports.png') }}" border="0" width="30" height="30"></a><br><br>
            </td>
            <td class="primary" valign="top">
                {{ __('home.indexReportsDesc1') }}
                <ul>
                    <li>{{ __('home.indexReportsDesc2') }}</li>
                    <li>{{ __('home.indexReportsDesc3') }}</li>
                </ul>
            </td>
        </tr>
    </table>
@endsection
