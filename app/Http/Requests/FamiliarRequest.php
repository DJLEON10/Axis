<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FamiliarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'habitante_id' => 'required|exists:habitantes,id',
            'nombre'       => 'required|string|max:120',
            'parentezco'   => 'required|string|max:50',
            'direccion'    => 'required|string|max:150',
            'celular'      => 'required|string|max:40',
        ];
    }
	
    public function attributes()
    {
        return [
            'habitante_id' => 'Habitante asignado',
            'parentezco'   => 'Parentesco',
            'direccion'    => 'Dirección',
            'celular'      => 'Número de celular',
        ];
    }
}
