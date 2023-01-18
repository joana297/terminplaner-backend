<!DOCTYPE html>
<html lang="de">
    <head>

    </head>
    <body>
        Hallo {{ $user->name }},<br/>
        Ihr Account wurde soeben auf dem Hochschul-Terminplaner angelegt.<br/>
        Sie können sich nun mit den folgenden Daten auf dem Terminplaner anmelden:</br>
        E-Mail: {{ $user->email }}<br/>
        Passwort: {{ htmlspecialchars($password) }}
    </body>
</html>