<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|min:5|max:120',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:new,in_progress,done,archived',
            'priority' => 'sometimes|required|integer|between:1,5',
            'due_date' => 'nullable|date',
            'karada_project' => 'sometimes|required|in:karada_u,prohuntr,other',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Название задачи обязательно',
            'title.min' => 'Название должно содержать минимум 5 символов',
            'title.max' => 'Название не должно превышать 120 символов',
            'status.required' => 'Статус обязателен',
            'status.in' => 'Неверный статус',
            'priority.required' => 'Приоритет обязателен',
            'priority.between' => 'Приоритет должен быть от 1 до 5',
            'karada_project.required' => 'Проект обязателен',
            'karada_project.in' => 'Неверный проект',
            'due_date.date' => 'Неверная дата дедлайна',
        ];
    }
}
