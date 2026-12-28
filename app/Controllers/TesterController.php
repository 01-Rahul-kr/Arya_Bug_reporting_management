<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DefectAssignmentModel;
use App\Models\DefectModel;
use App\Models\UserModel;
use RuntimeException;

class TesterController extends BaseController
{
    // Function to check if the user has the tester role
     private function checkTesterRole()
    {
       if(!session()->get('isLoggedIn') || session()->get('user_role') !== 'tester'){
            return redirect()->to('/login');
        }

        return null;
    }

    private function findOwnedDefect(string $defectId): ?array
    {
        if (!ctype_digit($defectId) || (int) $defectId < 1) {
            return null;
        }

        return (new DefectModel())
            ->where('reported_by', session()->get('user_id'))
            ->find((int) $defectId);
    }

    private function canManageDefect(array $defect): bool
    {
        if (!in_array($defect['defect_status'], ['New', 'Reopened'], true)) {
            return false;
        }

        return (new DefectAssignmentModel())
            ->where('defect_id', $defect['defect_id'])
            ->first() === null;
    }

    private function storeScreenshotUpload(): string|false|null
    {
        $screenshot = $this->request->getFile('screenshot');
        if ($screenshot === null || $screenshot->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (!$this->validate([
            'screenshot' => 'is_image[screenshot]|max_size[screenshot,5120]|ext_in[screenshot,jpg,jpeg,png,gif,webp]',
        ])) {
            return false;
        }

        $extension = match ($screenshot->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => null,
        };
        if ($extension === null) {
            $this->validator->setError('screenshot', 'Upload a JPG, PNG, GIF, or WebP image.');

            return false;
        }

        $uploadDirectory = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'defects';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            throw new RuntimeException('Could not create the defect image upload directory.');
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
        $screenshot->move($uploadDirectory, $fileName);

        return 'uploads/defects/' . $fileName;
    }

    private function deleteScreenshotFile(?string $screenshotPath): void
    {
        $uploadPrefix = 'uploads/defects/';
        if ($screenshotPath === null || !str_starts_with($screenshotPath, $uploadPrefix)) {
            return;
        }

        $fileName = substr($screenshotPath, strlen($uploadPrefix));
        if ($fileName === '' || basename($fileName) !== $fileName) {
            return;
        }

        $filePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'defects' . DIRECTORY_SEPARATOR . $fileName;
        if (is_file($filePath) && !unlink($filePath)) {
            log_message('error', 'Could not delete defect screenshot: {path}', ['path' => $filePath]);
        }
    }

    public function dashboard()
    {
        if ($response = $this->checkTesterRole()) {
            return $response;
        }

        $defectCount = (new DefectModel())
            ->where('reported_by', session()->get('user_id'))
            ->countAllResults();

        return view('tester/dashboard', ['defectCount' => $defectCount]);
    }

    public function reports()
    {
        if ($response = $this->checkTesterRole()) {
            return $response;
        }

        $defects = (new DefectModel())
            ->where('reported_by', session()->get('user_id'))
            ->orderBy('defect_id', 'DESC')
            ->findAll();

        $assignmentsByDefect = [];
        $defectIds = array_column($defects, 'defect_id');
        if ($defectIds !== []) {
            $assignments = (new DefectAssignmentModel())
                ->whereIn('defect_id', $defectIds)
                ->findAll();
            foreach ($assignments as $assignment) {
                $assignmentsByDefect[$assignment['defect_id']] = $assignment;
            }
        }

        $developers = (new UserModel())
            ->select('user_id, user_name')
            ->where('user_role', 'developer')
            ->findAll();
        $developerNames = [];
        foreach ($developers as $developer) {
            $developerNames[$developer['user_id']] = $developer['user_name'];
        }

        return view('tester/reports', [
            'defects' => $defects,
            'assignmentsByDefect' => $assignmentsByDefect,
            'developerNames' => $developerNames,
        ]);
    }

    public function viewReport(string $defectId)
    {
        if ($response = $this->checkTesterRole()) {
            return $response;
        }

        $defect = $this->findOwnedDefect($defectId);
        if ($defect === null) {
            return redirect()->to('/tester/reports')->with('error', 'Bug report not found.');
        }

        $assignment = (new DefectAssignmentModel())
            ->where('defect_id', $defect['defect_id'])
            ->first();
        $assignedDeveloperId = $defect['defect_status'] === 'Resolved'
            ? ($defect['resolved_by'] ?? $assignment['developer_id'] ?? null)
            : ($assignment['developer_id'] ?? null);
        $assignedDeveloper = $assignedDeveloperId === null
            ? null
            : (new UserModel())->select('user_id, user_name')->find($assignedDeveloperId);
        $reporter = (new UserModel())
            ->select('user_id, user_name')
            ->find($defect['reported_by']);
        $assignedTo = $defect['defect_status'] === 'Closed'
            ? 'Unassigned'
            : ($assignedDeveloperId === null
                ? 'Not assigned yet'
                : ($assignedDeveloper['user_name'] ?? 'Developer unavailable'));

        return view('bugs/detail', [
            'defect' => $defect,
            'roleLabel' => 'Tester',
            'backUrl' => 'tester/reports',
            'backLabel' => 'Back to my reports',
            'reporterName' => $reporter['user_name'] ?? 'Unknown user',
            'assignedTo' => $assignedTo,
            'editUrl' => $this->canManageDefect($defect)
                ? 'tester/reports/' . $defect['defect_id'] . '/edit'
                : null,
        ]);
    }

    public function editReport(string $defectId)
    {
        if ($response = $this->checkTesterRole()) {
            return $response;
        }

        $defect = $this->findOwnedDefect($defectId);
        if ($defect === null) {
            return redirect()->to('/tester/reports')->with('error', 'Bug report not found.');
        }
        if (!$this->canManageDefect($defect)) {
            return redirect()->to('/tester/reports')->with('error', 'Only new or reopened, unassigned bug reports can be edited.');
        }

        return view('tester/edit-report', ['defect' => $defect]);
    }

    public function updateReport(string $defectId)
    {
        if ($response = $this->checkTesterRole()) {
            return $response;
        }

        $defect = $this->findOwnedDefect($defectId);
        if ($defect === null) {
            return redirect()->to('/tester/reports')->with('error', 'Bug report not found.');
        }
        if (!$this->canManageDefect($defect)) {
            return redirect()->to('/tester/reports')->with('error', 'Only new or reopened, unassigned bug reports can be edited.');
        }

        $rules = [
            'defect_title' => 'required|min_length[3]|max_length[100]',
            'defect_description' => 'required|min_length[10]',
            'severity' => 'required|in_list[blocker,critical,major,minor]',
            'priority' => 'required|in_list[low,medium,high]',
            'steps_to_reproduce' => 'permit_empty',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $screenshotPath = $this->storeScreenshotUpload();
        if ($screenshotPath === false) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'defect_title' => $this->request->getPost('defect_title'),
            'defect_description' => $this->request->getPost('defect_description'),
            'severity' => $this->request->getPost('severity'),
            'priority' => $this->request->getPost('priority'),
            'steps_to_reproduce' => $this->request->getPost('steps_to_reproduce'),
        ];
        if ($screenshotPath !== null) {
            $updateData['screenshot_path'] = $screenshotPath;
        }

        $defectModel = new DefectModel();
        if (!$defectModel->update((int) $defectId, $updateData)) {
            $this->deleteScreenshotFile($screenshotPath);

            throw new RuntimeException('Could not update the defect report.');
        }

        if ($screenshotPath !== null) {
            $this->deleteScreenshotFile($defect['screenshot_path'] ?? null);
        }

        return redirect()->to('/tester/reports')->with('success', 'Bug report updated successfully.');
    }

    public function deleteReport(string $defectId)
    {
        if ($response = $this->checkTesterRole()) {
            return $response;
        }

        $defect = $this->findOwnedDefect($defectId);
        if ($defect === null) {
            return redirect()->to('/tester/reports')->with('error', 'Bug report not found.');
        }
        if (!$this->canManageDefect($defect)) {
            return redirect()->to('/tester/reports')->with('error', 'Only new or reopened, unassigned bug reports can be deleted.');
        }

        if (!(new DefectModel())->delete((int) $defectId)) {
            throw new RuntimeException('Could not delete the defect report.');
        }

        $this->deleteScreenshotFile($defect['screenshot_path'] ?? null);

        return redirect()->to('/tester/reports')->with('success', 'Bug report deleted successfully.');
    }

    public function storeDefect()
    {
        if ($response = $this->checkTesterRole()) {
            return $response;
        }

        $rules = [
            'defect_title' => 'required|min_length[3]|max_length[100]',
            'defect_description' => 'required|min_length[10]',
            'severity' => 'required|in_list[blocker,critical,major,minor]',
            'priority' => 'required|in_list[low,medium,high]',
            'steps_to_reproduce' => 'permit_empty',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $screenshotPath = $this->storeScreenshotUpload();
        if ($screenshotPath === false) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $defectModel = new DefectModel();
        if (!$defectModel->save([
            'defect_title' => $this->request->getPost('defect_title'),
            'defect_description' => $this->request->getPost('defect_description'),
            'severity' => $this->request->getPost('severity'),
            'priority' => $this->request->getPost('priority'),
            'defect_status' => 'New',
            'steps_to_reproduce' => $this->request->getPost('steps_to_reproduce'),
            'reported_by' => session()->get('user_id'),
            'screenshot_path' => $screenshotPath,
        ])) {
            $this->deleteScreenshotFile($screenshotPath);

            throw new RuntimeException('Could not save the defect report.');
        }

        return redirect()->to('/tester/dashboard')->with('success', 'Defect reported successfully.');
    }
}