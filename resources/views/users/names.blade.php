<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
</head>
<body>
    <h1>Users</h1>
    <ul>
        @foreach ($titles as $user)
            <li>
                <a href="/items/{{$user['id']}}" class="text-xl">{{$user['name']}}</a>
            </li>
        @endforeach
        </ul>
</body>
</html>