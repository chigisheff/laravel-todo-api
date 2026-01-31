<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // для тестового задания ок, если будет auth — изменить
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'sometimes|in:pending,completed,cancelled',
        ];
    }

    // Опционально: кастомные сообщения об ошибках 
    public function messages(): array
    {
        return [
            'title.required' => 'Заголовок задачи обязателен!',
            'title.max'      => 'Заголовок слишком длинный (максимум 255 символов).',
            'status.in'      => 'Неверный статус задачи. Доступны: pending, completed, cancelled.',
        ];
    }
}
