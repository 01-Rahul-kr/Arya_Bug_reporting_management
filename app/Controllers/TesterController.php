<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DefectModel;
use App\Models\UserModel;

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
    public function dashboard()
{
    if ($response = $this->checkTesterRole()) {
        return $response;
    }

    $defectModel = new DefectModel();
    $userModel = new UserModel();

    $data['user'] = session()->get('user_name');
    $data['users'] = $userModel->select('user_id, user_name')->findAll();
    $data['defects'] = $    defectModel
        ->where('reported_by', session()->get('user_id'))
        ->orderBy('defect_id', 'DESC')
        ->findAll();

    return view('tester/dashboard', $data);
}
       //function to create a new defect
        public function createDefect()
        {
            if($response = $this->checkTesterRole()){
                return $response;
            }
            return view('tester/create_defect');
        }
        //function to store a new defect in the database
        public function storeDefect()
        {
            if($response = $this->checkTesterRole()){
                return $response; 
            }
            $rules = [
                'defect_title' => 'required|min_length[3]|max_length[100]',
                'defect_description' => 'required|min_length[10]',
                'severity' => 'required|in_list[blocker,critical,major,minor]',
                'priority' => 'required|in_list[low,medium,high]',
                'defect_status' => 'required|in_list[New,Closed,Reopened]',
                'steps_to_reproduce' => 'permit_empty',
                'reported_by' => 'required|integer',
            ];
            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            $defectModel = new DefectModel();
            $defectModel->save([
                'defect_title' => $this->request->getPost('defect_title'),
                'defect_description' => $this->request->getPost('defect_description'),
                'severity' => $this->request->getPost('severity'),
                'priority' => $this->request->getPost('priority'),
                'defect_status' => 'New',
                'steps_to_reproduce' => $this->request->getPost('steps_to_reproduce'),
                'reported_by' => session()->get('user_id'),
                'reported_at' => date('Y-m-d H:i:s'),
            ]);
            return redirect()->to('/tester/dashboard')->with('success', 'Defect reported successfully.');
        }
    
       public function updateDefectStatus()
        {
            if($response = $this->checkTesterRole()){
                
            
            $defect_id = $this->request->getPost('defect_id');
            $status = $this->request->getPost('defect_status');
            $defectModel = new DefectModel();
            $defectModel->update($defect_id, ['defect_status' => $status]);
            return redirect()->back()->with('success', 'Defect status updated successfully.');
            }
        }

    
}