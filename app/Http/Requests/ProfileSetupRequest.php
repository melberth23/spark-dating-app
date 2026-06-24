<?php

namespace App\Http\Requests;

use App\Models\Profile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates the dating-profile form (age, gender, location, bio).
 *
 * Account credentials (name, email, password) are handled separately by
 * {@see ProfileUpdateRequest}; this request only governs public profile data.
 */
class ProfileSetupRequest extends FormRequest
{
    /**
     * Any authenticated user may edit their own profile. The route is already
     * behind the `auth` middleware, so authorisation here is simply that check.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Dating platforms are strictly 18+; enforce the legal minimum here
            // in addition to the unsigned column type in the database.
            'age' => ['required', 'integer', 'between:18,120'],
            'gender' => ['nullable', 'string', Rule::in(Profile::GENDERS)],
            'location' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Human-friendly validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'age.between' => 'You must be at least 18 to use this service.',
        ];
    }
}
