<?php

declare(strict_types=1);

namespace App\Component\Tariff\Presentation\Http\Request;

use Illuminate\Foundation\Http\FormRequest;

class ListTariffCodesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, string[]>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function search(): ?string
    {
        return $this->input('search');
    }

    public function perPage(): int
    {
        return (int) ($this->input('per_page') ?? 20);
    }

    public function page(): int
    {
        return (int) ($this->input('page') ?? 1);
    }
}
