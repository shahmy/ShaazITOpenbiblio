<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'OpenBiblio')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Add any other CSS or JS files here -->
</head>
<body>
    <div class="headertop">
        <div class="headertop1">
            <div class="primary headerBiblioInfo">
                <div class=" title headerBiblioSingleInfo">
                    <font class="small">{{ __('shared.headerTodaysDate') }} {{ date(__('shared.headerDateFormat')) }}</font>
                </div>
                <div class=" title headerBiblioSingleInfo">
                    <font class="small">@if (config('openbiblio.library_hours')) {{ __('shared.headerLibraryHours') }} {{ config('openbiblio.library_hours') }} @endif</font>
                </div>
                <div class=" title headerBiblioSingleInfo">
                    <font class="small">@if (config('openbiblio.library_phone')) {{ __('shared.headerLibraryPhone') }} {{ config('openbiblio.library_phone') }} @endif</font>
                </div>
            </div>
            <div class="title">
                @if (config('openbiblio.library_image_url'))
                    <div id="logo"><a href="{{ config('openbiblio.opac_url') }}" rel="noopener noreferrer"><img id="imglogo" src="{{ config('openbiblio.library_image_url') }}" border="0"></a></div>
                @endif
                @if (!config('openbiblio.library_use_image_only'))
                    <div id="headertitle"> {{ config('openbiblio.library_name') }}</div>
                @endif
            </div>
        </div>

        <div class="navigationTop">
            <div class="tab{{ request()->is('home') ? '1' : '2' }} tabnew"><a href="{{ route('home') }}" class="tab">{{ __('shared.headerHome') }}</a></div>
            <div class="tab{{ request()->is('circ/*') ? '1' : '2' }} tabnew"><a href="{{ route('circ.index') }}" class="tab">{{ __('shared.headerCirculation') }}</a></div>
            <div class="tab{{ request()->is('catalog/*') ? '1' : '2' }} tabnew"><a href="{{ route('catalog.index') }}" class="tab">{{ __('shared.headerCataloging') }}</a></div>
            <div class="tab{{ request()->is('admin/*') ? '1' : '2' }} tabnew"><a href="{{ route('admin.index') }}" class="tab">{{ __('shared.headerAdmin') }}</a></div>
            <div class="tab{{ request()->is('reports/*') ? '1' : '2' }} tabnew"><a href="{{ route('reports.index') }}" class="tab">{{ __('shared.headerReports') }}</a></div>
        </div>
    </div>

    <table style="height: 100%; width: 100%; border: none; border-spacing: 0px">
        <tr bgcolor="{{ config('openbiblio.alt1_bg') }}">
            <td colspan="6"><img src="{{ asset('images/shim.gif') }}" width="1" height="15" border="0"></td>
        </tr>
        <tr>
            <td class="navigationLeft" valign="top" bgcolor="{{ config('openbiblio.alt1_bg') }}">
                <font class="alt1">
                    @include('navbars.' . $tab)
                </font>
                <br><br><br><br>
            </td>
            <td bgcolor="{{ config('openbiblio.border_color') }}"><img src="{{ asset('images/shim.gif') }}" width="0" height="1" border="0"></td>
            <td class="ContentBody" height="100%" width="100%" valign="top">
                <font class="primary">
                    <br>
                    @yield('content')
                    <br><br><br>
                </font>
            </td>
        </tr>
    </table>

    <font face="Arial, Helvetica, sans-serif" size="1" color="{{ config('openbiblio.primary_font_color') }}">
        <span class="footer">
            <p>
                @if (config('openbiblio.library_url'))
                    <a href="{{ config('openbiblio.library_url') }}">{{ __('shared.footerLibraryHome') }}</a> |
                @endif
                @if (config('openbiblio.opac_url'))
                    <a href="{{ config('openbiblio.opac_url') }}">{{ __('shared.footerOPAC') }}</a> |
                @endif
                <a href="javascript:popSecondary('{{ route('help') }}@if(isset($helpPage))?page={{ $helpPage }}@endif')">{{ __('shared.footerHelp') }}</a>
            </p>
            <p>
                <a href="https://openbiblio.de/"><img src="{{ asset('images/powered_by_openbiblio.gif') }}" width="125" height="44" border="0"></a>
            </p>
            <p class="footerInfo">
                {{ __('shared.footerPoweredBy') }} {{ config('openbiblio.code_version') }}
                {{ __('shared.footerDatabaseVersion') }} {{ config('openbiblio.db_version') }}<br>
                {{ __('shared.footerCopyright') }} &copy; 2002-2024 Dave Stevens, et al.<br>
                {{ __('shared.footerUnderThe') }} <a href="{{ route('copying') }}">{{ __('shared.footerGPL') }}</a>
            </p>
        </span>
        <br>
    </font>
</body>
</html>
