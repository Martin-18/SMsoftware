<?php

/*
| Mensajes de validación en español (Colombia). Cubren las reglas que usa el sitio y las más comunes;
| las que falten caen en inglés (los textos de Laravel).
*/

return [
    'accepted' => 'Debes aceptar el campo :attribute.',
    'array' => 'El campo :attribute debe ser una lista.',
    'boolean' => 'El campo :attribute debe ser verdadero o falso.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'date' => 'El campo :attribute debe ser una fecha válida.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'exists' => 'El :attribute elegido no es válido.',
    'file' => 'El campo :attribute debe ser un archivo.',
    'image' => 'El campo :attribute debe ser una imagen.',
    'in' => 'El :attribute elegido no es válido.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'array' => 'El campo :attribute puede tener máximo :max elementos.',
        'file' => 'El archivo :attribute puede pesar máximo :max kilobytes.',
        'numeric' => 'El campo :attribute puede ser máximo :max.',
        'string' => 'El campo :attribute puede tener máximo :max caracteres.',
    ],
    'mimes' => 'El campo :attribute debe ser un archivo de tipo: :values.',
    'min' => [
        'array' => 'El campo :attribute debe tener al menos :min elementos.',
        'file' => 'El archivo :attribute debe pesar al menos :min kilobytes.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'numeric' => 'El campo :attribute debe ser un número.',
    'regex' => 'El formato del campo :attribute no es válido.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'unique' => 'Ese :attribute ya está registrado.',
    'uploaded' => 'No se pudo subir el archivo :attribute.',
    'url' => 'El campo :attribute debe ser una dirección web válida.',

    'attributes' => [
        'password' => 'contraseña',
        'name' => 'nombre',
        'email' => 'correo',
        'phone' => 'WhatsApp',
        'message' => 'mensaje',
        'service_interest' => 'servicio',
        'title' => 'título',
        'description' => 'descripción',
        'category' => 'categoría',
        'image' => 'imagen',
        'type' => 'tipo',
        'path' => 'ruta',
        'label' => 'etiqueta',
        'referrer' => 'referencia',
    ],
];
