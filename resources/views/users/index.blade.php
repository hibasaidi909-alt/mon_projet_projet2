<!DOCTYPE html>
<html>
<head>
    <title>Liste des utilisateurs</title>
    <style>
        table{
            border-collapse: collapse;
            width: 60%;
            margin: 40px auto;
        }
        th, td{
            border:1px solid black;
            padding:10px;
            text-align:center;
        }
        th{
            background-color:#f2f2f2;
        }
    </style>
</head>
<body>

<h2 style="text-align:center">Liste des utilisateurs</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Email</th>
        <th>Date création</th>
    </tr>

    @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->created_at }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>