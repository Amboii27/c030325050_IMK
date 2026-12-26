<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:200'],
            'summary'      => ['nullable', 'string', 'max:300'],
            'content'      => ['required', 'string'],
            'priority'     => ['required', 'string', Rule::in(['normal', 'penting'])],
            'status'       => ['required', 'string', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'Judul pengumuman wajib diisi.',
            'content.required'  => 'Isi pengumuman wajib diisi.',
            'priority.required' => 'Prioritas pengumuman wajib dipilih.',
            'status.required'   => 'Status publikasi wajib dipilih.',
        ];
    }
}
