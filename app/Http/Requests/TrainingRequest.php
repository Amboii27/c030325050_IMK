<?php

namespace App\Http\Requests;

use App\Models\Training;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'                 => ['required', 'string', 'max:200'],
            'category'              => ['required', 'string', Rule::in(Training::CATEGORIES)],
            'description'           => ['required', 'string'],
            'instructor'            => ['nullable', 'string', 'max:150'],
            'start_date'            => ['required', 'date'],
            'end_date'              => ['nullable', 'date', 'after_or_equal:start_date'],
            'location'              => ['required', 'string', 'max:200'],
            'quota'                 => ['nullable', 'integer', 'min:1', 'max:10000'],
            'certification_name'    => ['nullable', 'string', 'max:150'],
            'registration_deadline' => ['nullable', 'date', 'before_or_equal:start_date'],
            'status'                => ['required', 'string', Rule::in(array_keys(Training::STATUSES))],
            'is_featured'           => ['nullable', 'boolean'],
            'image'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'                        => 'Judul pelatihan wajib diisi.',
            'title.max'                             => 'Judul pelatihan maksimal 200 karakter.',
            'category.required'                     => 'Kategori pelatihan wajib dipilih.',
            'category.in'                           => 'Kategori pelatihan tidak valid.',
            'description.required'                  => 'Deskripsi pelatihan wajib diisi.',
            'start_date.required'                   => 'Tanggal mulai wajib diisi.',
            'end_date.after_or_equal'               => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'location.required'                     => 'Lokasi pelatihan wajib diisi.',
            'quota.integer'                         => 'Kuota harus berupa angka bulat.',
            'quota.min'                             => 'Kuota minimal 1 peserta.',
            'registration_deadline.before_or_equal' => 'Batas pendaftaran tidak boleh melewati tanggal mulai.',
            'status.required'                       => 'Status pelatihan wajib dipilih.',
            'status.in'                             => 'Status pelatihan tidak valid.',
            'image.image'                           => 'File yang diunggah harus berupa gambar.',
            'image.mimes'                           => 'Format gambar yang didukung: jpg, jpeg, png, webp.',
            'image.max'                             => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
