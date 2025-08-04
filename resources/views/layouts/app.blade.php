<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>POS - Laravel 11</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    </head>

    <body>
        <div class="d-flex" id="wrapper">
            {{-- Sidebar --}}
            @include('layouts.partials.sidebar')

            <div id="page-content-wrapper" class="w-100">
                {{-- Topbar --}}
                @include('layouts.partials.topbar')

                <div class="container-fluid mt-4">
                    {{-- Main Content --}}
                    @yield('content')
                </div>

                {{-- Footer --}}
                @include('layouts.partials.footer')
            </div>
        </div>


        {{-- Include Bootstrap JS --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        {{-- Include jQuery & DataTables --}}
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

        {{-- Apex hart --}}
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        @yield('scripts')
    </body>

</html>
