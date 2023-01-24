<!DOCTYPE html>
<html lang="de">
    <head>

    </head>
    <body>
        Hallo {{ $user->name }},<br/>
        Sie haben soeben folgende Benachrichtigung auf dem Terminplaner erhalten:<br/>
        <hr>
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
    </body>
</html>