<?php
// database.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "katrigo";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch menu items from the database
$query = "SELECT * FROM menu";
$result = $conn->query($query);

$menu_items = [];
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    $menu_items[] = $row;
  }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>KATRIGO</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
  <style>
    {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Raleway', sans-serif;
            text-decoration: none;
            list-style: none;
            scroll-behavior: smooth;
        }
        :root{
            --text-color: #302e29;
            --main-color: #E8751A;
            --second-color: #858585;
            --bg-color: #F6E6CB;
            --big-font: 4.5rem;
            --h2-font: 2.6rem;
            --p-font: 1.1rem;
        }
        body {
  font-family: Cambria, sans-serif;
  margin: 100px;
  padding: 0;
  background-color: #F6E6CB;
}


/* Header Styles */
header {
  background: linear-gradient(to right, #898121, #FDA403, #E8751A);
  color: black;
  padding: 20px 0;
  text-align: center;
  font-family: cambria;
  position: fixed;
            width: 100%;
            top: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
            padding: 23px 15%;
            transition: all .40s ease;
}

/* Navigation Button Styles */
nav ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

nav ul li {
  display: inline;
  margin-right: 20px;
}

nav ul li a.nav-btn {
  background-color: #C0C78C;
  color: black;
  padding: 10px 15px;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
}

nav ul li a.nav-btn:hover {
  background-color: #F6E6CB;
  color: black;
}
.navbar{
        display: flex;
}
.btn:hover{
            letter-spacing: 1px;
        }
        .navbar a:hover{
            border-bottom: 2px solid var(--main-color);
            color: var(--main-color);
        }
.h-icons{
            display: flex;
            align-items: center;
            padding: 10px 22px;
            background: var(--main-color);
            border-radius: 5rem;
}
.btn{
            display: inline-block;
            padding: 14px 26px;
            background: var(--main-color);
            color: var(--bg-color);
            font-size: 15px;
            font-weight: 600;
            border-radius: 5rem;
            transition: all .40s ease;
        }
        .logo img{
            font-size: 30px;
            width: 100px;
            height: auto;
        }


/* Pop Up Rincian Menu Styles */
#popup-rincian-menu {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5); /* Tambah sedikit transparansi background */
  display: flex;
  justify-content: center;
  align-items: center;
  font-family: cambria, sans-serif;
}

.popup-content {
  background-color: #E8751A;
  color: black;
  padding: 30px; /* Tambah padding */
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
  max-width: 400px; /* Batas lebar maksimal */
  width: 100%; /* Ambil lebar penuh */
}

#popup-menu-title {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 15px; /* Tambah jarak bawah */
  text-align: center; /* Teks di tengah */
}

#popup-menu-description {
  margin-bottom: 15px; /* Tambah jarak bawah */
  text-align: center; /* Teks di tengah */
}

#popup-menu-price {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 20px; /* Tambah jarak bawah */
  text-align: center; /* Teks di tengah */
}

#popup-menu-close, #order-menu {
  background-color: #C0C78C;
  color: black;
  padding: 10px 20px;
  border: yes;
  border-radius: 5px;
  cursor: pointer;
  font-family: cambria;
  font-style: bold;
  margin: 10px; /* Tambah jarak antar tombol */
}

#popup-checkout {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      display: flex;
      justify-content: center;
      align-items: center;
    }
#popup-menu-close:hover, #order-menu:hover {
  background-color: #F6E6CB;
}

    
  </style>
</head>
<body>

<header>
  <a href="#" class="logo"><img src="logo-removebg-preview.png" alt="logo"></a>
  <ul class="navbar">
      <button onclick="window.location.href='katrigo.php'" class="btn">Beranda</button>
      <button onclick="window.location.href='menu.php'" class="btn">Katering</button>
      <button onclick="window.location.href='pesanan.php'" class="btn">Pesanan</button>
      <button onclick="window.location.href='#Nasi'" class="btn">Nasi</button>
      <button onclick="window.location.href='#Ikan'" class="btn">Ikan</button>
      <button onclick="window.location.href='#Snack'" class="btn">Snack</button>
      <button onclick="window.location.href='#Minum'" class="btn">Minum</button>
  </ul>
</header>

<?php
// Loop through the fetched menu items and display them dynamically
foreach (['Nasi', 'Ikan', 'Snack', 'Minum'] as $category) {
  echo "<section id='$category'>";
  echo "<h2 style='margin-bottom: 10px;'>$category</h2><ul>";

  foreach ($menu_items as $menu_item) {
    if ($menu_item['category'] == $category) {
      echo "<li class='menu-item'>
              <h3 style='margin-bottom: 5px;'>{$menu_item['name']}</h3>
              <p>{$menu_item['description']}</p>
              <p style='margin-bottom: 10px;'>Harga: Rp {$menu_item['price']}</p>
            </li>";
    }
  }

  echo "</ul></section>";
}
?>

<!-- Pop Up Rincian Menu -->
<div id="popup-rincian-menu" style="display: none;">
  <div class="popup-content">
    <h2 id="popup-menu-title"></h2>
    <p id="popup-menu-description"></p>
    <p id="popup-menu-price"></p>
    <label for="quantity">Jumlah:</label>
    <input type="number" id="quantity" value="1" min="1" style="width: 50px;">
    <button id="order-menu">Pesan</button>
    <button id="popup-menu-close">Tutup</button>
  </div>
