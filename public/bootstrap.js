let cart = JSON.parse(localStorage.getItem('coffeeCart')) || [];

function goTo(screenId) {
    document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
    const target = document.getElementById(screenId);
    if (target) {
        target.classList.add('active');
        target.scrollTop = 0;
    }
}

function toggleCart() {
    const sidebar = document.getElementById('cart-sidebar');
    if (sidebar) sidebar.classList.toggle('open');
}

// Tambahkan fungsi clearCart yang dipanggil tombol "Batal" di HTML
function clearCart() {
    cart = [];
    localStorage.setItem('coffeeCart', JSON.stringify(cart));
    updateUI();
    const sidebar = document.getElementById('cart-sidebar');
    if (sidebar) sidebar.classList.remove('open');
}

function addToCart(name, price, element) {
    cart.push({ id: Date.now(), name, price });
    localStorage.setItem('coffeeCart', JSON.stringify(cart));
    element.classList.add('clicked');
    element.innerText = "✓";
    setTimeout(() => {
        element.classList.remove('clicked');
        element.innerText = "+";
    }, 600);
    updateUI();
}

function updateUI() {
    const cartItems = document.getElementById('cart-items');
    const cartCount = document.getElementById('cart-count');
    const cartTotal = document.getElementById('cart-total');
    if (!cartItems) return;
    
    cartItems.innerHTML = '';
    let total = 0;
    cart.forEach((item, index) => {
        total += item.price;
        cartItems.innerHTML += `
        <div class="cart-item" style="display:flex; justify-content:space-between; margin-bottom:15px;">
            <div><p style="font-weight:bold;">${item.name}</p><p>Rp${item.price.toLocaleString('id-ID')}</p></div>
            <button onclick="removeItem(${index})" style="color:red; background:none; border:none; cursor:pointer;">Hapus</button>
        </div>`;
    });
    if (cartCount) cartCount.innerText = cart.length;
    if (cartTotal) cartTotal.innerText = 'Rp' + total.toLocaleString('id-ID');
}

function removeItem(index) {
    cart.splice(index, 1);
    localStorage.setItem('coffeeCart', JSON.stringify(cart));
    updateUI();
}

function checkout() {
    if(cart.length === 0) return alert('Keranjang kosong!');
    window.location.href = '/order';
}

// --- PERBAIKAN PADA BAGIAN SUBMIT ---
document.addEventListener('DOMContentLoaded', () => {
    updateUI();
    const orderForm = document.getElementById('orderForm');
    
    if(orderForm) {
        orderForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const payList = document.getElementById('pay-items-list');
            const payTotalPrice = document.getElementById('pay-total-price');
            
            if(!payList || !payTotalPrice) return;

            let total = 0;
            payList.innerHTML = '';

            cart.forEach(item => {
                total += item.price;
                payList.innerHTML += `
                    <div style="display:flex; justify-content:space-between; margin-bottom: 5px;">
                        <span>${item.name}</span>
                        <span>Rp${item.price.toLocaleString('id-ID')}</span>
                    </div>`;
            });

            payTotalPrice.innerText = 'Rp' + total.toLocaleString('id-ID');
            
            // Pindah ke layar pembayaran
            goTo('payment-screen');
        });
    }
});

// --- PROSES KIRIM KE DATABASE ---
function processPayment() {
    const namaInput = document.getElementById('buyer_name').value;
    const phoneInput = document.getElementById('buyer_phone').value;
    const emailInput = document.getElementById('buyer_email').value;
    const alamatInput = document.getElementById('alamat pembeli').value;
    const mejaInput = document.getElementById('no_meja').value;
    const totalInput = cart.reduce((sum, item) => sum + item.price, 0);
    const metodeInput = document.querySelector('input[name="pay_method"]:checked').value;

    if(!namaInput) return alert("Nama tidak boleh kosong!");
    if(!phoneInput) return alert("No HP tidak boleh kosong!");
    if(!emailInput) return alert("Email tidak boleh kosong!");
    if(!alamatInput) return alert("Alamat tidak boleh kosong!");

    // Group cart by name and count quantity
    const groupedCart = cart.reduce((acc, item) => {
        if (!acc[item.name]) {
            acc[item.name] = { name: item.name, price: item.price, quantity: 0 };
        }
        acc[item.name].quantity += 1;
        return acc;
    }, {});

    const cartArray = Object.values(groupedCart);

    // Simpan order utama
    fetch((window.baseUrl || '') + '/proses-order', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            nama: namaInput,
            no_hp: phoneInput,
            email: emailInput,
            alamat: alamatInput,
            no_meja: mejaInput,
            total_harga: totalInput,
            metode_pembayaran: metodeInput,
            cart: cartArray // Kirim cart yang sudah di-group
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('display-order-id').innerText = "#JK-" + data.id;

            goTo('status-screen');
            startStatusWatcher(data.id);

            cart = [];
            localStorage.setItem('coffeeCart', JSON.stringify(cart));
            updateUI();
        } else {
            alert("Gagal simpan: " + data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("Gagal koneksi ke server.");
    });
}

function startStatusWatcher(orderId) {
    const interval = setInterval(() => {
        fetch('/check-status/' + orderId)
            .then(res => res.json())
            .then(data => {
                const badge = document.getElementById('status-badge');
                const title = document.getElementById('status-title');
                const desc = document.getElementById('status-desc');

                if (data.status === 'Selesai') {
                    badge.innerText = 'Selesai';
                    badge.style.background = '#27ae60'; 
                    title.innerText = 'Pesanan Siap!';
                    title.style.color = '#27ae60';
                    desc.innerText = 'Kopimu sudah jadi dan sedang diantar ke mejamu. Enjoy!';
                    
                    clearInterval(interval); 
                } 
                else if (data.status === 'Proses') {
                    badge.innerText = 'Diproses';
                    badge.style.background = '#3498db';
                    title.innerText = 'Sedang Diracik';
                    desc.innerText = 'Barista sedang menyiapkan pesananmu.';
                }
            })
            .catch(err => console.error("Watcher error:", err));
    }, 3000); 
}
function filterMenu(type) {
    const allItems = document.querySelectorAll('.coffee-card');
    const tabs = document.querySelectorAll('.tab');
    
    // Ubah status aktif pada tombol tab
    tabs.forEach(t => t.classList.remove('active'));
    if (event && event.currentTarget) {
        event.currentTarget.classList.add('active');
    }

    // Filter kartu produk
    allItems.forEach(item => {
        if (type === 'all') {
            item.style.display = 'block';
        } else if (type === 'top') {
            // Menampilkan kartu yang memiliki class 'top-pick-item' dari Laravel
            if (item.classList.contains('top-pick-item')) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        }
    });
}