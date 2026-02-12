<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Order - CoffeeTime</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
    <div class="web-container">
        <section class="screen active" id="checkout-screen">
            <div class="order-container">
                <h2 style="color: #c67c4e;">Detail Pemesan </h2>
                <p style="font-size: 13px; color: #666; margin-bottom: 25px;">Silakan isi identitas Anda.</p>
                <form id="orderForm">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" id="buyer_name" placeholder="Masukkan nama" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor WhatsApp</label>
                        <input type="tel" id="buyer_phone" placeholder="08xxx" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="buyer_email" placeholder="nama@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" id="alamat pembeli" placeholder="Alamat" required>
                    </div>
                    <div class="footer-buttons" style="margin-top: 20px;">
                        <button type="button" class="cancel-btn" onclick="window.location.href='/'">Kembali</button>
                        <button type="submit" class="checkout-btn">Lanjutkan</button>
                    </div>
                    
                </form>
            </div>
        </section>

        <section class="screen" id="payment-screen">
            <div class="order-container">
                <h2 style="color: #c67c4e;">Pembayaran </h2>
                <div class="summary-box">
                    <div class="summary-item"><span>Tanggal:</span> <b>{{ date('d/m/Y') }}</b></div>
                    <div class="form-group" style="margin: 10px 0;">
                        <label>Nomor Meja</label>
                        <input type="number" id="no_meja" value="1" min="1" max="50" style="padding: 8px;">
                    </div>
                    <hr style="margin:10px 0; border:0; border-top:1px dashed #ccc;">
                    <div id="pay-items-list"></div>
                    <div class="total" style="margin-top:10px; color:#c67c4e; border:none;">
                        <span>Total Bayar:</span> <span id="pay-total-price"></span>
                    </div>
                </div>

                <label style="font-weight:bold; font-size:14px;">Metode Pembayaran:</label>
                <div class="payment-grid">
                    <label class="pay-option"><input type="radio" name="pay_method" value="Tunai" checked> Tunai</label>
                    <label class="pay-option"><input type="radio" name="pay_method" value="QRIS"> QRIS</label>
                    </div>

                <div class="footer-buttons" style="margin-top:20px;">
                    <button type="button" class="cancel-btn" onclick="goTo('checkout-screen')">Kembali</button>
                    <button type="button" class="checkout-btn" onclick="handlePaymentUI()">Konfirmasi & Bayar</button>
                </div>
            </div>
        </section>

        <section class="screen" id="status-screen">
            <div class="order-container" style="text-align:center;">
                <div id="status-icon" style="font-size: 50px; margin-bottom: 10px;">⏳</div>
                <h2 id="status-title" style="color: #c67c4e;">Pesanan Diterima</h2>
                
                <div id="qris-area" style="display: none; margin: 15px 0; padding: 15px; background: white; border-radius: 15px; border: 2px solid #c67c4e;">
                    <p style="font-size: 12px; font-weight: bold; color: #444; margin-bottom: 10px;">SILAKAN SCAN UNTUK BAYAR</p>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=PAY-COFFEETIME" alt="QRIS" style="width: 180px; height: 180px; display: block; margin: 0 auto;">
                    <p style="font-size: 11px; color: #888; margin-top: 10px;">Simpan bukti bayar untuk ditunjukkan ke kasir.</p>
                </div>

                <p id="status-desc" style="font-size:14px; color:#666; margin-bottom:20px;">
                    Sabar ya, Barista sedang meracik kopimu...
                </p>

                <div class="summary-box" style="text-align:left; font-size:13px; background: #f9f9f9; padding: 15px; border-radius: 12px;">
                    <p style="margin-bottom: 6px;">ID Pesanan: <b id="display-order-id">#JK-XXXX</b></p>
                    <p style="margin-bottom: 6px;">Waktu Pesan: <b>{{ date('H:i') }} WIB</b></p>
                    <p>Status: <span id="status-badge" style="background:#f1c40f; padding:3px 10px; border-radius:12px; color:white; font-weight:bold; font-size: 11px;">Pending</span></p>
                </div>

                <button class="btn-hero" style="width:100%; margin-top:20px;" onclick="window.location.href='/'">Selesai & Kembali</button>
            </div>
        </section>
    </div>

    <script>
        function handlePaymentUI() {
            // Cek metode yang dipilih
            const selectedMethod = document.querySelector('input[name="pay_method"]:checked').value;
            const qrisArea = document.getElementById('qris-area');
            
            // Jika QRIS, tampilkan kotak QRIS di layar status nanti
            if (selectedMethod === 'QRIS') {
                qrisArea.style.display = 'block';
            } else {
                qrisArea.style.display = 'none';
            }

            // Panggil fungsi asli dari bootstrap.js agar pesanan tetap terinput ke sistem
            if (typeof processPayment === "function") {
                processPayment();
            }
        }
    </script>

    <script src="{{ asset('bootstrap.js') }}"></script>
</body>
</html>