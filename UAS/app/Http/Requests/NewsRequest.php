<?php

namespace App\Http\Requests;

use App\Models\News;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:200'],
            'category'     => ['required', 'string', Rule::in(News::CATEGORIES)],
            'summary'      => ['required', 'string', 'max:300'],
            'content'      => ['required', 'string'],
            'status'       => ['required', 'string', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'Judul berita wajib diisi.',
            'category.required' => 'Kategori berita wajib dipilih.',
            'summary.required'  => 'Ringkasan berita wajib diisi.',
            'content.required'  => 'Isi berita wajib diisi.',
            'status.required'   => 'Status publikasi berita wajib dipilih.',
            'image.image'       => 'File sampul harus berupa gambar.',
            'image.max'         => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
