<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Orden #{{ $record->id }}</title>
    <style>
        body {
            font-family: sans-serif;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .details {
            margin-bottom: 20px;
        }

        .details th {
            text-align: left;
            width: 150px;
        }

        .amount {
            font-size: 1.5em;
            font-weight: bold;
            color: #2d3748;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Detalle de Orden #{{ $record->id }}</h1>
        <p>Fecha: {{ $record->order_date }}</p>
    </div>

    <table class="details">
        <tr>
            <th>Cliente ID:</th>
            <td>{{ $record->client_id }}</td>
        </tr>
        <tr>
            <th>Empleado ID:</th>
            <td>{{ $record->employee_id }}</td>
        </tr>
        <tr>
            <th>Estado:</th>
            <td>{{ strtoupper($record->status) }}</td>
        </tr>
        <tr>
            <th>Notas:</th>
            <td>{{ $record->notes ?? 'Sin notas adicionales.' }}</td>
        </tr>
    </table>

    <div style="margin-top: 40px; text-align: right;">
        <h3>Total a Pagar</h3>
        <p class="amount">${{ number_format($record->total_amount, 2) }}</p>
    </div>
</body>

</html>