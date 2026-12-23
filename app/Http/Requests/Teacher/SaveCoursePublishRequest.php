<?php

namespace App\Http\Requests\Teacher;

use App\Services\TeacherScheduleDateService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveCoursePublishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'client_key' => 'required|string|max:120',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Terbit,Terjadwal,Draf',
            'release_mode' => 'required|in:schedule,custom',
            'schedule_session_index' => 'nullable|integer|min:0|max:5',
            'custom_available_from' => 'nullable|string|max:40',
            'selected_date' => 'nullable|date_format:Y-m-d',
            'classes' => 'nullable|array',
            'classes.*.code' => 'required|string|max:50',
            'classes.*.selected_date' => 'nullable|date_format:Y-m-d',
            'classes.*.start_time' => 'nullable|string|max:10',
            'classes.*.available_from' => 'nullable|string|max:40',
            'classes.*.schedule_label' => 'nullable|string|max:120',
            'total_siswa' => 'nullable|integer|min:0',
            'modul_count' => 'nullable|integer|min:0',
            'item_count' => 'nullable|integer|min:0',
            'modules' => 'nullable|array',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('status') === 'Draf') {
                return;
            }

            $teacherId = auth()->id();
            $classes = $this->input('classes', []);
            if (!$teacherId || !is_array($classes)) {
                return;
            }

            foreach ($classes as $idx => $cls) {
                $code = trim((string) ($cls['code'] ?? ''));
                if ($code === '') {
                    continue;
                }

                $selectedDate = $cls['selected_date'] ?? $this->input('selected_date');
                if (!$selectedDate && !empty($cls['available_from'])) {
                    $selectedDate = substr((string) $cls['available_from'], 0, 10);
                }

                if ($selectedDate) {
                    $matched = TeacherScheduleDateService::validateDateForTeacher(
                        $teacherId,
                        $code,
                        (string) $selectedDate,
                        $cls['start_time'] ?? null
                    );

                    if (!$matched) {
                        $validator->errors()->add(
                            "classes.{$idx}.selected_date",
                            "Tanggal {$selectedDate} tidak sesuai dengan jadwal mengajar Anda di kelas {$code}."
                        );
                    }
                }
            }
        });
    }
}
