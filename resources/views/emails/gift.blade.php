<!DOCTYPE html>
<html>
<head>
    <title>Reserva de Regalo Confirmada</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; padding: 20px;">
    <h2>¡Hola, {{ $guest->name }}!</h2>
    <p>Queremos agradecerte de todo corazón por tu generosidad. Hemos registrado exitosamente tu reserva en nuestra mesa de regalos.</p>
    
    <div style="background-color: #eef2ff; border-left: 4px solid #4f46e5; padding: 15px; border-radius: 4px; margin: 20px 0;">
        <p style="margin-top: 0;"><strong>Regalo Reservado:</strong> {{ $gift->name }}</p>
        
        @if($gift->description)
            <p><strong>Detalles:</strong> {{ $gift->description }}</p>
        @endif

        @if($gift->reference_link)
            <p style="margin-bottom: 0;"><strong>Enlace de Referencia:</strong> <a href="{{ $gift->reference_link }}" style="color: #4f46e5;">Ver sugerencia en tienda</a></p>
        @endif
    </div>

    <p>Este detalle significa mucho para nuestra familia. ¡Nos vemos el día del evento!</p>
</body>
</html>