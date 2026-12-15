<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se recogen las variables de otros archivos
/** @var array $feedback */
/** @var string $userAdminActive */
/** @var ?User $userData */

?>

<!-- FORMULARIO DE REGISTRO/MODIFICACIÓN DE USUARIOS -->

<form action="<?= BASE_PATH . (isset($userAdminActive) ? 'usuarios-administracion.php' : 'registro.php') ?>" method="post">
    <div class="row g-2 gap-4">
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="name">Nombre *</label>
                <input type="text" name="name" id="name" class="form-control <?= $feedback['name']['inputClass'] ?? '' ?>" maxlength="<?= FORM_NAME_MAX_RANGE ?>" value="<?= htmlspecialchars(isset($feedback['name']['inputValue']) ? $feedback['name']['inputValue'] : (isset($userData) && $userData !== null ? $userData->getName() : ''), ENT_QUOTES, SITE_CODIFICATION) ?>" placeholder="">
            </div>
            <?php if (isset($feedback['name']['feedbackClass']) && isset($feedback['name']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['name']['feedbackClass'] ?>"><?= $feedback['name']['feedbackMessage'] ?></div>
            <?php endif; ?>
        </div>
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="surname">Apellidos *</label>
                <input type="text" name="surname" id="surname" class="form-control <?= $feedback['surname']['inputClass'] ?? '' ?>" maxlength="<?= FORM_SURNAME_MAX_RANGE ?>" value="<?= htmlspecialchars(isset($feedback['surname']['inputValue']) ? $feedback['surname']['inputValue'] : (isset($userData) && $userData !== null ? $userData->getSurname() : ''), ENT_QUOTES, SITE_CODIFICATION) ?>" placeholder="">
            </div>
            <?php if (isset($feedback['surname']['feedbackClass']) && isset($feedback['surname']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['surname']['feedbackClass'] ?>"><?= $feedback['surname']['feedbackMessage'] ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="row g-2 gap-4">
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="email">Email *</label>
                <input type="email" name="email" id="email" class="form-control <?= $feedback['email']['inputClass'] ?? '' ?>" maxlength="<?= FORM_EMAIL_MAX_RANGE ?>" value="<?= htmlspecialchars(isset($feedback['email']['inputValue']) ? $feedback['email']['inputValue'] : (isset($userData) && $userData !== null ? $userData->getEmail() : ''), ENT_QUOTES, SITE_CODIFICATION) ?>" placeholder="">
            </div>
            <?php if (isset($feedback['email']['feedbackClass']) && isset($feedback['email']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['email']['feedbackClass'] ?>"><?= $feedback['email']['feedbackMessage'] ?></div>
            <?php endif; ?>
        </div>
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="tel">Teléfono *</label>
                <input type="tel" name="tel" id="tel" class="form-control <?= $feedback['tel']['inputClass'] ?? '' ?>" maxlength="<?= FORM_TEL_MAX_RANGE ?>" value="<?= htmlspecialchars(isset($feedback['tel']['inputValue']) ? $feedback['tel']['inputValue'] : (isset($userData) && $userData !== null ? $userData->getTel() : ''), ENT_QUOTES, SITE_CODIFICATION) ?>" placeholder="">
            </div>
            <?php if (isset($feedback['tel']['feedbackClass']) && isset($feedback['tel']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['tel']['feedbackClass'] ?>"><?= $feedback['tel']['feedbackMessage'] ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="row g-2 gap-4">
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="birth">Fecha de nacimiento *</label>
                <input type="text" name="birth" id="birth" class="form-control <?= $feedback['birth']['inputClass'] ?? '' ?>" data-bs-toggle="datepicker" data-bs-date-min="<?= FORM_BIRTH_MIN ?>" data-bs-date-max="<?= date('Y-m-d') ?>" data-bs-locale="es-ES" data-bs-date-format='{"day":"2-digit","month":"2-digit","year":"numeric"}'
                <?php if ((isset($feedback['birth']['validated']) && isset($feedback['birth']['inputValue']) && $feedback['birth']['validated']) || (!isset($feedback) && isset($userData) && $userData !== null)): ?>
                    data-bs-selected-dates="<?= htmlspecialchars(json_encode([$feedback['birth']['inputValue'] ?? $userData->getBirth()]), ENT_QUOTES, SITE_CODIFICATION) ?>"
                <?php else: ?>
                    value="<?= htmlspecialchars($feedback['birth']['inputValue'] ?? '', ENT_QUOTES, SITE_CODIFICATION) ?>"
                <?php endif; ?>
                autocomplete="off" placeholder="">
            </div>
            <?php if (isset($feedback['birth']['feedbackClass']) && isset($feedback['birth']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['birth']['feedbackClass'] ?>"><?= $feedback['birth']['feedbackMessage'] ?></div>
            <?php endif; ?>
        </div>
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="address">Dirección</label>
                <input type="text" name="address" id="address" class="form-control <?= $feedback['address']['inputClass'] ?? '' ?>" maxlength="<?= FORM_ADDRESS_MAX_RANGE ?>" value="<?= htmlspecialchars(isset($feedback['address']['inputValue']) ? $feedback['address']['inputValue'] : (isset($userData) && $userData !== null && is_string($userData->getAddress()) ? $userData->getAddress() : ''), ENT_QUOTES, SITE_CODIFICATION) ?>" placeholder="">
            </div>
            <?php if (isset($feedback['address']['feedbackClass']) && isset($feedback['address']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['address']['feedbackClass'] ?>"><?= $feedback['address']['feedbackMessage'] ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="row g-2 gap-4">
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="sex">Sexo *</label>
                <select name="sex" id="sex" class="form-control <?= $feedback['sex']['inputClass'] ?? '' ?>">
                    <option>Escoge uno</option>
                    <option value="Hombre" <?= ((isset($feedback['sex']['inputValue']) && $feedback['sex']['inputValue'] === 'Hombre') || (isset($userData) && $userData !== null && $userData->getSex() === 'Hombre')) ? 'selected' : '' ?>>Hombre</option>
                    <option value="Mujer" <?= ((isset($feedback['sex']['inputValue']) && $feedback['sex']['inputValue'] === 'Mujer') || (isset($userData) && $userData !== null && $userData->getSex() === 'Mujer')) ? 'selected' : '' ?>>Mujer</option>
                    <option value="No indicado" <?= ((isset($feedback['sex']['inputValue']) && $feedback['sex']['inputValue'] === 'No indicado') || (isset($userData) && $userData !== null && $userData->getSex() === 'No indicado')) ? 'selected' : '' ?>>No indicado</option>
                </select>
            </div>
            <?php if (isset($feedback['sex']['feedbackClass']) && isset($feedback['sex']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['sex']['feedbackClass'] ?>"><?= $feedback['sex']['feedbackMessage'] ?></div>
            <?php endif; ?>
        </div>
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="userName">Nombre de usuario *</label>
                <input type="text" name="userName" id="userName" class="form-control <?= $feedback['userName']['inputClass'] ?? '' ?>" maxlength="<?= FORM_USERNAME_MAX_RANGE ?>" value="<?= htmlspecialchars(isset($feedback['userName']['inputValue']) ? $feedback['userName']['inputValue'] : (isset($userData) && $userData !== null ? $userData->getUserName() : ''), ENT_QUOTES, SITE_CODIFICATION) ?>" placeholder="">
            </div>
            <?php if (isset($feedback['userName']['feedbackClass']) && isset($feedback['userName']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['userName']['feedbackClass'] ?>"><?= $feedback['userName']['feedbackMessage'] ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="row g-2 gap-4">
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="pass1">Contraseña <?= !isset($_GET['modificarUsuario']) ? '*' : '' ?></label>
                <input type="password" name="pass1" id="pass1" class="form-control <?= $feedback['pass1']['inputClass'] ?? '' ?>" maxlength="<?= FORM_PASS_MAX_RANGE ?>" placeholder="">
                <div class="strength-bar" data-bs-strength></div>
            </div>
            <?php if (isset($feedback['pass1']['feedbackClass']) && isset($feedback['pass1']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['pass1']['feedbackClass'] ?>"><?= htmlspecialchars($feedback['pass1']['feedbackMessage'], ENT_QUOTES, SITE_CODIFICATION) ?></div>
            <?php endif; ?>
        </div>
        <div class="md:col">
            <div class="form-floating mt-5">
                <label for="pass2">Repite la contraseña <?= !isset($_GET['modificarUsuario']) ? '*' : '' ?></label>
                <input type="password" name="pass2" id="pass2" class="form-control <?= $feedback['pass2']['inputClass'] ?? '' ?>" maxlength="<?= FORM_PASS_MAX_RANGE ?>" placeholder="">
                <div class="strength-bar" data-bs-strength></div>
            </div>
            <?php if (isset($feedback['pass2']['feedbackClass']) && isset($feedback['pass2']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['pass2']['feedbackClass'] ?>"><?= htmlspecialchars($feedback['pass2']['feedbackMessage'], ENT_QUOTES, SITE_CODIFICATION) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <?php if (isset($userAdminActive)): ?>
        <div class="row g-2 gap-4">
            <div class="md:col">
                <div class="form-floating mt-5">
                    <label for="rol">Rol *</label>
                    <select name="rol" id="rol" class="form-control <?= $feedback['rol']['inputClass'] ?? '' ?>">
                        <option>Escoge uno</option>
                        <option value="user" <?= ((isset($feedback['rol']['inputValue']) && $feedback['rol']['inputValue'] === 'user') || (isset($userData) && $userData !== null && $userData->getRol() === 'user')) ? 'selected' : '' ?>>Usuario</option>
                        <option value="admin" <?= ((isset($feedback['rol']['inputValue']) && $feedback['rol']['inputValue'] === 'admin') || (isset($userData) && $userData !== null && $userData->getRol() === 'admin')) ? 'selected' : '' ?>>Administrador</option>
                    </select>
                </div>
                <?php if (isset($feedback['rol']['feedbackClass']) && isset($feedback['rol']['feedbackMessage'])): ?>
                    <div class="pt-1 ps-5 pe-5 <?= $feedback['rol']['feedbackClass'] ?>"><?= $feedback['rol']['feedbackMessage'] ?></div>
                <?php endif; ?>
            </div>
            <div class="md:col"></div>
        </div>
    <?php endif; ?>
    <p class="fg-secondary mt-5 mb-0">* Campo obligatorio</p>
    <?php if (isset($userAdminActive) && isset($_GET['modificarUsuario'])): ?>
        <input type="hidden" name="idUser" value="<?= $_GET['modificarUsuario'] ?>">
    <?php endif; ?>
    <button type="submit" class="btn-solid mt-5 theme-inverse"><?= isset($userAdminActive) ? (isset($_GET['registrarUsuario']) ? 'Registrar usuario' : 'Modificar usuario') : 'Registrarse' ?></button>
    <?php if (isset($userAdminActive)): ?>
        <a href="<?= BASE_PATH ?>usuarios-administracion.php"><button type="button" class="btn-solid theme-secondary mt-5 ms-5">Cancelar</button></a>
    <?php endif; ?>
</form>
