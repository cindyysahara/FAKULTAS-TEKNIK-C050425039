<?php

namespace App\Http\Requests\Admin;

use App\Models\LabSchedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateLabScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'laboratory_id' => ['required', 'integer', 'exists:laboratories,id'],
            'activity' => ['required', 'string', 'max:150'],
            'borrower' => ['required', 'string', 'max:150'],
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'status' => ['required', 'string', Rule::in([
                LabSchedule::STATUS_TERJADWAL,
                LabSchedule::STATUS_SELESAI,
                LabSchedule::STATUS_BATAL,
            ])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'laboratory_id.required' => 'Laboratorium wajib dipilih.',
            'laboratory_id.exists' => 'Laboratorium tidak valid.',
            'activity.required' => 'Nama kegiatan wajib diisi.',
            'activity.max' => 'Nama kegiatan maksimal 150 karakter.',
            'borrower.required' => 'Nama peminjam wajib diisi.',
            'borrower.max' => 'Nama peminjam maksimal 150 karakter.',
            'date.required' => 'Tanggal wajib diisi.',
            'date.date_format' => 'Format tanggal tidak valid.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'start_time.date_format' => 'Format waktu mulai tidak valid.',
            'end_time.required' => 'Waktu selesai wajib diisi.',
            'end_time.date_format' => 'Format waktu selesai tidak valid.',
            'end_time.after' => 'Waktu selesai harus setelah waktu mulai.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status jadwal tidak valid.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $status = (string) $this->input('status');
                if ($status === LabSchedule::STATUS_BATAL) {
                    return;
                }

                $schedule = $this->route('lab_schedule');
                $scheduleId = is_object($schedule) ? $schedule->getKey() : $schedule;

                $startTime = $this->input('start_time').':00';
                $endTime = $this->input('end_time').':00';

                $conflictExists = LabSchedule::query()
                    ->where('laboratory_id', $this->integer('laboratory_id'))
                    ->whereDate('date', (string) $this->input('date'))
                    ->where('status', '!=', LabSchedule::STATUS_BATAL)
                    ->whereTime('start_time', '<', $endTime)
                    ->whereTime('end_time', '>', $startTime)
                    ->when($scheduleId, fn ($query) => $query->whereKeyNot($scheduleId))
                    ->exists();

                if ($conflictExists) {
                    $validator->errors()->add('start_time', 'Jadwal bentrok dengan peminjaman lain pada laboratorium dan tanggal yang sama.');
                }
            },
        ];
    }
}
