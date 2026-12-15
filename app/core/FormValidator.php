<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se define la clase 'FormValidator', que se encargará de validar todos los inputs recibidos a través de los formularios
class FormValidator {

    // Se define el método 'numberFormatter()', que formateará el número que se mostrará como rango en los mensajes de validación
    private static function numberFormatter(int|float $number, int $maxDecimals = 3): string {
        $format = number_format($number, $maxDecimals, ',', '.');

        // Se eliminan los 0 del final y, si no quedan decimales, también la coma
        if (str_contains($format, ',')) {
            $format = rtrim(rtrim($format, '0'), ',');
        }

        return $format;
    }

    // Se define el método 'sizeFormatter()', que formateará el tamaño de imagen permitido
    private static function sizeFormatter(int $number): string {

        $units = ['B', 'KB', 'MB'];
        $i = 0;

        while ($number >= 1024 && $i < count($units) - 1) {
            $number /= 1024;
            $i++;
        }

        return self::numberFormatter($number) . ' ' . $units[$i];
    }

    // Se define el método 'validateValue()', que validará el dato pasado por parámetro; y retornará un array con el resultado de la validación, el dato validado o en formato string, clases CSS para la vista del formulario y un mensaje personalizado del error o validación
    private static function validateValue(string $inputName, mixed $inputValue, int $minRange, int $maxRange, string $regExp, string $regExMessage, string $formType = ''): ?array {

        // Se comprueba que el dato sea un string
        if (!is_string($inputValue)) {
            return [
                'validated' => false,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'inputValue' => '',
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => 'El campo tiene un formato incorrecto.'
            ];
        }

        // Se comprueba que el dato recibido tenga codificación UTF-8
        if (!mb_check_encoding($inputValue, SITE_CODIFICATION)) {
            return [
                'validated' => false,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'inputValue' => '',
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => 'El campo tiene caracteres no válidos.'
            ];
        }

        // Se sanea el dato
        if ($inputName === 'tel') {
            $inputValue = trim(preg_replace('/[\s.\-()]/', '', $inputValue));
        } elseif (in_array($inputName, ['reason', 'text'], true)) {
            $inputValue = str_replace(["\r\n", "\r"], "\n", $inputValue);
            $inputValue = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $inputValue);
            $inputValue = preg_replace('/\h+/u', ' ', $inputValue);
            $inputValue = preg_replace('/ ?\n ?/', "\n", $inputValue);
            $inputValue = preg_replace('/\n{3,}/', "\n\n", $inputValue);
            $inputValue = trim($inputValue);
        } elseif ($inputName !== 'pass1' && $inputName !== 'pass2') {
            $inputValue = trim(preg_replace('/\s+/u', ' ', $inputValue));
        }

        // Se convierte a minúsculas el campo 'Rol'
        if ($inputName === 'rol') {
            $inputValue = mb_strtolower($inputValue, SITE_CODIFICATION);
        }

        // Se comprueba que el dato no esté vacío y se retorna null si el campo está vacío y es la dirección o, en caso de un administrador, las contraseñas de otro usuario (ya que la dirección no es obligatoria rellenarla y las contraseñas no debería ser obligatorio modificarlas otra persona), o retorna el array correspondiente si es otro campo
        if ($inputValue === '') {
            if ($inputName === 'address' || ($formType === 'adminModify' && in_array($inputName, ['pass1', 'pass2'], true))) {
                return null;
            } else {
                return [
                    'validated' => false,
                    'inputName' => $inputName,
                    'inputClass' => 'is-invalid',
                    'inputValue' => '',
                    'feedbackClass' => 'invalid-feedback',
                    'feedbackMessage' => 'El campo está vacío.'
                ];
            }
        }

