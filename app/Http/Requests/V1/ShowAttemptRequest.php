<?php

declare(strict_types=1);

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class ShowAttemptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view', $this->route('attempt')) ?? false;
    }

    /** @return array<string,list<string>> */
    public function rules(): array
    {
        return [];
    }
}
