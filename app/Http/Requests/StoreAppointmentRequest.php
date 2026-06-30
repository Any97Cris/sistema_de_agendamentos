<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'attendant_id' => ['required', 'integer', 'exists:users,id'],
            'client_name'  => ['required', 'string', 'max:255'],
            'client_email' => ['required', 'email', 'max:255'],
            'scheduled_at' => ['required', 'date_format:Y-m-d H:i:s', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'attendant_id.required'      => 'O atendente é obrigatório.',
            'attendant_id.exists'        => 'O atendente selecionado não existe.',
            'client_name.required'       => 'O nome do cliente é obrigatório.',
            'client_email.required'      => 'O e-mail do cliente é obrigatório.',
            'client_email.email'         => 'Informe um e-mail válido para o cliente.',
            'scheduled_at.required'      => 'A data e hora do agendamento são obrigatórias.',
            'scheduled_at.date_format'   => 'A data e hora devem estar no formato YYYY-MM-DD HH:MM:SS.',
            'scheduled_at.after'         => 'O agendamento deve ser para uma data e hora futuras.',
        ];
    }
}
