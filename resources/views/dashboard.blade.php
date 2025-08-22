<html>
    <head>
        <title>Dashboard</title>
    </head>

    <body>
        <h1>Dashboard</h1>
        <p>Welcome to the dashboard, {{ auth()->user()->name }}!</p>
        <a href="{{ route('logout') }}" class="btn bg-blue-100 p-3 shadow-sm border rounded-md text-blue-900">
    Logout
</a>
    </body>

</html>