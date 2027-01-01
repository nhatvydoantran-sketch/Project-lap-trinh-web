<?php

namespace Modules\CRM\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access CRM')
            && $this->user()->can('crm.activities.view')
            && $this->user()->can('crm.activities.create');
    }

    public function rules(): array
    {
        return [
            'opportunity_id' => ['required', 'integer', 'min:1'],
            'type' => ['required', Rule::in(['call', 'meeting', 'email', 'other'])],
            'objective' => ['required', 'string', 'max:2000'],
            'start_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'due_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:start_at'],
            'private_note' => ['nullable', 'string', 'max:4000'],
            'request_id' => ['required', 'uuid'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Vui lòng nhập đầy đủ thông tin bắt buộc.',
            'due_at.after' => 'Giờ kết thúc phải sau giờ bắt đầu.',
            'start_at.date_format' => 'Giờ bắt đầu không hợp lệ.',
            'due_at.date_format' => 'Giờ kết thúc không hợp lệ.',
            'type.in' => 'Loại hoạt động không hợp lệ.',
        ];
    }
}
