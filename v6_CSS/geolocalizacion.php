<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geolocalización</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        #mymap {
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            width: 300px; /* Ajusta el ancho si no queda */
            height: 150px; /* Ajusta la altura si no queda */
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        h2 {
            margin: 0 0 10px;
            color: #007bff;
        }

        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div id="mymap"></div>
    <script type="text/javascript">
        var options = {
            enableHighAccuracy: true,
            timeout: 5000,
            maximumAge: 0
        };

        function success(position) {
            let coords = position.coords;
            document.getElementById("mymap").innerHTML = "Latitud: " + coords.latitude + "<br> Longitud: " + coords.longitude;
        }

        function error(err) {
            document.getElementById("mymap").innerHTML = "<p class='error-message'>Error: " + err.message + "</p>";
        }

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(success, error, options);
        } else {
            alert('Tu navegador no soporta geolocalización.');
        }
    </script>
</body>
</html>
