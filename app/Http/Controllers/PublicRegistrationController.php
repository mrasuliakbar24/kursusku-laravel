<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PublicRegistrationController extends Controller
{
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->withCount('enrollments')
            ->get()
            ->filter(fn ($course) => $course->enrollments_count < $course->quota);

        return view('enrollments.public', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
        ]);

        $photoPath = null;

        try {
            DB::transaction(function () use ($validated, $request, &$photoPath) {
                $course = Course::whereKey($validated['course_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($course->status !== 'open') {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kursus ini tidak sedang dibuka.',
                    ]);
                }

                if ($course->enrollments()->count() >= $course->quota) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kuota kursus sudah penuh.',
                    ]);
                }

                $participant = Participant::where('email', $validated['email'])
                    ->first();

                if ($participant) {
                    $alreadyRegistered = Enrollment::where(
                        'participant_id',
                        $participant->id
                    )->where('course_id', $course->id)->exists();

                    if ($alreadyRegistered) {
                        throw ValidationException::withMessages([
                            'email' => 'Email ini sudah terdaftar pada kursus yang dipilih.',
                        ]);
                    }
                } else {
                    if ($request->hasFile('photo')) {
                        $photoPath = $request->file('photo')
                            ->store('participants', 'public');
                    }

                    $participant = Participant::create([
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'phone' => $validated['phone'] ?? null,
                        'photo' => $photoPath,
                    ]);
                }

                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'registered',
                ]);
            });
        } catch (\Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }

        return redirect()->route('public-registration.create')
            ->with('success', 'Pendaftaran berhasil! Data Anda telah tersimpan.');
    }
}
