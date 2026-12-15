<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se incorporan las clases necesarias
require_once dirname(__DIR__) . '/core/Auth.php';

// Se añade el head y el header
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

// Se recogen las variables de otros archivos
/** @var array $appointments */
/** @var ?array $feedback */
/** @var ?Appointment $appointmentData */
/** @var User[] $users */
/** @var User $userData */
/** @var ?string $aptAdminActive */

?>

<!-- PANTALLA 'CITACIONES' -->
<div class="container">
    <?php if ((Auth::isAdmin() && isset($_GET['usuario'])) || Auth::isUser()): ?>
        <div class="row mt-5">
            <div class="col-7 border-end pe-7">
                <h2 class="text-center">CITACIONES <?= (Auth::isAdmin() && $userData !== null) ? 'DE ' . mb_strtoupper(htmlspecialchars($userData->getName(), ENT_QUOTES, SITE_CODIFICATION)) . ' ' . mb_strtoupper(htmlspecialchars($userData->getSurname(), ENT_QUOTES, SITE_CODIFICATION)) : '' ?></h2>
                <?php if (isset($feedback['appointmentMessage']['alertClass']) && isset($feedback['appointmentMessage']['message'])): ?>
                    <div class="d-flex justify-content-center mt-5">
                        <div class="alert theme-border w-100 justify-content-center <?= $feedback['appointmentMessage']['alertClass'] ?>" role="alert">
                            <p><?= $feedback['appointmentMessage']['message'] ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="table-responsive mt-5">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr class="theme-secondary">
                                <th class="text-center align-middle">Fecha</th>
                                <th class="text-center align-middle">Motivo</th>
                                <th class="text-center align-middle">Modificar</th>
                                <th class="text-center align-middle">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($appointments !== null && count($appointments) > 0): ?>
                                <?php foreach ($appointments as $row): ?>
                                    <tr>
                                        <td class="text-center align-middle"><?= $row->getDateTime() ?></td>
                                        <td class="text-center align-middle"><?= $row->getReason() ?></td>
                                        <?php if (($row->getDate() . ' ' . $row->getTime()) < date('Y-m-d H:i:s')): ?>
                                            <td class="text-center align-middle" colspan="2">
                                                <i class="fa-solid fa-xmark fg-danger"></i>
                                            </td>
                                        <?php else: ?>
                                            <td class="text-center align-middle">
                                                <a href="<?= BASE_PATH . $aptAdminActive ? 'citaciones-administracion.php' : 'citaciones.php' ?>?<?= (Auth::isAdmin() && isset($_GET['usuario'])) ? 'usuario=' . $_GET['usuario'] . '&' : '' ?>modificarCita=<?= $row->getId() ?>">Modificar</a>
                                            </td>
                                            <td class="text-center align-middle"><a href="<?= BASE_PATH . $aptAdminActive ? 'citaciones-administracion.php' : 'citaciones.php' ?>?<?= (Auth::isAdmin() && isset($_GET['usuario'])) ? 'usuario=' . $_GET['usuario'] . '&' : '' ?>eliminarCita=<?= $row->getId() ?>">Eliminar</a></td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td class="text-center align-middle" colspan="4"><?= Auth::isAdmin() ? 'El usuario seleccionado no tiene ninguna cita.' : 'No tienes ninguna cita.' ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-5">
                <h2 class="text-center"><?= isset($_GET['modificarCita']) ? 'MODIFICAR CITA' : 'SOLICITAR CITA' ?></h2>
                <?php if (isset($_GET['modificarCita']) && $appointmentData === null): ?>
                    <div class="alert theme-secondary theme-border w-100 mt-5 justify-content-center" role="alert">
                        <p>No es posible modificar la cita seleccionada. Solicita <a href="<?= BASE_PATH ?>citaciones.php">aquí</a> una nueva cita o modifica otra cita.</p>
                    </div>
                <?php else: ?>
                    <form action="<?= BASE_PATH . $aptAdminActive ? 'citaciones-administracion.php' : 'citaciones.php' ?>" method="post" class="mt-5">
                        <div class="form-floating mt-5">
                            <label for="date">Fecha *</label>
                            <input type="text" name="date" id="date" class="form-control <?= $feedback['date']['inputClass'] ?? '' ?>" data-bs-toggle="datepicker" data-bs-date-min="<?= date('Y-m-d') ?>" data-bs-date-max="<?= FORM_DATE_MAX ?>" data-bs-locale="es-ES" data-bs-date-format='{"day":"2-digit","month":"2-digit","year":"numeric"}'
                            <?php if ((isset($feedback['date']['validated']) && isset($feedback['date']['inputValue']) && $feedback['date']['validated']) || (!isset($feedback) && isset($_GET['modificarCita']) && $appointmentData !== null)): ?>
                                data-bs-selected-dates="<?= htmlspecialchars(json_encode([$feedback['date']['inputValue'] ?? $appointmentData->getDate()]), ENT_QUOTES, SITE_CODIFICATION) ?>"
                            <?php else: ?>
                                value="<?= htmlspecialchars($feedback['date']['inputValue'] ?? '', ENT_QUOTES, SITE_CODIFICATION) ?>"
                            <?php endif; ?>
                            autocomplete="off" placeholder="">
                        </div>
                        <?php if (isset($feedback['date']['feedbackClass']) && isset($feedback['date']['feedbackMessage'])): ?>
                            <div class="pt-1 ps-5 pe-5 <?= $feedback['date']['feedbackClass'] ?>"><?= $feedback['date']['feedbackMessage'] ?></div>
                        <?php endif; ?>
                        <div class="form-floating mt-5">
                            <label for="time">Hora *</label>
                            <select name="time" id="time" class="form-control <?= $feedback['time']['inputClass'] ?? '' ?>">
                                <option>Escoge una hora</option>
                                <?php for ($h = FORM_TIME_MIN_HOUR; $h <= FORM_TIME_MAX_HOUR; $h++): ?>
                                    <?php for ($m = 0; $m <= 59; $m += FORM_TIME_INTERVAL): ?>
                                        <?php $time = $h . ':' . ($m === 0 ? '0' : '') . $m ?>
                                        <option value="<?= $time ?>" <?= ((isset($feedback['time']['inputValue']) && $time === $feedback['time']['inputValue']) || (isset($_GET['modificarCita']) && $appointmentData !== null && $time === $appointmentData->getTime())) ? 'selected' : '' ?>><?= $time ?></option>
                                    <?php endfor; ?>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <?php if (isset($feedback['time']['feedbackClass']) && isset($feedback['time']['feedbackMessage'])): ?>
                            <div class="pt-1 ps-5 pe-5 <?= $feedback['time']['feedbackClass'] ?>"><?= $feedback['time']['feedbackMessage'] ?></div>
                        <?php endif; ?>
                        <div class="form-floating mt-5">
                            <label for="reason">Motivo *</label>
                            <textarea name="reason" id="reason" class="form-control <?= $feedback['reason']['inputClass'] ?? '' ?>" maxlength="<?= FORM_REASON_MAX_RANGE ?>" placeholder=""><?= htmlspecialchars($feedback['reason']['inputValue'] ?? $appointmentData?->getReason() ?? '', ENT_QUOTES, SITE_CODIFICATION) ?></textarea>
                        </div>
                        <?php if (isset($feedback['reason']['feedbackClass']) && isset($feedback['reason']['feedbackMessage'])): ?>
                            <div class="pt-1 ps-5 pe-5 <?= $feedback['reason']['feedbackClass'] ?>"><?= $feedback['reason']['feedbackMessage'] ?></div>
                        <?php endif; ?>
                        <p class="fg-secondary mt-5 mb-0">* Campo obligatorio</p>
                        <?php if (isset($feedback['appointmentExists']['alertClass']) && isset($feedback['appointmentExists']['message'])): ?>
                            <div class="alert theme-border w-100 mt-5 justify-content-center <?= $feedback['appointmentExists']['alertClass'] ?>" role="alert">
                                <p><?= $feedback['appointmentExists']['message'] ?></p>
                            </div>
                        <?php endif; ?>
                        <?php if (Auth::isAdmin() && isset($_GET['usuario'])): ?>
                            <input type="hidden" name="idUser" value="<?= $_GET['usuario'] ?>">
                        <?php endif; ?>
                        <?php if (isset($_GET['modificarCita']) && $appointmentData !== null): ?>
                            <input type="hidden" name="idAppointment" value="<?= $appointmentData->getId() ?>">
                        <?php endif; ?>
                        <button type="submit" class="btn-solid theme-inverse mt-5"><?= isset($_GET['modificarCita']) ? 'Modificar cita' : 'Solicitar cita' ?></button>
                        <?php if (isset($_GET['modificarCita'])): ?>
                            <a href="<?= BASE_PATH . (Auth::isAdmin() ? 'citaciones-administracion.php' . (isset($_GET['usuario']) ? '?usuario=' . $_GET['usuario'] : '') : 'citaciones.php') ?>"><button type="button" class="btn-solid theme-secondary mt-5 ms-5">Cancelar</button></a>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <?php if (Auth::isAdmin()): ?>
            <hr class="border-2 my-7">
        <?php endif; ?>
    <?php endif; ?>
    <?php if (Auth::isAdmin()): ?>
        <h2 class="text-center">USUARIOS</h2>
        <div class="table-responsive mt-5">
            <table class="table table-hover table-bordered">
                <thead>
                    <tr class="theme-secondary">
                        <th class="text-center align-middle">Nombre</th>
                        <th class="text-center align-middle">Apellidos</th>
                        <th class="text-center align-middle">Email</th>
                        <th class="text-center align-middle">Teléfono</th>
                        <th class="text-center align-middle">Ver citas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users !== null && count($users) > 0): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="text-center align-middle"><?= $user->getName() ?></td>
                                <td class="text-center align-middle"><?= $user->getSurname() ?></td>
                                <td class="text-center align-middle"><?= $user->getEmail() ?></td>
                                <td class="text-center align-middle"><?= $user->getTel() ?></td>
                                <td class="text-center align-middle"><a href="<?= BASE_PATH ?>citaciones-administracion.php?usuario=<?= $user->getId() ?>">Ver citas</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="text-center align-middle" colspan="5">No hay usuarios en la base de datos.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php

// Se añade el footer
require __DIR__ . '/partials/footer.php';
