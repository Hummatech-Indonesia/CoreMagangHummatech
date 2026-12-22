<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\AttendanceInterface;
use App\Contracts\Interfaces\PermissionInterface;
use App\Contracts\Interfaces\StudentInterface;
use App\Enum\StatusApprovalPermissionEnum;
use App\Http\Requests\AdminCreatePermissionRequest;
use App\Http\Requests\PermissionRequest;
use App\Http\Requests\StatusApprovalRequest;
use App\Http\Requests\UpdatePermissionRequest;
use App\Enum\TypeEnum;
use App\Models\Attendance;
use App\Models\Permission;
use App\Services\PermissionService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    private PermissionInterface $permission;
    private AttendanceInterface $attendance;
    private PermissionService $service;
    private StudentInterface $student;
    public function __construct(PermissionInterface $permissionInterface, PermissionService $permissionService, AttendanceInterface $attendanceInterface, StudentInterface $student)
    {
        $this->attendance = $attendanceInterface;
        $this->service = $permissionService;
        $this->permission = $permissionInterface;
        $this->student = $student;
    }

    /**
     * index
     *
     * @param  mixed $request
     * @return View
     */
    public function index(Request $request)
    {
        $students = $this->student->get($request);
        $permissions = $this->permission->search($request)->paginate(10);
        $perPagePanding = 10;
        $perPageAgree = 10;
        $perPageReject = 10;


        $pandingPermissions = $this->permission->getByStatus('pending', $request)->paginate($perPagePanding, ['*'], 'panding_page');
        $agreePermissions = $this->permission->getByStatus('agree', $request)->paginate($perPageAgree, ['*'], 'agree_page');
        $rejectPermissions = $this->permission->getByStatus('reject', $request)->paginate($perPageReject, ['*'], 'reject_page');

        return view('admin.page.approval.permision', compact('pandingPermissions', 'agreePermissions', 'rejectPermissions', 'students'));
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return RedirectResponse
     */
    public function store(PermissionRequest $request): RedirectResponse
    {
        $data = $this->service->store($request);
        $data['student_id'] = auth()->user()->student->id;
        $this->permission->store($data);
        return redirect()->back()->with('success', 'Berhasil menyimpan');
    }

    /**
     * adminStore — admin creates permission on behalf of a student, auto-approved.
     */
    public function adminStore(AdminCreatePermissionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')->store(TypeEnum::PERMISSION->value, 'public');
        }

        $data['status_approval'] = StatusApprovalPermissionEnum::AGREE->value;

        $permission = $this->permission->store($data);

        $start = Carbon::parse($permission->start);
        $end   = Carbon::parse($permission->end);

        while ($start <= $end) {
            if (!$this->attendance->checkAttendanceToday(['student_id' => $permission->student_id, 'created_at' => $start])) {
                $this->attendance->store([
                    'student_id' => $permission->student_id,
                    'status'     => $permission->status,
                    'created_at' => $start->copy(),
                ]);
            }
            $start->addDay();
        }

        return redirect()->back()->with('success', 'Berhasil membuat izin untuk siswa');
    }

    /**
     * updateApproval
     *
     * @param  mixed $permission
     * @param  mixed $request
     * @return RedirectResponse
     */
    public function updateApproval(Permission $permission, UpdatePermissionRequest $request): RedirectResponse
    {
        switch ($request->status_approval) {
            case StatusApprovalPermissionEnum::AGREE->value:

                $izinDari = Carbon::parse($permission->start);
                $izinSampai = Carbon::parse($permission->end);
                $tanggalMulai = $izinDari;
                $tanggalBerakhir = $izinSampai;
                $today = now();

                while ($tanggalMulai <= $tanggalBerakhir) {

                    $exsits = $this->attendance->checkAttendanceToday(['student_id' => $permission->student_id, 'created_at' => $tanggalMulai]);
                    if (!$exsits) {
                        $this->attendance->store([
                            'student_id' => $permission->student_id,
                            'status' => $permission->status,
                            'created_at' => $tanggalMulai,
                        ]);
                    }
                    $tanggalMulai->addDay();
                    $today->addDay();
                }

                $this->permission->update($permission->id, [
                    'status_approval' => StatusApprovalPermissionEnum::AGREE->value,
                ]);

                break;
            case StatusApprovalPermissionEnum::REJECT->value:
                $this->permission->update($permission->id, [
                    'status_approval' => StatusApprovalPermissionEnum::REJECT->value,
                ]);
                break;
        }
        return redirect()->back()->with('success', 'Berhasil menyimpan');
    }



    public function updateApprovalReject(Permission $permission, UpdatePermissionRequest $request): RedirectResponse
    {
        try {
            if ($request->status_approval == StatusApprovalPermissionEnum::REJECT->value) {

                $izinDari = Carbon::parse($permission->start);
                $izinSampai = Carbon::parse($permission->end);

                while ($izinDari <= $izinSampai) {
                    if ($this->attendance->checkAttendanceToday(['student_id' => $permission->student_id, 'created_at' => $izinDari])) {
                        $this->attendance->delete($permission->student_id, $izinDari);
                    }
                    $izinDari->addDay();
                }

                $this->permission->update($permission->id, ['status_approval' => $request->status_approval]);

                return redirect()->back()->with('success', 'Berhasil menolak izin');
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal menolak izin: ' . $th->getMessage());
        }
    }


    public function destroy(Permission $permission)
    {
        try {
            $izinDari = Carbon::parse($permission->start);
            $izinSampai = Carbon::parse($permission->end);

            while ($izinDari <= $izinSampai) {
                if ($this->attendance->checkAttendanceToday(['student_id' => $permission->student_id, 'created_at' => $izinDari])) {
                    $this->attendance->delete($permission->student_id, $izinDari);
                }
                $izinDari->addDay();
            }
            $this->permission->delete($permission->id);

            return redirect()->back()->with('success', 'Berhasil menghapus izin');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal menghapus izin: ' . $th->getMessage());
        }
    }
}