        // Si el campo no es una fecha, sexo, rol, tiempo o id, se calcula la longitud de caracteres y se comprueba que sea una longitud permitida; en el caso de contraseñas, se calcula también la longitud de bytes
        if (!in_array($inputName, ['birth', 'sex', 'rol', 'date', 'time', 'idAppointment', 'idNews'], true)) {
            $length = mb_strlen($inputValue, SITE_CODIFICATION);

            if (($inputName === 'pass1' || $inputName === 'pass2') && ($length < $minRange || $length > $maxRange || strlen($inputValue) > 72)) {
                return [
                    'validated' => false,
                    'inputName' => $inputName,
                    'inputClass' => 'is-invalid',
                    'inputValue' => $inputValue,
                    'feedbackClass' => 'invalid-feedback',
                    'feedbackMessage' => 'El campo tiene que tener entre ' . self::numberFormatter($minRange) . ' y ' . self::numberFormatter($maxRange) . ' caracteres, y un máximo de 72 bytes. Ten en cuenta que las letras con tildes, la ñ y la ç, en minúsculas o en mayúsculas, y los símbolos ¡ ¿ ´ "· ¬ cuentan como 2 bytes. Y el € y letras de algunos alfabetos, como el chino o el japonés, cuentan como 3 bytes.'
                ];
            } elseif ($length < $minRange || $length > $maxRange) {
                return [
                    'validated' => false,
                    'inputName' => $inputName,
                    'inputClass' => 'is-invalid',
                    'inputValue' => $inputValue,
                    'feedbackClass' => 'invalid-feedback',
                    'feedbackMessage' => 'El campo tiene que tener entre ' . self::numberFormatter($minRange) . ' y ' . self::numberFormatter($maxRange) . ' caracteres.'
                ];
            }
        }

        // Se valida el dato con el filtro FILTER_VALIDATE_EMAIL si es un email, con la función checkdate() si es una fecha, con un listado definido si es el sexo o el rol, con comprobaciones si es una hora, con el filtro FILTER_VALIDATE_INT si es un id, o con su expresión regular si es otro campo, excepto con
        $valueValidated = false;

        if ($inputName === 'email') {
            $valueValidated = filter_var($inputValue, FILTER_VALIDATE_EMAIL);
        } elseif ($inputName === 'birth' || $inputName === 'date') {
            $date = explode('/', str_replace(['-', '.'], '/', $inputValue));

            // Si la fecha llega en formato [año, mes, día], se cambia a [día, mes, año]
            if (count($date) === 3 && strlen($date[0]) === 4) {
                $date = array_reverse($date);
            }

            // Se comprueba que sea una fecha válida
            if (count($date) === 3 && ctype_digit($date[0]) && ctype_digit($date[1]) && ctype_digit($date[2]) && strlen($date[0]) <= 2 && strlen($date[1]) <= 2 && strlen($date[2]) === 4 && checkdate((int) $date[1], (int) $date[0], (int) $date[2])) {
                $dateValidated = sprintf('%04d-%02d-%02d', (int) $date[2], (int) $date[1], (int) $date[0]);

                if ($inputName === 'birth') {
                    if ($dateValidated >= FORM_BIRTH_MIN && $dateValidated <= date('Y-m-d')) {
                        $valueValidated = $dateValidated;
                    } else {
                        $regExMessage = 'La fecha tiene un formato correcto, pero no es válida. Tiene que estar entre ' . date('d/m/Y', strtotime(FORM_BIRTH_MIN)) . ' y ' . date('d/m/Y') . ', ambos inclusive.';
                    }
                }

                if ($inputName === 'date') {
                    if ($dateValidated >= date('Y-m-d') && $dateValidated <= FORM_DATE_MAX) {
                        $valueValidated = $dateValidated;
                    } else {
                        $regExMessage = 'La fecha tiene un formato correcto, pero no es válida. Tiene que estar entre ' . date('d/m/Y') . ' y ' . date('d/m/Y', strtotime(FORM_DATE_MAX)) . ', ambos inclusive.';
                    }
                }
            }
        } elseif ($inputName === 'sex') {
            if (in_array($inputValue, ['Hombre', 'Mujer', 'No indicado'], true)) {
                $valueValidated = $inputValue;
            }
        } elseif ($inputName === 'rol') {
            if (in_array($inputValue, ['admin', 'user'], true)) {
                $valueValidated = $inputValue;
            }
        } elseif ($inputName === 'time') {
            $time = DateTime::createFromFormat('!H:i', $inputValue);

            if ($time !== false && $time->format('H:i') === $inputValue) {
                $valueValidated = $inputValue;
            }
        } elseif (in_array($inputName, ['idAppointment', 'idNews'], true)) {
            $valueValidated = filter_var($inputValue, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        } else {
            $valueValidated = filter_var($inputValue, FILTER_VALIDATE_REGEXP, ['options' => ['regexp' => $regExp]]);
        }

        if ($valueValidated === false) {
            return [
                'validated' => false,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'inputValue' => $inputValue,
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => $regExMessage
            ];
        }

        // Si ha pasado todas las comprobaciones, se retorna la validación del dato
        if ($inputName === 'pass1' || $inputName === 'pass2') {
            return [
                'validated' => true,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'inputValue' => '',
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => 'El campo tiene un formato correcto, pero, si ha habido algún error, por seguridad, debes escribir de nuevo la contraseña.'
            ];
        } else {
            return [
                'validated' => true,
                'inputName' => $inputName,
                'inputClass' => 'is-valid',
                'inputValue' => $valueValidated,
                'feedbackClass' => 'valid-feedback',
                'feedbackMessage' => 'El campo tiene un formato correcto.'
            ];
        }

    }

