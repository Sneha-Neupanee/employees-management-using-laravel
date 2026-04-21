<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeaveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'leave_type' => ['required', 'string', 'max:40', Rule::in(['casual', 'sick', 'work_from_home', 'unpaid', 'other'])],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $employeeId = \App\Models\Employee::query()->where('user_id', $this->user()->id)->value('id');
            if (! $employeeId) {
                return;
            }

            $from = $this->date('from_date');
            $to = $this->date('to_date');
            if (! $from || ! $to) {
                return;
            }

            $overlap = \App\Models\Leave::query()
                ->where('employee_id', $employeeId)
                ->whereIn('status', ['pending', 'approved'])
                ->where(function ($q) use ($from, $to) {
                    $q->whereBetween('from_date', [$from->toDateString(), $to->toDateString()])
                        ->orWhereBetween('to_date', [$from->toDateString(), $to->toDateString()])
                        ->orWhere(function ($q2) use ($from, $to) {
                            $q2->where('from_date', '<=', $from->toDateString())
                                ->where('to_date', '>=', $to->toDateString());
                        });
                })
                ->exists();

            if ($overlap) {
                $validator->errors()->add('from_date', 'You already have a leave request for this date range.');
            }
        });
    }
}
