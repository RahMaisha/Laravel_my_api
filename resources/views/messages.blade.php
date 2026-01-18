<!DOCTYPE html>
<html>
<head>
    <title>All Messages</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
<h1 style="text-align:center;">All Messages</h1>
<table>
    <tr>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Message</th>
    </tr>
    @foreach($messages as $msg)
        <tr>
            <td>{{ $msg->name }}</td>
            <td>{{ $msg->phone }}</td>
            <td>{{ $msg->email }}</td>
            <td>{{ $msg->message }}</td>
        </tr>
    @endforeach
</table>
</body>
</html>
