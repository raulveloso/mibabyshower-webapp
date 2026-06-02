<!DOCTYPE html>
<html>
<head>
    <title>Confirmación de Asistencia</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; padding: 20px;">
    <h2>¡Hola, {{ $guest->name }}!</h2>
    <p>Hemos registrado exitosamente tu respuesta para el Baby Shower.</p>
    
    <div style="background-color: #f3f4f6; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <p><strong>Estado:</strong> {{ $guest->status === 'confirmed' ? 'Asistiré' : 'No podré asistir' }}</p>
        <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($babyShower->event_date)->format('d/m/Y') }}</p>
        <p><strong>Lugar:</strong> {{ $babyShower->location }}</p>
    </div>

    <p>Si cambias de opinión o necesitas modificar tu reserva de regalos, por favor contacta a los organizadores.</p>
    <p>¡Gracias!</p>
</body>
</html>