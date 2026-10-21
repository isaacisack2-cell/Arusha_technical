<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hacker profile site</title>
</head>
<body style="background-color:#111;color:#00ffcc;font-family:monospace;text-align:center;padding-top:50px;">
    <h1>HACKER PROFILE DASHBOARD</h1>
    <hr style="width:50%; border-color:#00ffcc">
    <h2>Name: IsaacIsack</h2>
    <p>Age: <strong>20</strong></p>
    <p>
        <table border="1" cellpadding="10" cellspacing="0" style="width:45%;margin-left:30%;">
            <tr>
                <th colspan="3">HACKERS</th>
            </tr>
            <tr>
                <th>JINA</th>
                <th>UMRI</th>
                <th>LANGUAGES</th>
            </tr>
            @foreach($hacker as $hack)
            <tr>
                <td>{{ $hack->name }}</td>
                <td>{{ $hack->age }}</td>
                <td><?php $count = 0; ?>
                    <ol>
                        @foreach(explode(',',$hack->languages) as $language)
                            <l1><?= $count++ ?>.{{ trim($language) }}</l1><br>
                        @endforeach
                    </ol>
                </td>
            </tr>
            @endforeach
        </table>
    </p>
</body>
</html>