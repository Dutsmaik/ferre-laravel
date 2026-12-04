<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #{{ str_pad($venta->id_venta, 6, '0', STR_PAD_LEFT) }} - FerrePinturas Yogurt</title>
    <script src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background: #f1f5f9;
            padding: 20px 10px;
        }
        .ticket-card {
            background: #fff;
            padding: 4mm 2.5mm;
            width: 76mm;
            max-width: 76mm;
            margin: 0 auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            box-sizing: border-box;
            font-size: 9.5px;
        }
        .header { text-align: center; margin-bottom: 8px; }
        .header h1 { font-size: 13px; font-weight: bold; margin-bottom: 2px; letter-spacing: -0.5px; }
        .header p { font-size: 8.5px; margin: 1px 0; color: #333; }
        .divider { border-top: 1px dashed #000; margin: 6px 0; }
        .info-row { display: flex; justify-content: space-between; font-size: 9px; margin-bottom: 2px; }
        .table { width: 100%; border-collapse: collapse; margin: 6px 0; table-layout: fixed; font-size: 9.5px; }
        .table th { text-align: left; font-size: 9.5px; border-bottom: 1px solid #000; padding: 2px 0; }
        .table td { font-size: 9.5px; padding: 3px 0; vertical-align: top; word-break: break-word; }
        .table .num { text-align: right; white-space: nowrap; font-weight: bold; }
        .total-box { margin-top: 4px; font-size: 11px; font-weight: bold; }
        .total-box span:last-child { font-size: 13px; font-weight: 900; white-space: nowrap; }
        .footer { text-align: center; margin-top: 10px; font-size: 8px; line-height: 1.35; color: #444; }
        .actions { text-align: center; margin-top: 16px; }
        .btn { padding: 8px 16px; font-size: 12px; font-weight: bold; cursor: pointer; border-radius: 6px; background: #ea580c; color: #fff; border: none; }
        .btn-secondary { background: #475569; margin-left: 6px; }
        .status-msg { text-align: center; margin-top: 10px; font-size: 11px; font-family: sans-serif; color: #15803d; }
    </style>
</head>
<body>

    <div id="ticketContainer" class="ticket-card">
        <div class="header">
            <h1>FERREPINTURAS YOGURT</h1>
            <p>NIT: 900.123.456-7</p>
            <p>Calle 28 #10-03 &middot; Tel: 300 000 0000</p>
            <p>Ferretería &middot; Pinturas &middot; Colorimetría</p>
        </div>

        <div class="divider"></div>

        <div class="info-row">
            <span>FACTURA / TICKET:</span>
            <strong>#{{ str_pad($venta->id_venta, 6, '0', STR_PAD_LEFT) }}</strong>
        </div>
        <div class="info-row">
            <span>FECHA:</span>
            <span>{{ $venta->fecha_venta ? $venta->fecha_venta->format('d/m/Y H:i:s') : date('d/m/Y H:i:s') }}</span>
        </div>
        <div class="info-row">
            <span>CAJERO:</span>
            <span>{{ $venta->usuario->nombre_completo ?? 'General' }}</span>
        </div>
        <div class="info-row">
            <span>ESTADO:</span>
            <strong>{{ strtoupper($venta->estado) }}</strong>
        </div>
        @if($venta->observaciones)
        <div class="info-row">
            <span>CLIENTE/NOTAS:</span>
            <span>{{ $venta->observaciones }}</span>
        </div>
        @endif
        <div class="info-row">
            <span>FORMA DE PAGO:</span>
            <strong style="text-transform: uppercase;">{{ $venta->metodo_pago ?? 'EFECTIVO' }}</strong>
        </div>
        @if($venta->referencia_pago)
        <div class="info-row">
            <span>REF. AUTORIZACIÓN:</span>
            <span style="font-family: monospace; font-size: 8.5px;">{{ $venta->referencia_pago }}</span>
        </div>
        @endif

        <div class="divider"></div>

        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50%;">DESCRIPCIÓN</th>
                    <th style="width: 18%; text-align: center;">CANT</th>
                    <th class="num" style="width: 32%;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->detalles as $d)
                <tr>
                    <td>
                        <strong>{{ $d->producto->nombre_producto ?? 'Prod #' . $d->id_producto }}</strong>
                        <br><small style="color: #555;">{{ $d->producto->codigo_producto ?? '' }}</small>
                    </td>
                    <td style="text-align: center; font-weight: bold;">{{ $d->cantidad }}</td>
                    <td class="num">$ {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <div class="info-row total-box">
            <span>TOTAL PAGADO:</span>
            <span>$ {{ number_format($venta->total, 0, ',', '.') }}</span>
        </div>

        <div class="divider"></div>

        <div class="footer">
            <p>¡GRACIAS POR SU COMPRA!</p>
            <p>Conserve este tiquete para cualquier reclamo o garantía.</p>
            <p>Venta emitida por FerrePinturas Yogurt POS</p>
        </div>
    </div>

    <div class="actions">
        <button id="btnDownloadTicket" onclick="downloadTicketPdf()" class="btn">
            Descargar PDF
        </button>
        <button onclick="window.close()" class="btn btn-secondary">Cerrar</button>
    </div>
    <div id="statusDownloadMsg" class="status-msg"></div>

    <script>
        function downloadTicketPdf() {
            const ticket = document.getElementById('ticketContainer');
            const fileName = 'Ticket_Venta_{{ str_pad($venta->id_venta, 6, "0", STR_PAD_LEFT) }}.pdf';
            const btn = document.getElementById('btnDownloadTicket');
            if (btn) btn.disabled = true;

            const opt = {
                margin:       [2, 2, 2, 2],
                filename:     fileName,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, logging: false, scrollX: 0, scrollY: 0 },
                jsPDF:        { unit: 'mm', format: [80, {{ max(140, 115 + $venta->detalles->count() * 13) }}], orientation: 'portrait' }
            };

            if (typeof html2pdf !== 'undefined') {
                html2pdf().set(opt).from(ticket).save().then(() => {
                    if (btn) btn.disabled = false;
                    const msg = document.getElementById('statusDownloadMsg');
                    if (msg) msg.textContent = '¡Ticket descargado como ' + fileName + '!';
                }).catch(() => {
                    if (btn) btn.disabled = false;
                    window.print();
                });
            } else {
                if (btn) btn.disabled = false;
                window.print();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(downloadTicketPdf, 350);
        });
    </script>
</body>
</html>
