<?php
$file = 'C:/laragon/www/e-library/resources/views/auth/login.blade.php';
$c = file_get_contents($file);
$c = str_replace('<form method="POST" action="{{ route(\'login\') }}" class="login-form">', '<form method="POST" action="{{ route(\'login\') }}" class="login-form" id="login-form">', $c);
$c = str_replace('<button type="submit" class="btn-masuk">Masuk</button>', '<button type="submit" class="btn-masuk" id="login-btn">Masuk</button>', $c);
file_put_contents('C:/laragon/www/e-library/resources/views/auth/login.blade.php', $c);
echo "Done\n";