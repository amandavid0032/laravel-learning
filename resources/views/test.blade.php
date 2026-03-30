<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Table</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h1 {
            color: #333;
        }

        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s ease;
        }

        .btn-add {
            background-color: #27ae60;
            color: #fff;
        }

        .btn-add:hover {
            background-color: #219150;
        }

        .btn-view {
            background-color: #3498db;
            color: #fff;
        }

        .btn-edit {
            background-color: #f39c12;
            color: #fff;
        }

        .btn-delete {
            background-color: #e74c3c;
            color: #fff;
        }

        .btn:hover {
            opacity: 0.85;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        thead {
            background-color: #2c3e50;
            color: #fff;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            font-size: 13px;
            text-transform: uppercase;
        }

        tbody tr {
            border-bottom: 1px solid #eee;
            transition: background 0.2s ease;
        }

        tbody tr:hover {
            background-color: #f1f7ff;
        }

        td {
            font-size: 14px;
            color: #555;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        @media (max-width: 600px) {
            .actions {
                flex-direction: column;
            }

            th, td {
                font-size: 12px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Header Section -->
    <div class="header">
        <h1>User List</h1>
        <a href="/newuser" class="btn btn-add">+ Add New User</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Department</th>
                <th>city</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->department_name}}</td>
                    <td>{{ $user->city}}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->age }}</td>

                    <td class="actions">
                        <!-- View -->
                        <a href="" class="btn btn-view">View</a>

                        <!-- Edit -->
                        <a href="" class="btn btn-edit">Edit</a>

                        <!-- Delete -->
                        <form action="" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </td>

                </tr>
               
            @endforeach
        </tbody>
         <div class="mt-5">
                    {{-- {{ $data->links()}} --}}
                </div>
    </table>

</div>

</body>
</html>