    // Se define el método 'validateImg()', que validará y gestionará la imagen pasada por parámetro; y retornará un array con el resultado de la validación, el dato validado o en formato string, clases CSS para la vista del formulario y un mensaje personalizado del error o validación
    private static function validateImg(string $inputName, mixed $img): array {

        // Se comprueba que se ha recibido la imagen con la estructura que genera PHP
        if (!is_array($img) || !isset($img['error']) || !is_int($img['error'])) {
            return [
                'validated' => false,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => 'No se ha recibido la imagen correctamente.'
            ];
        }

        // Se comprueba que la imagen se haya subido correctamente
        if ($img['error'] !== UPLOAD_ERR_OK) {
            $error = match($img['error']) {
                UPLOAD_ERR_INI_SIZE => 'El tamaño de la imagen no debe superar los ' . self::sizeFormatter(FORM_IMG_MAX_SIZE) . '.',
                UPLOAD_ERR_FORM_SIZE => 'El tamaño de la imagen no debe superar los ' . self::sizeFormatter(FORM_IMG_MAX_SIZE) . '.',
                UPLOAD_ERR_PARTIAL => 'El archivo se ha recibido de forma incompleta.',
                UPLOAD_ERR_NO_FILE => 'No se ha seleccionado ningún archivo.',
                default => 'Se ha producido un error inesperado durante la subida.'
            };

            return [
                'validated' => false,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => $error
            ];
        }

        // Se comprueba que el tamaño no supere el límite permitido
        if ($img['size'] > FORM_IMG_MAX_SIZE) {
            return [
                'validated' => false,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => 'El tamaño de la imagen no debe superar los ' . self::sizeFormatter(FORM_IMG_MAX_SIZE) . '.'
            ];
        }

        // Se comprueba que el archivo sea realmente una imagen
        $imgData = getimagesize($img['tmp_name']);

        if ($imgData === false) {
            return [
                'validated' => false,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => 'El archivo enviado no es una imagen válida.'
            ];
        }

        // Se comprueba que el tipo de la imagen esté permitido
        if (!array_key_exists($imgData['mime'], FORM_IMG_ALLOWED_TYPES)) {
            return [
                'validated' => false,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => 'Solo se permiten imágenes en los siguientes formatos: JPEG, PNG o WEBP.'
            ];
        }

        // Se comprueba que las dimensiones se encuentren dentro del rango permitido
        $imgWidth = $imgData[0];
        $imgHeight = $imgData[1];

        if ($imgWidth < FORM_IMG_ALLOWED_DIMENSIONS['min_range'] || $imgWidth > FORM_IMG_ALLOWED_DIMENSIONS['max_range'] || $imgHeight < FORM_IMG_ALLOWED_DIMENSIONS['min_range'] || $imgHeight > FORM_IMG_ALLOWED_DIMENSIONS['max_range']) {
            return [
                'validated' => false,
                'inputName' => $inputName,
                'inputClass' => 'is-invalid',
                'feedbackClass' => 'invalid-feedback',
                'feedbackMessage' => 'La imagen debe tener una dimensión entre ' . self::numberFormatter(FORM_IMG_ALLOWED_DIMENSIONS['min_range'], 0) . ' y ' . self::numberFormatter(FORM_IMG_ALLOWED_DIMENSIONS['max_range'], 0) . ' píxeles, tanto de ancho como de alto.'
            ];
        }

        // Si se ha validado la imagen, se retorna el array de confirmación
        return [
            'validated' => true,
            'inputName' => $inputName,
            'inputClass' => 'is-valid',
            'feedbackClass' => 'valid-feedback',
            'feedbackMessage' => 'La imagen es correcta, pero, si ha habido algún error, debes seleccionar de nuevo la imagen.',
            'mime' => $imgData['mime']
        ];
    }

