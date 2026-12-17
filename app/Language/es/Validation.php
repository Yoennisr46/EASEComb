<?php

/**
 * This file is part of CodeIgniter 4 framework.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

// Validation language settings
return [
    // Core Messages
    'noRuleSets'      => 'No rule sets specified in Validation configuration.',
    'ruleNotFound'    => '"{0}" is not a valid rule.',
    'groupNotFound'   => '"{0}" is not a validation rules group.',
    'groupNotArray'   => '"{0}" rule group must be an array.',
    'invalidTemplate' => '"{0}" is not a valid Validation template.',

    // Rule Messages
    'alpha'                 => 'The {field} field may only contain alphabetical characters.',
    'alpha_dash'            => 'The {field} field may only contain alphanumeric, underscore, and dash characters.',
    'alpha_numeric'         => 'The {field} field may only contain alphanumeric characters.',
    'alpha_numeric_punct'   => 'The {field} field may contain only alphanumeric characters, spaces, and  ~ ! # $ % & * - _ + = | : . characters.',
    'alpha_numeric_space'   => 'The {field} field may only contain alphanumeric and space characters.',
    'alpha_space'           => 'The {field} field may only contain alphabetical characters and spaces.',
    'decimal'               => 'The {field} field must contain a decimal number.',
    'differs'               => 'The {field} field must differ from the {param} field.',
    'equals'                => 'The {field} field must be exactly: {param}.',
    'exact_length'          => 'El campo {field} debe ser de {param} caraccteres.',
    'greater_than'          => 'The {field} field must contain a number greater than {param}.',
    'greater_than_equal_to' => 'The {field} field must contain a number greater than or equal to {param}.',
    'hex'                   => 'The {field} field may only contain hexadecimal characters.',
    'in_list'               => 'The {field} field must be one of: {param}.',
    'integer'               => 'El campo {field} debe contener un valor entero.',
    'is_natural'            => 'Este campo solamente puede contener dígitos.',
    'is_natural_no_zero'    => 'Este campo solamente puede contener dígitos y deben ser mayores que 0',
    'is_not_unique'         => 'El campo {field} debe contener un valor almacenado previamente en la base de datos.',
    'is_unique'             => 'El campo {field} debe contener un valor único.',
    'less_than'             => 'The {field} field must contain a number less than {param}.',
    'less_than_equal_to'    => 'The {field} field must contain a number less than or equal to {param}.',
    'matches'               => 'La confirmación y la contraseña no coinciden.',
    'max_length'            => 'Este campo no puede exceder los {param} caracteres de longitud.',
    'min_length'            => 'Este campo no debe tener menos de {param} caracteres de longitud.',
    'not_equals'            => 'The {field} field cannot be: {param}.',
    'not_in_list'           => 'The {field} field must not be one of: {param}.',
    'numeric'               => 'El campo {field} solamente puede contener números.',
    'regex_match'           => 'The {field} field is not in the correct format.',
    'required'              => 'El campo {field} es obligatorio.',
    'required_with'         => 'The {field} field is required when {param} is present.',
    'required_without'      => 'The {field} field is required when {param} is not present.',
    'string'                => 'The {field} field must be a valid string.',
    'timezone'              => 'The {field} field must be a valid timezone.',
    'valid_base64'          => 'The {field} field must be a valid base64 string.',
    'valid_email'           => 'El campo {field} debe contener una dirección de correo válida.',
    'valid_emails'          => 'Los campos {field} deben contener direcciones de correo válidas.',
    'valid_ip'              => 'The {field} field must contain a valid IP.',
    'valid_url'             => 'The {field} field must contain a valid URL.',
    'valid_url_strict'      => 'The {field} field must contain a valid URL.',
    'valid_date'            => 'The {field} field must contain a valid date.',
    'valid_json'            => 'The {field} field must contain a valid json.',

    // Credit Cards
    'valid_cc_num' => '{field} does not appear to be a valid credit card number.',

    // Files
    'uploaded' => 'No se ha seleccionado un fichero válido para cargar.',
    'max_size' => 'El fichero cargado es demasiado grande.',
    'is_image' => 'El fichero cargado no es un fichero válido, debe cargar un fichero de imagen.',
    'mime_in'  => 'El fichero cargado no es un tipo de fichero válido para este campo.',
    'ext_in'   => 'El fichero cargado no tiene una extensión válida.',
    'max_dims' => 'La imagen cargada no tiene dimensiones válidas.',
];
