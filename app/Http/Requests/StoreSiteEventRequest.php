<?php

namespace App\Http\Requests;

use App\Models\SiteEvent;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSiteEventRequest extends FormRequest
{
    /**
     * Cualquier visitante puede reportar un clic; es anónimo.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in([SiteEvent::TYPE_VISIT, SiteEvent::TYPE_WHATSAPP, SiteEvent::TYPE_AVISAME])],
            'path' => ['required', 'string', 'max:255', 'regex:/^\/[^\s<>"\']*$/'],
            'label' => ['nullable', 'string', 'max:100'],
            // document.referrer del navegador: de dónde llegó la persona (solo para visitas).
            'referrer' => ['nullable', 'string', 'max:2048'],
        ];
    }
}
