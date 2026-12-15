<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se recogen las variables de otros archivos
/** @var string $indexActive */
/** @var string $newsActive */
/** @var string $userAdminActive */
/** @var string $aptAdminActive */
/** @var string $newsAdminActive */
/** @var string $appointmentsActive */
/** @var string $profileActive */
/** @var string $logoutActive */
/** @var string $registerActive */
/** @var string $loginActive */

?>
<body class="d-flex flex-column min-vh-100">
    <header class="lg:sticky-top bg-black bg-gradient fg-white py-3">
        <div class="container">
            <h1 class="text-center"><?= SITE_TITLE ?></h1>
            <nav class="nav justify-content-center">
                <a href="<?= BASE_PATH ?>" class="nav-link <?= $indexActive ?? 'fg-white' ?>" aria-current="page">
                    <i class="fa-solid fa-house"></i> Inicio
                </a>
                <a href="<?= BASE_PATH ?>noticias.php" class="nav-link <?= $newsActive ?? 'fg-white' ?>">
                    <i class="fa-solid fa-newspaper"></i> Noticias
                </a>
                <?php if (Auth::isAdmin()): ?>
                    <a href="<?= BASE_PATH ?>usuarios-administracion.php" class="nav-link <?= $userAdminActive ?? 'fg-white' ?>">
                        <i class="fa-solid fa-users"></i> Usuarios (admin)
                    </a>
                    <a href="<?= BASE_PATH ?>citaciones-administracion.php" class="nav-link <?= $aptAdminActive ?? 'fg-white' ?>">
                        <i class="fa-solid fa-calendar-days"></i> Citaciones (admin)
                    </a>
                    <a href="<?= BASE_PATH ?>noticias-administracion.php" class="nav-link <?= $newsAdminActive ?? 'fg-white' ?>">
                        <i class="fa-solid fa-newspaper"></i> Noticias (admin)
                    </a>
                <?php endif; ?>
                <?php if (Auth::isUser()): ?>
                    <a href="<?= BASE_PATH ?>citaciones.php" class="nav-link <?= $appointmentsActive ?? 'fg-white' ?>">
                        <i class="fa-solid fa-calendar-days"></i> Citaciones
                    </a>
                <?php endif; ?>
                <?php if (Auth::isLogin()): ?>
                    <a href="<?= BASE_PATH ?>perfil.php" class="nav-link <?= $profileActive ?? 'fg-white' ?>">
                        <i class="fa-solid fa-user"></i> Perfil
                    </a>
                    <a href="<?= BASE_PATH ?>logout.php" class="nav-link <?= $logoutActive ?? 'fg-white' ?>">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar sesión
                    </a>
                <?php endif; ?>
                <?php if (!Auth::isLogin()): ?>
                    <a href="<?= BASE_PATH ?>registro.php" class="nav-link <?= $registerActive ?? 'fg-white' ?>">
                        <i class="fa-solid fa-newspaper"></i> Registro
                    </a>
                    <a href="<?= BASE_PATH ?>login.php" class="nav-link <?= $loginActive ?? 'fg-white' ?>">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Login
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- CONTENEDOR PRINCIPAL: AQUÍ SE INSERTARÁ EL CONTENIDO DE CADA VISITA -->
    <main class="flex-grow-1 <?= isset($indexActive) ? 'pt-9' : 'py-9' ?>">
