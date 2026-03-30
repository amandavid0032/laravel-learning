<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #444;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
            transition: border 0.2s;
        }

        input:focus {
            border-color: #3498db;
            outline: none;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-top: 4px;
        }

        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-submit {
            background-color: #27ae60;
            color: #fff;
        }

        .btn-submit:hover {
            background-color: #219150;
        }

        .btn-back {
            background-color: #7f8c8d;
            color: #fff;
        }

        .btn-back:hover {
            background-color: #636e72;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New User</h2>

    <form action="{{ route('addUser')}}" method="POST">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Phone -->
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
            @error('phone')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Age -->
        <div class="form-group">
            <label>Age</label>
            <input type="number" name="age" value="{{ old('age') }}">
            @error('age')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="btn-group">
            <a href="" class="btn btn-back">← Back</a>
            <button type="submit" class="btn btn-submit">Save User</button>
        </div>

    </form>
</div>

</body>
</html>