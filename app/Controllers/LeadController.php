<?php

namespace App\Controllers;

use App\Models\DefectAssignmentModel;
use App\Models\DefectModel;
use App\Models\UserModel;

class LeadController extends BaseController
{
    private function checkLeadRole()
    {
        if (!session()->get('isLoggedIn') || session()->get('user_role') !== 'lead') {
            return redirect()->to('/login');
        }

        return null;
    }

    public function dashboard()
    {
        if ($response = $this->checkLeadRole()) {
            return $response;
        }

        $defects = (new DefectModel())
            ->orderBy('defect_id', 'DESC')
            ->findAll();
        $users = (new UserModel())
            ->select('user_id, user_name, user_role')
            ->findAll();
        $assignments = (new DefectAssignmentModel())->findAll();

        return view('lead/dashboard', [
            'defects' => $defects,
            'developers' => array_values(array_filter(
                $users,
                static fn (array $user): bool => $user['user_role'] === 'developer'
            )),
            'usersById' => array_column($users, null, 'user_id'),
            'assignmentsByDefect' => array_column($assignments, null, 'defect_id'),
        ]);
    }

    public function viewDefect(string $defectId)
    {
        if ($response = $this->checkLeadRole()) {
            return $response;
        }

        if (!ctype_digit($defectId) || (int) $defectId < 1) {
            return redirect()->to('/lead/dashboard')->with('error', 'Bug report not found.');
        }

        $defect = (new DefectModel())->find((int) $defectId);
        if ($defect === null) {
            return redirect()->to('/lead/dashboard')->with('error', 'Bug report not found.');
        }

        $assignment = (new DefectAssignmentModel())
            ->where('defect_id', (int) $defectId)
            ->first();
        $assignedDeveloperId = $defect['defect_status'] === 'Resolved'
            ? ($defect['resolved_by'] ?? $assignment['developer_id'] ?? null)
            : ($assignment['developer_id'] ?? null);
        $reporter = (new UserModel())
            ->select('user_id, user_name')
            ->find($defect['reported_by']);
        $assignedDeveloper = $assignedDeveloperId === null
            ? null
            : (new UserModel())->select('user_id, user_name')->find($assignedDeveloperId);
        $assignedTo = $defect['defect_status'] === 'Closed'
            ? 'Unassigned'
            : ($assignedDeveloperId === null
                ? 'Not assigned yet'
                : ($assignedDeveloper['user_name'] ?? 'Developer unavailable'));

        return view('bugs/detail', [
            'defect' => $defect,
            'roleLabel' => 'Team Lead',
            'backUrl' => 'lead/dashboard',
            'backLabel' => 'Back to dashboard',
            'reporterName' => $reporter['user_name'] ?? 'Unknown user',
            'assignedTo' => $assignedTo,
            'editUrl' => null,
        ]);
    }

    public function assignDefect()
    {
        if ($response = $this->checkLeadRole()) {
            return $response;
        }

        $defectId = $this->request->getPost('defect_id');
        $developerId = $this->request->getPost('developer_id');
        if (
            !is_string($defectId)
            || !ctype_digit($defectId)
            || !is_string($developerId)
            || !ctype_digit($developerId)
            || (int) $defectId < 1
            || (int) $developerId < 1
        ) {
            return redirect()->back()->with('error', 'Select a valid bug and developer.');
        }

        $defectModel = new DefectModel();
        $defect = $defectModel->find((int) $defectId);
        if ($defect === null) {
            return redirect()->back()->with('error', 'bug not found.');
        }
        if (in_array($defect['defect_status'], ['Resolved', 'Fixed', 'Closed'], true)) {
            return redirect()->back()->with('error', 'Resolved bug cannot be assigned or reassigned.');
        }

        $developer = (new UserModel())
            ->where('user_id', (int) $developerId)
            ->where('user_role', 'developer')
            ->first();
        if ($developer === null) {
            return redirect()->back()->with('error', 'Selected user is not an active developer.');
        }

        $assignmentModel = new DefectAssignmentModel();
        $existingAssignment = $assignmentModel
            ->where('defect_id', (int) $defectId)
            ->first();

        $db = db_connect();
        $db->transBegin();
        $assignmentData = [
            'defect_id' => (int) $defectId,
            'developer_id' => (int) $developerId,
            'assigned_by' => (int) session()->get('user_id'),
            'assigned_at' => date('Y-m-d H:i:s'),
        ];
        $assignmentSaved = $existingAssignment === null
            ? $assignmentModel->save($assignmentData)
            : $assignmentModel->update($existingAssignment['assignment_id'], $assignmentData);

        $statusUpdated = $assignmentSaved
            && $defectModel->update((int) $defectId, [
                'defect_status' => 'Assigned',
                'resolved_by' => null,
            ]);

        if (!$statusUpdated || !$db->transStatus()) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Could not assign the bug. Please try again.');
        }

        if (!$db->transCommit()) {
            $db->transRollback();

            return redirect()->back()->with('error', 'bug assignment could not be committed.');
        }

        return redirect()->to('/lead/dashboard')->with('success', 'bug assigned successfully.');
    }

    public function reopenDefect()
    {
        if ($response = $this->checkLeadRole()) {
            return $response;
        }

        $defectId = $this->request->getPost('defect_id');
        if (!is_string($defectId) || !ctype_digit($defectId) || (int) $defectId < 1) {
            return redirect()->back()->with('error', 'Select a valid bug to reopen.');
        }

        $defectModel = new DefectModel();
        $defect = $defectModel->find((int) $defectId);
        if ($defect === null) {
            return redirect()->back()->with('error', 'bug not found.');
        }
        if (!in_array($defect['defect_status'], ['Resolved', 'Fixed', 'Closed'], true)) {
            return redirect()->back()->with('error', 'Only resolved bugs can be reopened.');
        }

        if (!$defectModel->update((int) $defectId, [
            'defect_status' => 'Reopened',
            'resolved_by' => null,
            'status_message' => 'bug reopened by team lead for reassignment.',
        ])) {
            return redirect()->back()->with('error', 'Could not reopen the ticket.');
        }

        return redirect()->to('/lead/dashboard')->with('success', 'bug reopened. You can now reassign it.');
    }

    public function closeDefect()
    {
        if ($response = $this->checkLeadRole()) {
            return $response;
        }

        $defectId = $this->request->getPost('defect_id');
        if (!is_string($defectId) || !ctype_digit($defectId) || (int) $defectId < 1) {
            return redirect()->back()->with('error', 'Select a valid bug to close.');
        }

        $defectModel = new DefectModel();
        $defect = $defectModel->find((int) $defectId);
        if ($defect === null) {
            return redirect()->back()->with('error', 'Bug not found.');
        }
        if ($defect['defect_status'] === 'Closed') {
            return redirect()->back()->with('error', 'This Bug is already closed.');
        }

        $assignmentModel = new DefectAssignmentModel();
        $assignment = $assignmentModel
            ->where('defect_id', (int) $defectId)
            ->first();

        $db = db_connect();
        $db->transBegin();
        $assignmentRemoved = $assignment === null
            || $assignmentModel->delete($assignment['assignment_id']);
        $ticketClosed = $assignmentRemoved
            && $defectModel->update((int) $defectId, [
                'defect_status' => 'Closed',
                'resolved_by' => null,
                'status_message' => 'Ticket closed by team lead.',
            ]);

        if (!$ticketClosed || !$db->transStatus()) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Could not close the Bug. Please try again.');
        }

        if (!$db->transCommit()) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Bug closure could not be committed.');
        }

        return redirect()->to('/lead/dashboard')->with('success', 'Bug closed and unassigned.');
    }
}