    // Se define el método 'validateForm()', que validará cualquier formulario de tipo usuario
    public static function validateForm(string $formType, mixed $userName, mixed $pass1, mixed $pass2 = '', mixed $name = '', mixed $surname = '', mixed $email = '', mixed $tel = '', mixed $birth = '', mixed $address = '', mixed $sex = '', mixed $rol = '', mixed $idUser = ''): array {

        // Se declara la variable '$feedback', que recogerá textos y clases que devolverá a la función principal
        $feedback = [];

        // Se valida cada dato del formulario y se añade su feedback a la variable '$feedback'
        $feedback['name'] = self::validateValue('name', $name, FORM_NAME_MIN_RANGE, FORM_NAME_MAX_RANGE, FORM_NAME_REGEXP, 'El campo tiene un formato incorrecto. Se admiten letras y espacios.');

        $feedback['surname'] = self::validateValue('surname', $surname, FORM_SURNAME_MIN_RANGE, FORM_SURNAME_MAX_RANGE, FORM_SURNAME_REGEXP, 'El campo tiene un formato incorrecto. Se admiten letras y espacios.');

        $feedback['email'] = self::validateValue('email', $email, FORM_EMAIL_MIN_RANGE, FORM_EMAIL_MAX_RANGE, '', 'El campo tiene un formato incorrecto. Se admite un formato de email válido.');

        $feedback['tel'] = self::validateValue('tel', $tel, FORM_TEL_MIN_RANGE, FORM_TEL_MAX_RANGE, FORM_TEL_REGEXP, "El campo tiene un formato incorrecto. Se admite un número de teléfono válido nacional (España) o internacional. Puede ir precedido por '+' o '00', y el prefijo del país.");

        $feedback['birth'] = self::validateValue('birth', $birth, 0, 0, '', "El campo tiene un formato incorrecto. Se admite una fecha válida, en formato (d)d/(m)m/aaaa, separada por barra (/), por guion (-) o por punto (.).");

        $feedback['address'] = self::validateValue('address', $address, FORM_ADDRESS_MIN_RANGE, FORM_ADDRESS_MAX_RANGE, FORM_ADDRESS_REGEXP, "El campo tiene un formato incorrecto. Se admiten letras, cifras, espacios y los símbolos ' ’ º ª ° . , / # ( ) -. Debe empezar por una letra o cifra.");

        $feedback['sex'] = self::validateValue('sex', $sex, 0, 0, '', "El campo tiene un formato incorrecto. Se admiten los valores 'Hombre', 'Mujer' y 'No indicado'.");

        $feedback['userName'] = self::validateValue('userName', $userName, FORM_USERNAME_MIN_RANGE, FORM_USERNAME_MAX_RANGE, FORM_USERNAME_REGEXP, 'El campo tiene un formato incorrecto. Se admiten letras minúsculas del alfabeto inglés, cifras y el símbolo _. Debe empezar por una letra y terminar por una letra o cifra. No puede haber dos símbolos _ seguidos.');

        $feedback['pass1'] = self::validateValue('pass1', $pass1, FORM_PASS_MIN_RANGE, FORM_PASS_MAX_RANGE, FORM_PASS_REGEXP, 'El campo tiene un formato incorrecto. Se admiten letras, cifras, espacios y los siguientes caracteres: ¡ ! ¿ ? ( ) { } [ ] / \ < > , ; . : - _ | \' " ´ ` ¨ ^ @ # $ % & = * + · ~ ¬ €. Debe haber, al menos, una letra mayúscula, una letra minúscula, una cifra y un símbolo.', $formType);

        $feedback['pass2'] = self::validateValue('pass2', $pass2, FORM_PASS_MIN_RANGE, FORM_PASS_MAX_RANGE, FORM_PASS_REGEXP, 'El campo tiene un formato incorrecto. Se admiten letras, cifras, espacios y los siguientes caracteres: ¡ ! ¿ ? ( ) { } [ ] / \ < > , ; . : - _ | \' " ´ ` ¨ ^ @ # $ % & = * + · ~ ¬ €. Debe haber, al menos, una letra mayúscula, una letra minúscula, una cifra y un símbolo.', $formType);

        $feedback['rol'] = self::validateValue('rol', $rol, 0, 0, '', "El campo tiene un formato incorrecto. Se admiten los valores 'Admin' y 'User'.");

        $feedback['idUser'] = self::validateValue('idAppointment', $idUser, 0, 0, '', 'No se ha recibido un id válido.');

        // Si no es el formulario de login y se han pasado contraseñas, tienen un formato válido y no coinciden, se cambian las clases correspondientes y el texto que se muestra en pantalla
        if ($formType !== 'login' && $feedback['pass1']['validated'] && $feedback['pass2']['validated'] && $pass1 !== $pass2) {
            $feedback['pass1']['validated'] = false;
            $feedback['pass1']['inputClass'] = 'is-invalid';
            $feedback['pass1']['feedbackClass'] = 'invalid-feedback';
            $feedback['pass1']['feedbackMessage'] = 'El campo tiene un formato correcto, pero no coinciden las contraseñas.';
            $feedback['pass2']['validated'] = false;
            $feedback['pass2']['inputClass'] = 'is-invalid';
            $feedback['pass2']['feedbackClass'] = 'invalid-feedback';
            $feedback['pass2']['feedbackMessage'] = 'El campo tiene un formato correcto, pero no coinciden las contraseñas.';
        }

        // Si no es el formulario de login, se guarda en la variable '$feedback' si existe o no algún otro usuario con el email o el nombre de usuario introducidos
        if ($formType !== 'login') {
            $userDao = new UserDAO();

            if ($feedback['email']['validated'] && $userDao->searchByEmail($feedback['email']['inputValue'], $feedback['idUser']['validated'] ? $feedback['idUser']['inputValue'] : null)) {
                $feedback['email']['validated'] = false;
                $feedback['email']['inputClass'] = 'is-invalid';
                $feedback['email']['feedbackClass'] = 'invalid-feedback';
                $feedback['email']['feedbackMessage'] = 'El campo tiene un formato correcto, pero ya hay un usuario con el email introducido.';
            }

            if ($feedback['userName']['validated'] && $userDao->searchByUserName($feedback['userName']['inputValue'], $feedback['idUser']['validated'] ? $feedback['idUser']['inputValue'] : null)) {
                $feedback['userName']['validated'] = false;
                $feedback['userName']['inputClass'] = 'is-invalid';
                $feedback['userName']['feedbackClass'] = 'invalid-feedback';
                $feedback['userName']['feedbackMessage'] = 'El campo tiene un formato correcto, pero ya hay un usuario con el nombre de usuario introducido.';
            }
        }

        return $feedback;
    }

