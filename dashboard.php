<?php
// dashboard.php

session_start();
// REDIRECCIÓN: Si no hay sesión, regresa al login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$userName = $_SESSION['user_name'];
$userRole = $_SESSION['user_role'];

// Si no es admin, redirigir a usuario_normal
if ($userRole !== 'admin') {
    header("Location: usuario_normal.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/heroicons@2.0.18/24/outline/home-icon.js"></script>
    <script src="https://unpkg.com/heroicons@2.0.18/24/outline/users-icon.js"></script>
    <script src="https://unpkg.com/heroicons@2.0.18/24/outline/arrow-right-on-rectangle-icon.js"></script>
</head>
<body class="bg-blue-50 min-h-screen">
    <div class="flex">
        <aside class="w-64 bg-blue-600 h-screen p-4 text-white shadow-lg">
            <h1 class="text-2xl font-bold mb-6 flex items-center">
                <svg class="w-8 h-8 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path></svg>
                Dashboard
            </h1>
            <p class="text-sm text-blue-200 mb-4">Bienvenido, <?php echo $userName; ?> (<?php echo $userRole; ?>)</p>
            <ul>
                <li class="mb-2">
                    <a href="dashboard.php" class="flex items-center p-3 rounded bg-blue-700 hover:bg-blue-800 transition duration-200">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Inicio
                    </a>
                </li>
                <li class="mb-2">
                    <a href="logout.php" class="flex items-center p-3 rounded bg-red-500 hover:bg-red-600 transition duration-200">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Cerrar Sesión
                    </a>
                </li>
            </ul>
        </aside>
        <main class="flex-1 p-8 bg-blue-50">
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
                <h1 class="text-3xl font-bold text-blue-800 mb-4">Dashboard</h1>
                <p class="text-gray-600">Bienvenido al panel de control. Selecciona una opción del menú lateral.</p>
            </div>
        </main>
    </div>
</body>
</html>
