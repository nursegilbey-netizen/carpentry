<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\PortfolioAsset;
use App\Models\Service;
use App\Support\Planner;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreLeadRequest extends FormRequest
{
    public const BUDGETS = ['under_3k' => 'Under $3,000', '3k_7k' => '$3,000–7,000', '7k_15k' => '$7,000–15,000', '15k_plus' => '$15,000+', 'unsure' => 'Not sure yet'];
    public const TIMINGS = ['asap' => 'As soon as possible', '1_3_months' => 'In 1–3 months', '3_6_months' => 'In 3–6 months', 'flexible' => 'Flexible / just planning'];
    public const CHANNELS = ['email' => 'Email', 'phone' => 'Phone call', 'text' => 'Text message'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'zip' => trim((string) $this->input('zip')),
            'phone' => preg_replace('/[^\d+]/', '', (string) $this->input('phone')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $u = config('gilbey.upload');

        return [
            'service_id' => ['nullable', Rule::exists('services', 'id')->where('published', true)],
            'zip' => ['required', 'regex:/^\d{5}$/'],
            'city' => ['nullable', 'string', 'max:80'],
            'description' => ['required', 'string', 'min:20', 'max:4000'],
            'dimensions' => ['nullable', 'string', 'max:500'],
            'desired_finish' => ['nullable', 'string', 'max:120'],
            'existing_conditions' => ['nullable', 'string', 'max:500'],
            'budget_band' => ['nullable', Rule::in(array_keys(self::BUDGETS))],
            'timing' => ['nullable', Rule::in(array_keys(self::TIMINGS))],
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable'],
            'measure_unsure' => ['nullable', 'boolean'],
            'width_ft' => ['nullable', 'numeric', 'min:0', 'max:60'],
            'width_in' => ['nullable', 'numeric', 'min:0', 'max:11.99'],
            'height_ft' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'height_in' => ['nullable', 'numeric', 'min:0', 'max:11.99'],
            'liked_asset_ids' => ['nullable', 'array', 'max:24'],
            'liked_asset_ids.*' => ['integer', Rule::exists('portfolio_assets', 'id')],
            'photo_notes' => ['nullable', 'array', 'max:'.$u['max_files']],
            'photo_notes.*' => ['nullable', 'string', 'max:500'],
            'photo_marked' => ['nullable', 'array'],
            'photo_marked.*' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:'.$u['max_files']],
            'photos.*' => ['file', 'image', 'mimes:'.implode(',', $u['mimes']), 'max:'.$u['max_kb'], 'dimensions:max_width=12000,max_height=12000'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'regex:/^\+?1?\d{10}$/'],
            'preferred_channel' => ['required', Rule::in(array_keys(self::CHANNELS))],
            'transactional_consent' => ['accepted'],
            'marketing_consent' => ['nullable', 'boolean'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            $slug = Service::find($this->input('service_id'))?->slug;
            foreach (Planner::invalidKeys($slug, (array) $this->input('answers', [])) as $key) {
                $v->errors()->add("answers.{$key}", 'Please choose one of the listed options.');
            }
            // Liked photos must belong to a public portfolio project.
            $ids = array_filter((array) $this->input('liked_asset_ids', []), 'is_numeric');
            if ($ids) {
                $public = PortfolioAsset::whereIn('id', $ids)->whereHas('project', fn ($q) => $q->public())->count();
                if ($public !== count(array_unique($ids))) {
                    $v->errors()->add('liked_asset_ids', 'One of the chosen photos is not available.');
                }
            }
        }];
    }

    /** Measurements in inches, or null when nothing was given. */
    public function measurements(): ?array
    {
        if ($this->boolean('measure_unsure')) {
            return ['unsure' => true];
        }
        $total = fn ($ft, $in) => ($ft === null && $in === null) ? null : round(((float) $ft) * 12 + (float) $in, 1);
        $m = array_filter([
            'width_in' => $total($this->input('width_ft'), $this->input('width_in')),
            'height_in' => $total($this->input('height_ft'), $this->input('height_in')),
        ], fn ($v) => $v !== null && $v > 0);

        return $m ?: null;
    }

    public function messages(): array
    {
        return [
            'zip.regex' => 'Please enter a 5-digit ZIP code.',
            'description.min' => 'A sentence or two helps a lot. Please add a little more detail.',
            'phone.regex' => 'Please enter a 10-digit US phone number.',
            'photos.max' => 'Please attach :max photos or fewer.',
            'photos.*.mimes' => 'Photos must be JPG, PNG or WebP.',
            'photos.*.max' => 'Each photo must be under 10 MB.',
            'photos.*.image' => 'One of the files is not a valid image.',
            'transactional_consent.accepted' => 'Please confirm we may contact you about this inquiry.',
            'website.prohibited' => 'Something went wrong. Please try again.',
        ];
    }

    public function attributes(): array
    {
        return ['preferred_channel' => 'contact preference'];
    }
}