    // Se define el método 'validateAppointmentForm()', que validará cualquier formulario de tipo cita
    public static function validateAppointmentForm(mixed $date, mixed $time, mixed $reason, mixed $idUser, mixed $idAppointment): array {

        // Se declara la variable '$feedback', que recogerá textos y clases que devolverá a la función principal
        $feedback = [];

        // Se valida cada dato del formulario y se añade su feedback a la variable '$feedback'
        $feedback['date'] = self::validateValue('date', $date, 0, 0, '', "El campo tiene un formato incorrecto. Se admite una fecha válida, en formato (d)d/(m)m/aaaa, separada por barra (/), por guion (-) o por punto (.).");

        $feedback['time'] = self::validateValue('time', $time, 0, 0, '', "El campo tiene un formato incorrecto. Se admite una hora válida, en formato hh/mm, separada por dos puntos (:).");

        $feedback['reason'] = self::validateValue('reason', $reason, FORM_REASON_MIN_RANGE, FORM_REASON_MAX_RANGE, FORM_REASON_REGEXP, "El campo tiene caracteres no permitidos.");

        $feedback['idUser'] = self::validateValue('idAppointment', $idUser, 0, 0, '', 'No se ha recibido un id válido.');

        $feedback['idAppointment'] = self::validateValue('idAppointment', $idAppointment, 0, 0, '', 'No se ha recibido un id válido.');

        // Si la hora tiene un formato válido, se comprueba que sea una hora válida para recibir citas
        if ($feedback['time']['validated']) {
            $times = [];

            for ($h = FORM_TIME_MIN_HOUR; $h <= FORM_TIME_MAX_HOUR; $h++) {
                for ($m = 0; $m <= 59; $m += FORM_TIME_INTERVAL) {
                    $time = $h . ':' . ($m === 0 ? '0' : '') . $m;
                    array_push($times, $time);
                }
            }

            if (!in_array($feedback['time']['inputValue'], $times, true)) {
                $feedback['time']['validated'] = false;
                $feedback['time']['inputClass'] = 'is-invalid';
                $feedback['time']['feedbackClass'] = 'invalid-feedback';
                $feedback['time']['feedbackMessage'] = 'El campo tiene un formato correcto, pero la hora no está permitida. Tiene que ser una hora entre las ' . $times[0] . ' y las ' . $times[count($times) - 1] . ' cada ' . FORM_TIME_INTERVAL . ' minutos.';
            }

            // Si la fecha también tiene formato válido, se guarda la fecha completa en una nueva clave de la variable '$feedback'
            if ($feedback['date']['validated']) {
                $feedback['dateTime'] = $feedback['date']['inputValue'] . ' ' . $feedback['time']['inputValue'] . ':00';
            }
        }

        // Si la fecha y hora seleccionadas ya han pasado, se cambian las claves necesarias en la variable '$feedback' para informar de ello
        if ($feedback['dateTime'] < date('Y-m-d H:i:s')) {
            $feedback['date']['inputClass'] = 'is-invalid';
            $feedback['date']['feedbackClass'] = 'invalid-feedback';
            $feedback['date']['feedbackMessage'] = 'El campo tiene un formato correcto, pero la fecha y hora seleccionadas ya han pasado. Tiene que ser una fecha y hora en futuro.';
            $feedback['time']['validated'] = false;
            $feedback['time']['inputClass'] = 'is-invalid';
            $feedback['time']['feedbackClass'] = 'invalid-feedback';
            $feedback['time']['feedbackMessage'] = 'El campo tiene un formato correcto, pero la fecha y hora seleccionadas ya han pasado. Tiene que ser una fecha y hora en futuro.';
        }

        return $feedback;
    }

