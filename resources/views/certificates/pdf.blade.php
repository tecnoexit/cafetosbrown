<html>
<head>
<meta charset="utf-8">
<style>
    @page { margin: 18px 22px; }
    body { font-family: DejaVu Serif, Georgia, serif; color: #1f2a1f; }
    .frame { border: 2px solid #2f5b3a; padding: 16px 20px; }
    .inner { border: 1px solid #c9b79f; padding: 20px 24px; }
    .top { border-bottom: 1px solid #e6e0d6; padding-bottom: 10px; }
    .top table { width:100%; }
    .brand { font-size: 17px; font-weight: bold; color: #2f5b3a; }
    .sub { font-size: 10px; color: #6b6b6b; }
    h1 { font-size: 25px; text-align: center; margin: 12px 0 2px; letter-spacing: .05em; text-transform: uppercase; color: #2f5b3a; }
    .kicker { text-align:center; font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: #7a4b2f; }
    .cert-number { text-align:center; font-size: 11px; color: #6b6b6b; margin-bottom: 10px; }
    .intro { text-align:center; font-size: 13px; line-height: 1.6; margin: 8px auto; }
    .name { font-size: 20px; text-align:center; color: #7a4b2f; font-weight: bold; margin: 6px 0; }
    .content { width:100%; margin-top: 10px; }
    .content td { vertical-align: top; }
    table.details { width: 100%; border-collapse: collapse; }
    table.details td { padding: 5px 8px; border-bottom: 1px solid #eee7dc; font-size: 11px; }
    table.details .label { color: #6b6b6b; width: 34%; }
    table.details .value { color: #1f2a1f; font-weight: bold; }
    .photo-box { text-align:center; font-size: 9px; color:#6b6b6b; }
    .photo { width: 150px; height: 130px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; }
    .photo-placeholder { width:150px; height:130px; border:1px dashed #c9b79f; border-radius:8px; text-align:center; padding-top:50px; color:#9a8a72; font-size:10px; }
    .bottom { width:100%; margin-top: 12px; }
    .bottom td { vertical-align: bottom; }
    .sign { text-align:center; font-size: 10px; color:#444; }
    .sign .line { border-top: 1px solid #7a4b2f; width: 190px; margin: 6px auto 3px; padding-top: 3px; }
    .qrbox { text-align:center; font-size: 8px; color:#6b6b6b; }
    .footer-note { font-size: 8px; color: #8a8a8a; text-align:center; margin-top: 10px; }
</style>
</head>
<body>
<div class="frame">
    <div class="inner">
        <div class="top">
            <table>
                <tr>
                    <td>
                        <div class="brand">CafetosBrown</div>
                        <div class="sub">Café cultivado en Almirante Brown, Buenos Aires</div>
                    </td>
                    <td style="text-align:right">
                        @if(!empty($logoPath) && file_exists($logoPath))
                            <img src="{{ $logoPath }}" style="height:42px" alt="Logo">
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="kicker">{{ $order->type === 'membership' ? 'Certificado de adopción' : 'Certificado de compra' }}</div>
        <h1>{{ $order->type === 'membership' ? 'Adopción de cafeto' : 'Compra definitiva' }}</h1>
        <div class="cert-number">Certificado N° {{ $certificateNumber }}</div>

        <div class="intro">
            Se certifica que
            <div class="name">{{ $payload['buyer_name'] }}</div>
            @if($order->type === 'membership')
                es adoptante de un cafeto del proyecto <strong>CafetosBrown</strong>, con membresía mensual activa, y cuenta con acceso al seguimiento de su planta conforme a las condiciones del programa.
            @else
                es titular de la compra definitiva de un cafeto del proyecto <strong>CafetosBrown</strong>, con derecho a retiro o envío coordinado, certificado digital y seguimiento de su planta.
            @endif
        </div>

        <table class="content">
            <tr>
                <td width="68%">
                    <table class="details">
                        <tr><td class="label">Fecha de emisión</td><td class="value">{{ $payload['issued_at'] }}</td></tr>
                        <tr><td class="label">Tipo de operación</td><td class="value">{{ $order->type === 'membership' ? 'Membresía / Adopción mensual' : 'Compra definitiva' }}</td></tr>
                        <tr><td class="label">Producto</td><td class="value">{{ $payload['product'] ?? 'Cafeto' }}</td></tr>
                        <tr><td class="label">Cafeto / Identificador</td><td class="value">{{ $payload['plant_code'] ?? 'Asignación pendiente' }} {{ $payload['plant_name'] ? '· '.$payload['plant_name'] : '' }}</td></tr>
                        <tr><td class="label">Pedido</td><td class="value">#{{ $order->id }}</td></tr>
                        <tr><td class="label">Seguimiento</td><td class="value">{{ $payload['tracking_url'] ?: 'Se informará al asignarse la planta' }}</td></tr>
                    </table>
                </td>
                <td width="32%">
                    <div class="photo-box">
                        @if($plant && $plant->photo_url && file_exists(public_path($plant->photo_url)))
                            <img class="photo" src="{{ public_path($plant->photo_url) }}" alt="Foto cafeto">
                        @else
                            <div class="photo-placeholder">Foto de la planta a incorporar</div>
                        @endif
                        <div style="margin-top:4px">{{ $plant?->code ?? 'Cafeto' }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <table class="bottom">
            <tr>
                <td width="55%">
                    <div class="sign">
                        <div class="line">CafetosBrown</div>
                        Producción local · Almirante Brown
                    </div>
                </td>
                <td width="45%">
                    <div class="qrbox">
                        @if(!empty($qrDataUri))
                            <img src="{{ $qrDataUri }}" width="88" height="88" alt="QR seguimiento">
                        @endif
                        <div>Escaneá para ver el seguimiento</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="footer-note">
            Documento emitido digitalmente por CafetosBrown. Precios en pesos argentinos (ARS), sin impuestos. La emisión de este certificado no implica promesa de rentabilidad ni beneficios financieros.
        </div>
    </div>
</div>
</body>
</html>
