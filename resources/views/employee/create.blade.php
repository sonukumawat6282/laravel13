
<!DOCTYPE html>
<html>
<head>
    <title>Create Employee</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            padding: 40px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        }

        h2 {
            color: #222;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #2563eb;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .btn {
            width: 100%;
            padding: 13px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }

        @media(max-width: 500px) {
            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ url('/employees') }}" class="back">
        ← Back to Employees
    </a>

    <h2>Create Employee</h2>

    <p class="subtitle">
        Enter employee information below.
    </p>

    @if($errors->any())
        <div style="color:red; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action=" " method="POST">

        @csrf

        <div class="form-group">
            <label>Employee Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   placeholder="Enter employee name" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter email address" required>
        </div>

        <div class="row">

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone"
                       value="{{ old('phone') }}"
                       placeholder="Enter phone number" required>
            </div>

            <div class="form-group">
                <label>Salary</label>
                <input type="number" name="salary"
                       value="{{ old('salary') }}"
                       placeholder="Enter salary"
                       min="0" step="0.01" required>
            </div>

        </div>

        <button type="submit" class="btn">
            Save Employee
        </button>

    </form>

</div>

</body>
</html>
