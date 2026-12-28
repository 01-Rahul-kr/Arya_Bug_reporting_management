<?php

namespace App\Controllers;

use App\Models\DefectAssignmentModel;
use App\Models\DefectModel;
use App\Models\UserModel;

class DeveloperController extends BaseController
{
    private function checkDeveloperRole()
    {
        if (!session()->get('isLoggedIn') || session()->get('user_role') !== 'developer') {
            return redirect()->to('/login');
        }

        return null;
    }

    public function dashboard()
    {
        if ($response = $this->checkDeveloperRole()) {
            return $response;
        }

        $assignments = (new DefectAssignmentModel())->where('developer_id', session()->get('user_id'))->findAll();
        $defectIds = array_column($assignments, 'defect_id');
        $defects = [];

        if ($defectIds !== []) {
            $defects = (new DefectModel())
                ->whereIn('defect_id', $defectIds)
                ->orderBy('defect_id', 'DESC')
                ->findAll();
        }

        return view('developer/dashboard', [
            'defects' => $defects,
            'assignmentsByDefect' => array_column($assignments, null, 'defect_id'),
            'assignedTo' => session()->get('user_name'),
        ]);
    }

    public function viewDefect(string $defectId)
    {
        if ($response = $this->checkDeveloperRole()) {
            return $response;
        }

        if (!ctype_digit($defectId) || (int) $defectId < 1) {
            return redirect()->to('/developer/dashboard')->with('error', 'Bug report not found.');
        }

        $assignment = (new DefectAssignmentModel())
            ->where('defect_id', (int) $defectId)
            ->where('developer_id', session()->get('user_id'))
            ->first();
        if ($assignment === null) {
            return redirect()->to('/developer/dashboard')->with('error', 'Bug report not found or not assigned to you.');
        }

        $defect = (new DefectModel())->find((int) $defectId);
        if ($defect === null) {
            return redirect()->to('/developer/dashboard')->with('error', 'Bug report not found.');
        }

        $reporter = (new UserModel())
            ->select('user_id, user_name')
            ->find($defect['reported_by']);

        return view('bugs/detail', [
            'defect' => $defect,
            'roleLabel' => 'Developer',
            'backUrl' => 'developer/dashboard',
            'backLabel' => 'Back to dashboard',
            'reporterName' => $reporter['user_name'] ?? 'Unknown user',
            'assignedTo' => session()->get('user_name') ?? 'Developer',
            'editUrl' => null,
        ]);
    }

    public function updateDefectStatus()
    {
        if ($response = $this->checkDeveloperRole()) {
            return $response;
        }

        $defectId = $this->request->getPost('defect_id');
        $status = $this->request->getPost('defect_status');
        $statusMessage = $this->request->getPost('status_message') ?? '';
        if (
            !is_string($defectId)
            || !ctype_digit($defectId)
            || !is_string($status)
            || !is_string($statusMessage)
            || !in_array($status, ['In Progress', 'Resolved'], true)
        ) {
            return redirect()->back()->with('error', 'Invalid ticket update.');
        }
        if (!$this->validate(['status_message' => 'permit_empty|max_length[2000]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $assignment = (new DefectAssignmentModel())
            ->where('defect_id', (int) $defectId)
            ->where('developer_id', session()->get('user_id'))
            ->first();
        if ($assignment === null) {
            return redirect()->back()->with('error', 'This bug is not assigned to you.');
        }

        $defectModel = new DefectModel();
        $defect = $defectModel->find((int) $defectId);
        if ($defect === null) {
            return redirect()->back()->with('error', 'Bug not found.');
        }
        if (in_array($defect['defect_status'], ['Resolved', 'Fixed', 'Closed'], true)) {
            return redirect()->back()->with('error', 'This Bug is already resolved and its status is locked.');
        }

        if (!$defectModel->update((int) $defectId, [
            'defect_status' => $status,
            'resolved_by' => $status === 'Resolved' ? (int) session()->get('user_id') : null,
            'status_message' => trim($statusMessage) === '' ? null : trim($statusMessage),
        ])) {
            return redirect()->back()->with('error', 'Could not update the defect status.');
        }

        return redirect()->to('/developer/dashboard')->with('success', 'Bug status updated.');
    }
}
