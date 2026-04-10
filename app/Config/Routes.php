<?php
// app/Config/Routes.php
// Tambahkan route ini ke file Routes.php yang sudah ada di CI4 kamu

// Route default → memanggil Home::index()
$routes->get('/', 'Home::index');

// Route about → memanggil Home::about()
$routes->get('home/about', 'Home::about');
