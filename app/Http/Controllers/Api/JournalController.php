<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Journal;
use App\Models\Setting;
use App\Enum\StatusJournalEnum;
use App\Services\JournalService;
use App\Http\Requests\StoreJournalRequest;
use App\Http\Requests\UpdateJournalRequest;
use Illuminate\Http\JsonResponse;
use App\Contracts\Interfaces\JournalInterface;
use App\Contracts\Interfaces\MentorStudentInterface;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\JournalResource;

class JournalController extends Controller
{

    private JournalInterface $journal;
    private JournalService $service;
    private MentorStudentInterface $mentorStudent;

    public function __construct(JournalInterface $journal, JournalService $service,MentorStudentInterface $mentorStudent)
    {
        $this->journal = $journal;
        $this->service = $service;
        $this->mentorStudent = $mentorStudent;

    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $journals = $this->journal->get();
        return response()->json($journals);
    }

    public function store(StoreJournalRequest $request)
    {
        $currentDate = Carbon::now()->locale('id_ID')->setTimezone('Asia/Jakarta')->isoFormat('HH:mm:ss');
        $startTime   = Setting::getValue('journal_start_time', '15:30') . ':00';
        $endTime     = Setting::getValue('journal_end_time', '20:00') . ':00';

        if ($currentDate < $startTime) {
            $start = substr($startTime, 0, 5);
            return ResponseHelper::error(null, "Waktu pengumpulan jurnal dimulai jam {$start} WIB.");
        }

        if (now()->isWeekend()) {
            return ResponseHelper::error(null, "Hari Ini Libur");
        }

        $existingData = $this->journal->where('created_at', '>=', now()->startOfDay());
        if ($existingData) {
            return ResponseHelper::error(null, "Anda Telah Mengisi Jurnal Hari ini.");
        }

        $data = $this->service->store($request);
        if ($currentDate > $endTime) {
            $data['status'] = StatusJournalEnum::TERLAMBAT->value;
        }
        $this->journal->store($data);
        return ResponseHelper::success($data);
    }

    /**
     * @param UpdateJournalRequest $request
     * @param Journal $journal
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateJournalRequest $request, Journal $journal): JsonResponse
    {
        $data = $this->service->update($journal, $request);
        $this->journal->update($journal->id, $data);
        return ResponseHelper::success($data);
    }

    public function show($id)
    {
        $journal = $this->journal->show($id);

        if (!$journal) {
            return ResponseHelper::error("Journal not found", 404);
        }

        return ResponseHelper::success(new JournalResource($journal));
    }

    public function journal()
    {
        $mentorStudents = $this->mentorStudent->whereMentorStudent(auth()->user()->mentor->id);
        $journals = [];
        foreach ($mentorStudents as $mentorStudent) {
            $journals[] = $this->journal->whereStudent($mentorStudent->student_id);
        }
        $journalStudents = collect($journals)->flatten();
        return response()->json([
            'result' => $journalStudents
        ]);
    }
}
