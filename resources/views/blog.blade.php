<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog</title>
    <style>
        body {
            background-color: lightblue;
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .artikel-1, .artikel-2 {
            margin: 20px;
            padding: 10px;
            border: 1px solid black;
            background-color: white;
            width: 300px;
            display:flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .artikel-1 h1, .artikel-2 h1 {
            color: darkblue;
        }
    </style>
</head>
<body>
    <div class="artikel-1">
        <h1>Why i like music</h1>
        <p>Because i love it</p>
    </div>
    <div class="artikel-2">
        <h1>Why am i a bassist</h1>
        <p>Because my friends told me to</p>
    </div>
</body>
</html>