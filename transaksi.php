<?php 
include 'includes/header.php'; 

// Cek apakah data produk sudah ada di session?
// Jika BELUM ada, kita buat data default (Dummy Data Awal)
if (!isset($_SESSION['products']) || empty($_SESSION['products'])) {
    $_SESSION['products'] = [
        ['id' => 1, 'name' => 'Nasi Goreng', 'price' => 15000, 'img' => 'https://cdn-icons-png.flaticon.com/512/3014/3014520.png'],
        ['id' => 2, 'name' => 'Ayam Bakar', 'price' => 20000, 'img' => 'https://cdn-icons-png.flaticon.com/512/1046/1046751.png'],
        ['id' => 3, 'name' => 'Es Teh Manis', 'price' => 5000, 'img' => 'https://cdn-icons-png.flaticon.com/512/9637/9637731.png'],
        ['id' => 4, 'name' => 'Kopi Susu', 'price' => 8000, 'img' => 'https://cdn-icons-png.flaticon.com/512/3054/3054889.png'],
        ['id' => 5, 'name' => 'Burger', 'price' => 25000, 'img' => 'https://cdn-icons-png.flaticon.com/512/3075/3075977.png'],
        ['id' => 6, 'name' => 'Kentang Goreng', 'price' => 12000, 'img' => 'https://cdn-icons-png.flaticon.com/512/1046/1046786.png']
    ];
}

// Konversi Array PHP ke JSON untuk JavaScript
$json_products = json_encode($_SESSION['products']);
?>

<div class="content" style="padding: 20px; height: calc(100vh - 80px); overflow: hidden;">
    <div class="transaksi-container">
        <div class="product-area" id="product-list"></div>
        
        <div class="cart-area">
            <div style="border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                <h3 style="margin:0;">Keranjang</h3>
                <small style="color:#95a5a6">No. Transaksi: #TRX-<?php echo rand(1000,9999); ?></small>
            </div>
            
            <div class="cart-items" id="cart-items">
                <p style="text-align:center; color:#bdc3c7; margin-top:50px;">Keranjang kosong</p>
            </div>
            
            <div style="border-top: 2px solid #eee; padding-top: 15px;">
                <div style="display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 700; margin-bottom: 15px;">
                    <span>Total:</span><span id="total-price">Rp 0</span>
                </div>
                <button class="btn-pay" onclick="processPayment()">BAYAR</button>
            </div>
        </div>
    </div>
</div>

<div id="payment-modal" class="modal">
    <div class="modal-content">
        <img src="https://cdn-icons-png.flaticon.com/512/148/148767.png" width="60" style="margin-bottom:15px;">
        <h3>Pembayaran Sukses!</h3>
        <p style="font-size:1.2rem; font-weight:bold; color:#1abc9c;" id="modal-total"></p>
        <button onclick="closeModal()" class="btn-save" style="background:#2c3e50;">Tutup</button>
    </div>
</div>

<script>
    // MENGAMBIL DATA DARI PHP SESSION
    const products = <?php echo $json_products; ?>;

    let cart = {};

    const productContainer = document.getElementById('product-list');
    
    // Render Produk dari Data Dinamis
    products.forEach(p => {
        const div = document.createElement('div');
        div.className = 'product-card';
        div.onclick = () => addToCart(p.id);
        
        // Format Rupiah
        const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(p.price);

        div.innerHTML = `
            <img src="${p.img}" alt="${p.name}" onerror="this.src='https://cdn-icons-png.flaticon.com/512/1160/1160358.png'">
            <h4>${p.name}</h4>
            <div style="color:#1abc9c;font-weight:bold;">${formattedPrice}</div>
        `;
        productContainer.appendChild(div);
    });

    function addToCart(id) {
        // Cari produk berdasarkan ID (karena ID sekarang bisa acak/time based)
        const product = products.find(p => p.id == id);
        
        if (cart[id]) {
            cart[id].qty++;
        } else {
            cart[id] = { ...product, qty: 1 };
        }
        updateCartUI();
    }

    function updateCartUI() {
        const container = document.getElementById('cart-items');
        container.innerHTML = '';
        let total = 0;
        if (Object.keys(cart).length === 0) {
            container.innerHTML = '<p style="text-align:center; color:#bdc3c7; margin-top:50px;">Keranjang kosong</p>';
        } else {
            for (let id in cart) {
                const item = cart[id];
                total += item.price * item.qty;
                
                const formattedSubtotal = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(item.price * item.qty);
                const formattedPrice = new Intl.NumberFormat('id-ID').format(item.price);

                container.innerHTML += `
                    <div class="cart-item">
                        <div><strong>${item.name}</strong><br><small>@${formattedPrice}</small></div>
                        <div style="display:flex;align-items:center;gap:5px;">
                            <button class="btn-qty" onclick="changeQty(${id}, -1)">-</button>
                            <b>${item.qty}</b>
                            <button class="btn-qty" onclick="changeQty(${id}, 1)">+</button>
                        </div>
                        <b>${formattedSubtotal}</b>
                    </div>`;
            }
        }
        document.getElementById('total-price').innerText = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(total);
    }

    window.changeQty = function(id, change) {
        if(cart[id]) { 
            cart[id].qty += change; 
            if(cart[id].qty <= 0) delete cart[id]; 
        }
        updateCartUI();
    }

    window.processPayment = function() {
        const totalText = document.getElementById('total-price').innerText;
        // Cek jika Rp 0,00 atau Rp0 atau 0
        if(totalText.includes('0,00') && totalText.length < 10) return alert("Pilih produk dulu!");
        
        document.getElementById('modal-total').innerText = totalText;
        document.getElementById('payment-modal').style.display = 'flex';
    }
    
    window.closeModal = function() { 
        cart = {}; 
        updateCartUI(); 
        document.getElementById('payment-modal').style.display = 'none'; 
    }
</script>

<?php include 'includes/footer.php'; ?>