</div>

<!-- Pesanan Section -->
<section id="order-section" style="padding: 20px;">
  <h2>Pesanan Anda</h2>
  <ul id="order-list"></ul>
  <p id="total-price">Total Harga: Rp 0</p>
</section>

<!-- Checkout Button -->
<button id="checkout-btn" style="margin-top: 20px; padding: 10px 20px; background-color: #C0C78C; font-family: Cambria; color: black; border-radius: 5px; cursor: pointer;">
  Checkout
</button>

<!-- Checkout Pop-up -->
<div id="popup-checkout" style="display: none;">
  <div class="popup-content">
    <h2>Konfirmasi Pesanan</h2>
    <p id="checkout-total-price"></p>
    <button id="confirm-checkout" style="background-color: #C0C78C; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Konfirmasi</button>
    <button id="cancel-checkout" style="background-color: #FF885B; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Batal</button>
  </div>
</div>

<script>
// Deklarasi variabel global
let totalPrice = 0;
let currentMenuTitle = '';
let currentMenuPrice = 0;

// Ambil referensi elemen DOM
const menuItems = document.querySelectorAll('.menu-item');
const popupRincianMenu = document.getElementById('popup-rincian-menu');
const popupMenuTitle = document.getElementById('popup-menu-title');
const popupMenuDescription = document.getElementById('popup-menu-description');
const popupMenuPrice = document.getElementById('popup-menu-price');
const popupMenuClose = document.getElementById('popup-menu-close');
const orderMenu = document.getElementById('order-menu');
const orderList = document.getElementById('order-list');
const totalPriceElement = document.getElementById('total-price');
const checkoutBtn = document.getElementById('checkout-btn');
const popupCheckout = document.getElementById('popup-checkout');
const confirmCheckout = document.getElementById('confirm-checkout');
const cancelCheckout = document.getElementById('cancel-checkout');

// Event listener untuk menu items
menuItems.forEach((menuItem) => {
    menuItem.addEventListener('click', (e) => {
        e.preventDefault();
        const menuTitle = menuItem.querySelector('h3').textContent;
        const menuDescription = menuItem.querySelector('p').textContent;
        const menuPrice = parseInt(menuItem.querySelector('p:last-child').textContent.replace('Harga: Rp ', '').replace('.', ''));
        
        currentMenuTitle = menuTitle;
        currentMenuPrice = menuPrice;
        
        popupMenuTitle.textContent = menuTitle;
        popupMenuDescription.textContent = menuDescription;
        popupMenuPrice.textContent = `Harga: Rp ${menuPrice}`;
        popupRincianMenu.style.display = 'flex';
        
        document.getElementById('quantity').value = 1;
    });
});

// Event listener untuk tombol pesan
orderMenu.addEventListener('click', () => {
    const quantity = parseInt(document.getElementById('quantity').value);
    if (quantity < 1) {
        alert('Jumlah pesanan harus minimal 1');
        return;
    }

    const totalItemPrice = currentMenuPrice * quantity;

    const listItem = document.createElement('li');
    listItem.textContent = `${currentMenuTitle} - Jumlah: ${quantity} - Harga: Rp ${totalItemPrice}`;
    orderList.appendChild(listItem);

    totalPrice += totalItemPrice;
    totalPriceElement.textContent = `Total Harga: Rp ${totalPrice}`;
    
    popupRincianMenu.style.display = 'none';
});

// Event listener untuk tombol close popup
popupMenuClose.addEventListener('click', () => {
    popupRincianMenu.style.display = 'none';
});

// Event listener untuk tombol checkout
checkoutBtn.addEventListener('click', () => {
    if (orderList.children.length === 0) {
        alert('Silakan pilih menu terlebih dahulu sebelum checkout');
        return;
    }
    
    document.getElementById('checkout-total-price').textContent = `Total Harga yang harus dibayar: Rp ${totalPrice}`;
    popupCheckout.style.display = 'flex';
});

// Event listener untuk konfirmasi checkout
confirmCheckout.addEventListener('click', async () => {
    try {
        if (orderList.children.length === 0) {
            alert('Silakan pilih menu terlebih dahulu sebelum checkout');
            return;
        }

        const orderItems = Array.from(orderList.children).map(item => {
            const itemText = item.textContent;
            const [menuName, quantity, price] = itemText.split(' - ');
            return {
                nama_menu: menuName.trim(),
                jumlah: parseInt(quantity.replace('Jumlah: ', '')),
                harga: parseInt(price.replace('Harga: Rp ', ''))
            };
        });

        const response = await fetch('save_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                items: orderItems
            })
        });

        const result = await response.json();

        if (result.status === 'success') {
            alert(`Pesanan Anda telah dikonfirmasi! Kode pesanan: ${result.kode_pesanan}`);
            popupCheckout.style.display = 'none';
            orderList.innerHTML = '';
            totalPrice = 0;
            totalPriceElement.textContent = 'Total Harga: Rp 0';
        } else {
            throw new Error(result.message || 'Terjadi kesalahan pada server');
        }
    } catch (error) {
        console.error('Error during checkout:', error);
        alert('Terjadi kesalahan saat menyimpan pesanan: ' + error.message);
    }
});

// Event listener untuk cancel checkout
cancelCheckout.addEventListener('click', () => {
    popupCheckout.style.display = 'none';
});
</script>
</body>
</html>
