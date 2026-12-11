<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se añade el head y el header
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

// Se recogen las variables de otros archivos
/** @var User[] $users */
/** @var ?User $userData */

?>

<div class="container">
    <?php if (empty($users)): ?>
        <div class="d-flex d-column justify-content-center">
            <div class="alert theme-subtle-secondary theme-contrast theme-border w-100 justify-content-center" role="alert">
                <p>No hay usuarios registrados.</p>
            </div>
        </div>
    <?php else: ?>
        <?php if (isset($_GET['registrarUsuario']) || $userData): ?>
            <h2 class="text-center"><?= isset($_GET['registrarUsuario']) ? 'REGISTRAR USUARIO' : 'MODIFICAR USUARIO' ?></h2>
            <?php if (isset($feedback['userMessage']['alertClass']) && isset($feedback['userMessage']['message']) && $feedback['userMessage']['alertClass'] === 'theme-danger'): ?>
                <div class="d-flex d-column justify-content-center mt-5">
                    <div class="alert theme-danger theme-border w-100 justify-content-center" role="alert">
                        <p><?= $feedback['userMessage']['message'] ?></p>
                    </div>
                </div>
            <?php endif; ?>
            <?php require __DIR__ . '/partials/register_form.php'; ?>
            <hr class="border-2 my-7">
        <?php endif; ?>

        <!-- LISTADO DE USUARIOS -->
        <h2 class="text-center">USUARIOS</h2>
        <?php if (isset($feedback['userMessage']['alertClass']) && isset($feedback['userMessage']['message']) && !isset($_GET['registrarUsuario']) && !isset($_GET['modificarUsuario'])): ?>
            <div class="d-flex d-column justify-content-center mt-5">
                <div class="alert theme-border w-100 justify-content-center <?= $feedback['userMessage']['alertClass'] ?>" role="alert">
                    <p><?= $feedback['userMessage']['message'] ?></p>
                </div>
            </div>
        <?php endif; ?>
        <?php if (!isset($_GET['registrarUsuario']) && !isset($_GET['modificarUsuario'])): ?>
            <a href="<?= BASE_PATH ?>usuarios-administracion.php?registrarUsuario"><button type="button" class="btn-solid theme-inverse">Registrar usuario</button></a>
        <?php endif; ?>
        <div class="table-responsive mt-5">
            <table class="table table-hover table-bordered">
                <thead>
                    <tr class="theme-secondary">
                        <th class="text-center align-middle">Nombre</th>
                        <th class="text-center align-middle">Apellidos</th>
                        <th class="text-center align-middle">Email</th>
                        <th class="text-center align-middle">Teléfono</th>
                        <th class="text-center align-middle">Fecha de nacimiento</th>
                        <th class="text-center align-middle">Dirección</th>
                        <th class="text-center align-middle">Sexo</th>
                        <th class="text-center align-middle">Nombre de usuario</th>
                        <th class="text-center align-middle">Rol</th>
                        <th class="text-center align-middle">Modificar</th>
                        <th class="text-center align-middle">Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="text-center align-middle"><?= $user->getName() ?></td>
                            <td class="text-center align-middle"><?= $user->getSurname() ?></td>
                            <td class="text-center align-middle"><?= $user->getEmail() ?></td>
                            <td class="text-center align-middle"><?= $user->getTel() ?></td>
                            <td class="text-center align-middle"><?= $user->getBirth() ?></td>
                            <td class="text-center align-middle"><?= $user->getAddress() ?></td>
                            <td class="text-center align-middle"><?= $user->getSex() ?></td>
                            <td class="text-center align-middle"><?= $user->getUserName() ?></td>
                            <td class="text-center align-middle"><?= $user->getRol() === 'admin' ? 'Administrador' : 'Usuario' ?></td>
                            <td class="text-center align-middle"><a href="<?= BASE_PATH . ($user->getId() === $_SESSION['user_id'] ? 'perfil.php' : 'usuarios-administracion.php?modificarUsuario=' . $user->getId()) ?>">Modificar</a></td>
                            <td class="text-center align-middle"><a href="<?= BASE_PATH ?>usuarios-administracion.php?eliminarUsuario=<?= $user->getId() ?>">Eliminar</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php

// Se añade el footer
require __DIR__ . '/partials/footer.php';
