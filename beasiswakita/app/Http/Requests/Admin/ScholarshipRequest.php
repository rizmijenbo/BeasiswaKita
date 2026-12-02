<?php

namespace App\Http\Requests\Admin;

use App\Models\Scholarship;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScholarshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Ubah kolom teks (satu item per baris) menjadi array.
     * Checkbox "is_active" juga dinormalkan menjadi boolean.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'benefits' => $this->lines($this->input('benefits_text')),
            'requirements_akademik' => $this->lines($this->input('requirements_akademik_text')),
            'requirements_administrasi' => $this->lines($this->input('requirements_administrasi_text')),
            'requirements_umum' => $this->lines($this->input('requirements_umum_text')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::in(Scholarship::LEVELS)],
            'summary' => ['required', 'string', 'max:300'],
            'description' => ['required', 'string', 'max:5000'],

            'benefits' => ['required', 'array', 'min:1'],
            'benefits.*' => ['string', 'max:300'],

            'open_date' => ['required', 'date'],
            'deadline' => ['required', 'date', 'after_or_equal:open_date'],
            'official_url' => ['required', 'url:http,https', 'max:2048'],
            'is_active' => ['boolean'],

            'requirements_akademik' => ['array'],
            'requirements_akademik.*' => ['string', 'max:500'],
            'requirements_administrasi' => ['array'],
            'requirements_administrasi.*' => ['string', 'max:500'],
            'requirements_umum' => ['array'],
            'requirements_umum.*' => ['string', 'max:500'],

            'document_guides' => ['array'],
            'document_guides.*' => ['integer', Rule::exists('document_guides', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama beasiswa wajib diisi.',
            'name.max' => 'Nama beasiswa maksimal 255 karakter.',
            'organizer.required' => 'Penyelenggara wajib diisi.',
            'level.required' => 'Pilih jenjang pendidikan.',
            'level.in' => 'Jenjang pendidikan tidak valid.',
            'summary.required' => 'Ringkasan wajib diisi.',
            'summary.max' => 'Ringkasan maksimal 300 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'benefits.required' => 'Isi minimal satu cakupan bantuan (satu poin per baris).',
            'benefits.min' => 'Isi minimal satu cakupan bantuan (satu poin per baris).',
            'open_date.required' => 'Tanggal dibuka wajib diisi.',
            'open_date.date' => 'Tanggal dibuka tidak valid.',
            'deadline.required' => 'Tanggal tenggat wajib diisi.',
            'deadline.date' => 'Tanggal tenggat tidak valid.',
            'deadline.after_or_equal' => 'Tenggat tidak boleh lebih awal dari tanggal dibuka.',
            'official_url.required' => 'URL situs resmi wajib diisi.',
            'official_url.url' => 'URL situs resmi harus diawali http:// atau https://.',
            'document_guides.*.exists' => 'Dokumen yang dipilih tidak valid.',
        ];
    }

    /**
     * @return array<int, string>
     */
    private function lines(mixed $value): array
    {
        if (! is_string($value)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];

        return array_values(array_filter(
            array_map(fn (string $line): string => trim($line), $lines),
            fn (string $line): bool => $line !== '',
        ));
    }
}
