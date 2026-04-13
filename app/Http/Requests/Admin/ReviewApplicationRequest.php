<?php

namespace App\Http\Requests\Admin;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->user() === null) {
            return false;
        }

        $application = $this->route('application');

        return $application instanceof Application
            && $application->isPending();
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([ApplicationStatus::Approved->value, ApplicationStatus::Rejected->value]),
            ],
            'admin_message' => ['required', 'string', 'min:1', 'max:10000'],
        ];
    }
}
