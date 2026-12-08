
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Attendance Management')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F5F7F4;
            margin: 0;
            color: #333;
        }

        header {
            background: #245832;
            color: white;
            padding: 22px 40px;
        }

        header h2 {
            margin: 0;
            font-size: 23px;
        }

        header p {
            margin-bottom: 0;
            color: #dcebdc;
        }

        main {
            max-width: 1150px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }

        h1 {
            color: #245832;
            margin-top: 0;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin: 7px 0 15px;
            border: 1px solid #d1d9d1;
            border-radius: 6px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #2F6B3E;
        }

        label {
            font-weight: bold;
        }

        button, .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #2F6B3E;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover, .btn:hover {
            opacity: 0.88;
        }

        .btn-success {
            background: #2F6B3E;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-secondary {
            background: #6c757d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #e5eae5;
            text-align: left;
        }

        th {
            background: #245832;
            color: white;
        }

        tr:hover td {
            background: #f4f8f3;
        }

        .success {
            background: #dff0e2;
            color: #245832;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 12px;
        }

        .filters {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .filters input, .filters select {
            flex: 1;
            min-width: 150px;
        }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 700px) {
            main {
                margin: 15px;
                padding: 15px;
                overflow-x: auto;
            }

            header {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>School Organization Events Management System</h2>
    <p>Attendance Management Module</p>
</header>

<main>
    @yield('content')
</main>

</body>
</html>
