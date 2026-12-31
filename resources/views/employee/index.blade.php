
<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 {
            color: #222;
        }

        .create-btn {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .create-btn:hover {
            background: #1d4ed8;
        }

        .search {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8fafc;
            color: #555;
            font-size: 13px;
        }

        td {
            color: #444;
            font-size: 14px;
        }

        .status {
            background: #dcfce7;
            color: #15803d;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .inactive {
            background: #fee2e2;
            color: #dc2626;
        }

        .edit {
            color: #2563eb;
            cursor: pointer;
            margin-right: 10px;
        }

        .delete {
            color: #dc2626;
            cursor: pointer;
        }

        @media(max-width: 700px) {
            body {
                padding: 10px;
            }

            .container {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h2>Employee Management</h2>
            <p style="color:#888; margin-top:5px;">
                Manage your employees
            </p>
        </div>

        <button class="create-btn">
            + Create Employee
        </button>
    </div>

    <input type="text"
           class="search"
           placeholder="Search employees...">

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Position</th>
                <th>Salary</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($employees as $employee)
                <tr>
                    <td>{{ $employee->id }}</td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->details->position ?? 'N/A' }}</td>
                    <td>{{ $employee->details->salary ?? 'N/A' }}</td>
                    <td><span class="status">{{ $employee->details->is_active ?? 'N/A' ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <span class="edit">Edit</span>
                        <span class="delete">Delete</span>
                    </td>
                </tr>
            @endforeach
        
       
        </tbody>
    </table>

</div>

</body>
</html>
