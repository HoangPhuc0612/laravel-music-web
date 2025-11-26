<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.header')
</head>

<body>
    @include('layouts.nav')
    <div>
        @yield('content')
    </div>
    @include('layouts.alert')

    <div style="height: 120px;"></div>
    @yield('footer')

    @include('layouts.scripts')
</body>

</html>