    // Se define el método 'validateNewsForm()', que validará cualquier formulario de tipo noticia
    public static function validateNewsForm(mixed $img, mixed $title, mixed $text, mixed $idNews): array {

        // Se declara la variable '$feedback', que recogerá textos y clases que devolverá a la función principal
        $feedback = [];

        // Se valida cada dato del formulario y se añade su feedback a la variable '$feedback'
        $feedback['img'] = self::validateImg('img', $img);

        $feedback['title'] = self::validateValue('title', $title, FORM_NEWS_TITLE_MIN_RANGE, FORM_NEWS_TITLE_MAX_RANGE, FORM_NEWS_TITLE_REGEXP, 'El campo tiene un formato incorrecto. Debe empezar por una letra, un número, un símbolo matemático o uno de los siguientes signos: ( [ { « “ ‘ ¡ ¿ " \'. El resto del título puede llevar letras, números, espacios y los siguientes símbolos: . , ; : ¿ ? ¡ ! \' " ( ) « » % € < > = + -');

        $feedback['text'] = self::validateValue('text', $text, FORM_NEWS_TEXT_MIN_RANGE, FORM_NEWS_TEXT_MAX_RANGE, FORM_NEWS_TEXT_REGEXP, 'El campo tiene un formato incorrecto. Se admiten letras, números, espacios, símbolos de puntuación y matemáticos y los siguientes símbolos: € $ °.');

        $feedback['idNews'] = self::validateValue('idNews', $idNews, 0, 0, '', 'No se ha recibido un id válido.');

        return $feedback;
    }

}
