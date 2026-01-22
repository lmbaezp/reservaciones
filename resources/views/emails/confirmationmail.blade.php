<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <title>Confirmación de Reserva | Sistema de Reservas AF</title>
</head>
<body>
    <h2>Hola {{ $data['name'] }} {{ $data['lastname']}}</h2>
    <p>Tu reserva ha sido generada correctamente</p>
    <p><strong>Detalles de la reserva:</strong></p>
    <ul>
        <li><strong>Lugar:</strong> {{ $data['placeName'] }}</li>
        <li><strong>Fecha:</strong> {{ $data['reservationDate'] }}</li>
        <li><strong>Hora de inicio:</strong> {{ $data['startTime'] }}</li>
        <li><strong>Hora Fin:</strong> {{ $data['endTime'] }}</li>
        <li><strong>Costo total:</strong> {{ $data['total'] }}USD</li>
    </ul>
    <p>Gracias por utilizar nuestros servicios</p>
    <p>¡Te esperamos!</p>
</body>
</html>

