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
            return redirect()->back()->with('error', 'Select a valid ticket and developer.');
        }

        $defectModel = new DefectModel();
        $defect = $defectModel->find((int) $defectId);
        if ($defect === null) {
            return redirect()->back()->with('error', 'Ticket not found.');
        }
        if (in_array($defect['defect_status'], ['Resolved', 'Fixed', 'Closed'], true)) {
            return redirect()->back()->with('error', 'Resolved tickets cannot be assigned or reassigned.');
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

            return redirect()->back()->with('error', 'Could not assign the ticket. Please try again.');
        }

        if (!$db->transCommit()) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Ticket assignment could not be committed.');
        }

        return redirect()->to('/lead/dashboard')->with('success', 'Ticket assigned successfully.');
    }

    public function reopenDefect()
    {
        if ($response = $this->checkLeadRole()) {
            return $response;
        }

        $defectId = $this->request->getPost('defect_id');
        if (!is_string($defectId) || !ctype_digit($defectId) || (int) $defectId < 1) {
            return redirect()->back()->with('error', 'Select a valid ticket to reopen.');
        }

        $defectModel = new DefectModel();
        $defect = $defectModel->find((int) $defectId);
        if ($defect === null) {
            return redirect()->back()->with('error', 'Ticket not found.');
        }
        if (!in_array($defect['defect_status'], ['Resolved', 'Fixed', 'Closed'], true)) {
            return redirect()->back()->with('error', 'Only resolved tickets can be reopened.');
        }

        if (!$defectModel->update((int) $defectId, [
            'defect_status' => 'Reopened',
            'resolved_by' => null,
            'status_message' => 'Ticket reopened by team lead for reassignment.',
        ])) {
            return redirect()->back()->with('error', 'Could not reopen the ticket.');
        }

        return redirect()->to('/lead/dashboard')->with('success', 'Ticket reopened. You can now reassign it.');
    }

    public function closeDefect()
    {
        if ($response = $this->checkLeadRole()) {
            return $response;
        }

        $defectId = $this->request->getPost('defect_id');
        if (!is_string($defectId) || !ctype_digit($defectId) || (int) $defectId < 1) {
            return redirect()->back()->with('error', 'Select a valid ticket to close.');
        }

        $defectModel = new DefectModel();
        $defect = $defectModel->find((int) $defectId);
        if ($defect === null) {
            return redirect()->back()->with('error', 'Ticket not found.');
        }
        if ($defect['defect_status'] === 'Closed') {
            return redirect()->back()->with('error', 'This ticket is already closed.');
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

            return redirect()->back()->with('error', 'Could not close the ticket. Please try again.');
        }

        if (!$db->transCommit()) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Ticket closure could not be committed.');
        }

        return redirect()->to('/lead/dashboard')->with('success', 'Ticket closed and unassigned.');
    }
}
