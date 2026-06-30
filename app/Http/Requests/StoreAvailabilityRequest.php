<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'attendant_id' => ['required', 'integer', 'exists:users,id'],
            'day_of_week'  => ['required', 'integer', 'min:0', 'max:6'],
            'start_time'   => ['required', 'date_format:H:i'],
            'end_time'     => ['required', 'date_format:H:i', 'after:start_time'],
            'active'       => ['boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->has('attendant_id')) {
                    return;
                }

                $attendantId = $this->input('attendant_id');
                $user = \App\Models\User::find($attendantId);

                if (! $user || $user->role !== UserRole::Attendant) {
                    $validator->errors()->add(
                        'attendant_id',
                        'O usuário selecionado não é um atendente.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'attendant_id.required' => 'O atendente é obrigatório.',
            'attendant_id.exists'   => 'O atendente selecionado não existe.',
            'day_of_week.required'  => 'O dia da semana é obrigatório.',
            'day_of_week.integer'   => 'O dia da semana deve ser um número inteiro.',
            'day_of_week.min'       => 'O dia da semana deve ser entre 0 (Domingo) e 6 (Sábado).',
            'day_of_week.max'       => 'O dia da semana deve ser entre 0 (Domingo) e 6 (Sábado).',
            'start_time.required'   => 'O horário inicial é obrigatório.',
            'start_time.date_format' => 'O horário inicial deve estar no formato HH:MM.',
            'end_time.required'     => 'O horário final é obrigatório.',
            'end_time.date_format'  => 'O horário final deve estar no formato HH:MM.',
            'end_time.after'        => 'O horário final deve ser posterior ao horário inicial.',
            'active.boolean'        => 'O campo ativo deve ser verdadeiro ou falso.',
        ];
    }
}
