<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Exam;
use App\Models\UserExam;
use App\Models\SystemEvent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ExamPlayer extends Component
{
    use WithFileUploads;

    public $exam;
    public $submission_link;
    public $submission_file;
    public $isSubmitted = false;

    public function mount(Exam $exam)
    {
        $this->exam = $exam;
        
        // Check if already submitted
        $existing = UserExam::where('user_id', Auth::id())
            ->where('exam_id', $exam->id)
            ->first();
            
        if ($existing) {
            $this->isSubmitted = true;
        }
    }

    public function submitProject()
    {
        $this->validate([
            'submission_link' => 'nullable|url',
            'submission_file' => 'nullable|mimes:pdf,zip,jpg,png,mp4,mov|max:10240', // max 10MB, added video support
        ]);

        if (!$this->submission_link && !$this->submission_file) {
            $this->addError('submission_link', 'Anda harus menyertakan link proyek atau mengunggah berkas hasil kerja.');
            return;
        }

        $filePath = null;
        if ($this->submission_file) {
            $filePath = $this->submission_file->store('exam-submissions', 'public');
        }

        UserExam::create([
            'user_id' => Auth::id(),
            'exam_id' => $this->exam->id,
            'submission_link' => $this->submission_link,
            'submission_file' => $filePath,
            'score' => 0, // Pending review
            'status' => 'failed', // Default until reviewed
            'completed_at' => now(),
        ]);

        // Create System Event for Admin Notification
        SystemEvent::create([
            'type' => 'exam_submission',
            'description' => 'Talent ' . Auth::user()->name . ' mengirimkan hasil ujian: ' . $this->exam->title,
            'metadata' => [
                'user_id' => Auth::id(),
                'exam_id' => $this->exam->id,
            ]
        ]);

        $this->isSubmitted = true;
        session()->flash('success', 'Hasil proyek berhasil dikirim! Admin akan segera meninjau pekerjaan Anda.');
    }

    public function render()
    {
        return view('livewire.exam-player');
    }
}
