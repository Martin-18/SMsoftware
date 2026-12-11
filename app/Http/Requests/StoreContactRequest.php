<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * El WhatsApp se guarda solo con dígitos (sin el 57 del país), así que se aceptan
     * espacios, guiones, puntos, paréntesis y el +57; el correo vacío se guarda como null.
     */
    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/\D+/', '', (string) $this->input('phone'));

        if (strlen($phone) === 12 && str_starts_with($phone, '57')) {
            $phone = substr($phone, 2);
        }

        $this->merge([
            'phone' => $phone,
            'email' => trim((string) $this->input('email')) ?: null,
            'name' => trim((string) $this->input('name')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', "regex:/^[\p{L}\s.'\-]+$/u"],
            'phone' => ['required', 'regex:/^\d{10}$/'],
            'email' => ['nullable', 'email:rfc,dns', 'max:150'],
            'service_interest' => ['required', 'in:diseno,diseno_basico,diseno_intermedio,diseno_premium,ciberseguridad,servicios_tecnicos,otro'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'privacy' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Escribe tu nombre.',
            'name.max' => 'El nombre puede tener máximo 100 caracteres.',
            'name.regex' => 'El nombre solo puede tener letras, espacios, puntos, guiones y apóstrofos.',
            'phone.required' => 'Escribe tu número de WhatsApp para poder responderte.',
            'phone.regex' => 'Escribe los 10 dígitos de tu WhatsApp, por ejemplo 310 534 1232.',
            'email.email' => 'Revisa el correo: parece que le falta algo, como la @ o el dominio.',
            'email.max' => 'El correo puede tener máximo 150 caracteres.',
            'service_interest.required' => 'Elige el servicio que te interesa.',
            'service_interest.in' => 'Elige uno de los servicios de la lista.',
            'message.required' => 'Cuéntanos qué necesitas.',
            'message.min' => 'Cuéntanos un poco más: al menos 10 caracteres.',
            'message.max' => 'El mensaje puede tener máximo 2.000 caracteres.',
            'privacy.accepted' => 'Debes autorizar el tratamiento de tus datos personales para enviar el mensaje.',
        ];
    }
}
