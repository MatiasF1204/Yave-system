<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Comprobante de venta</title>

    {{-- Estilos --}}
    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333333;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #198754;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header td {
            vertical-align: middle;
        }

        .logo {
            width: 125px;
        }

        .company-info {
            text-align: right;
        }

        .company-name {
            font-size: 19px;
            font-weight: bold;
            color: #198754;
        }

        .document-title {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #198754;
            border-bottom: 1px solid #dddddd;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .info-table {
            width: 100%;
        }

        .info-table td {
            padding: 5px 0;
        }

        .label {
            font-weight: bold;
            color: #555555;
        }

        table.products {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .products th {
            background-color: #198754;
            color: white;
            padding: 9px 7px;
            text-align: left;
        }

        .products td {
            border-bottom: 1px solid #e5e5e5;
            padding: 9px 7px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .payments {
            width: 100%;
            border-collapse: collapse;
        }

        .payments td {
            padding: 6px 4px;
            border-bottom: 1px solid #eeeeee;
        }

        .total-container {
            margin-top: 20px;
            text-align: right;
        }

        .total {
            display: inline-block;
            background-color: #f1f8f4;
            border: 1px solid #198754;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            color: #198754;
        }

        .footer {
            margin-top: 45px;
            padding-top: 12px;
            border-top: 1px solid #dddddd;
            text-align: center;
            color: #777777;
            font-size: 9px;
        }
    </style>
</head>

<body>
    {{-- Encabezado --}}
    <table class="header">
        <tr>
            <td>
                <img src="{{ public_path('images/logo-color.png') }}" class="logo" alt="Productos YAVÉ">
            </td>

            <td class="company-info">
                <div class="company-name">PRODUCTOS YAVÉ</div>
                <div>Comprobante de venta</div>
            </td>
        </tr>
    </table>

    {{-- Información de la venta --}}
    <div class="section">
        <div class="document-title">
            Venta #{{ $sale->sale_id }}
        </div>

        <table class="info-table">
            <tr>
                <td>
                    <span class="label">Fecha:</span>
                    {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Vendedor:</span>
                    {{ $sale->user->name ?? 'No disponible' }}
                </td>
            </tr>
            <tr>
                <td>
                    @if ($sale->status === 'active')
                        <span class="label">Estado:</span>
                        Activa
                    @else
                        <span class="label">Estado:</span>
                        Anulada
                    @endif
                </td>
            </tr>
        </table>
    </div>

    {{-- Información del cliente --}}
    <div class="section">
        <div class="section-title">Datos del cliente</div>

        <table class="info-table">
            <tr>
                <td>
                    <span class="label">Cliente:</span>
                    {{ $sale->client->full_name ?? 'Consumidor final' }}
                </td>
            </tr>

            @if ($sale->client)
                <tr>
                    <td>
                        <span class="label">DNI:</span>
                        {{ $sale->client->dni }}
                    </td>

                    <td>
                        <span class="label">Teléfono:</span>
                        {{ $sale->client->phone ?? 'No registrado' }}
                    </td>
                </tr>
            @endif
        </table>
    </div>

    {{-- Productos --}}
    <div class="section">
        <div class="section-title">Detalle de productos</div>

        <table class="products">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th class="text-center">Cantidad</th>
                    <th class="text-right">Precio unitario</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($sale->details as $detail)
                    <tr>
                        <td>
                            {{ $detail->product->name ?? 'Producto no disponible' }}
                        </td>

                        <td class="text-center">
                            {{ $detail->quantity }}
                        </td>

                        <td class="text-right">
                            ${{ number_format($detail->unit_price, 2, ',', '.') }}
                        </td>

                        <td class="text-right">
                            ${{ number_format($detail->subtotal, 2, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Medios de pago --}}
    <div class="section">
        <div class="section-title">Medios de pago</div>

        <table class="payments">
            @foreach ($sale->payments as $payment)
                <tr>
                    <td>
                        {{ $payment->paymentMethod->name ?? 'Medio de pago no disponible' }}
                    </td>

                    <td class="text-right">
                        ${{ number_format($payment->amount, 2, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

    {{-- Total --}}
    <div class="total-container">
        <div class="total">
            TOTAL: ${{ number_format($sale->total, 2, ',', '.') }}
        </div>
    </div>

    {{-- Pie --}}
    <div class="footer">
        Gracias por confiar en Productos YAVÉ.
        <br>
        Comprobante generado digitalmente.
    </div>
</body>

</html>
