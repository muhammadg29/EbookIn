<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Buku Fisik Baru</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', Arial, sans-serif; background: #f5f7fa; color: #1f2937; }
        .wrapper { max-width: 580px; margin: 32px auto; }
        .header { background: #1a56db; border-radius: 12px 12px 0 0; padding: 28px 32px; text-align: center; }
        .header-logo { font-size: 20px; font-weight: 700; color: #fff; }
        .header-logo span { color: #93c5fd; }
        .header-sub { font-size: 12px; color: rgba(255,255,255,0.7); margin-top: 4px; }
        .body { background: #fff; padding: 32px; }
        .alert-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 16px 20px; margin-bottom: 24px; }
        .alert-title { font-size: 15px; font-weight: 600; color: #1e40af; margin-bottom: 4px; }
        .alert-sub { font-size: 13px; color: #3b82f6; }
        .section-title { font-size: 11px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 12px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .info-table td { padding: 8px 0; font-size: 13px; border-bottom: 1px solid #f3f4f6; vertical-align: top; }
        .info-table td:first-child { color: #6b7280; width: 40%; }
        .info-table td:last-child { color: #111827; font-weight: 500; }
        .info-table tr:last-child td { border-bottom: none; }
        .total-box { background: #f9fafb; border-radius: 10px; padding: 16px 20px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; }
        .total-label { font-size: 13px; color: #6b7280; }
        .total-value { font-size: 18px; font-weight: 700; color: #1a56db; }
        .wa-btn { display: block; background: #16a34a; color: #fff; text-decoration: none; text-align: center; padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }
        .admin-btn { display: block; background: #1a56db; color: #fff; text-decoration: none; text-align: center; padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }
        .footer { background: #f9fafb; border-radius: 0 0 12px 12px; padding: 20px 32px; text-align: center; }
        .footer p { font-size: 11px; color: #9ca3af; line-height: 1.6; }
        .divider { height: 1px; background: #f3f4f6; margin: 20px 0; }
    </style>
</head>
<body>
<div class="wrapper">

    {{-- Header --}}
    <div class="header">
        <div class="header-logo">Milari<span>Buku</span></div>
        <div class="header-sub">Notifikasi Pesanan Buku Fisik</div>
    </div>

    {{-- Body --}}
    <div class="body">

        <div class="alert-box">
            <div class="alert-title">🛍 Pesanan Baru Masuk!</div>
            <div class="alert-sub">Order #{{ $order->id }} · {{ $order->created_at->format('d M Y, H:i') }} WIB</div>
        </div>

        {{-- Info buku --}}
        <div class="section-title">Detail Buku</div>
        <table class="info-table">
            <tr>
                <td>Judul Buku</td>
                <td>{{ $order->ebook->title }}</td>
            </tr>
            <tr>
                <td>Penulis</td>
                <td>{{ $order->ebook->author->name }}</td>
            </tr>
            <tr>
                <td>Harga</td>
                <td>{{ $order->formattedTotal() }} <span style="color:#16a34a;font-size:11px">(Free Ongkir)</span></td>
            </tr>
        </table>

        <div class="divider"></div>

        {{-- Info pembeli --}}
        <div class="section-title">Data Pembeli</div>
        <table class="info-table">
            <tr>
                <td>Nama</td>
                <td>{{ $order->recipient_name }}</td>
            </tr>
            <tr>
                <td>WhatsApp</td>
                <td>{{ $order->recipient_phone }}</td>
            </tr>
            <tr>
                <td>Akun</td>
                <td>{{ $order->user->email }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        {{-- Alamat --}}
        <div class="section-title">Alamat Pengiriman</div>
        <table class="info-table">
            <tr>
                <td>Alamat</td>
                <td>{{ $order->address }}</td>
            </tr>
            <tr>
                <td>Kota</td>
                <td>{{ $order->city }}</td>
            </tr>
            <tr>
                <td>Provinsi</td>
                <td>{{ $order->province }}</td>
            </tr>
            <tr>
                <td>Kode Pos</td>
                <td>{{ $order->postal_code }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        {{-- Total --}}
        <div class="total-box">
            <div>
                <div class="total-label">Total Pembayaran</div>
                <div style="font-size:11px;color:#9ca3af;margin-top:2px">Sudah termasuk ongkos kirim</div>
            </div>
            <div class="total-value">{{ $order->formattedTotal() }}</div>
        </div>

        {{-- CTA Buttons --}}
        <a href="{{ $order->whatsappLink() }}" class="wa-btn">
            💬 Hubungi via WhatsApp Sekarang
        </a>

        <a href="{{ url('/admin/orders/' . $order->id) }}" class="admin-btn">
            Lihat Detail di Dashboard Admin →
        </a>

        <p style="font-size:12px;color:#9ca3af;text-align:center">
            Segera hubungi pembeli untuk mengatur pengiriman buku.
        </p>

    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>Email ini dikirim otomatis oleh sistem MilariBuku.<br>
        Jangan reply email ini. Gunakan tombol WhatsApp di atas untuk menghubungi pembeli.</p>
    </div>

</div>
</body>
</html>
