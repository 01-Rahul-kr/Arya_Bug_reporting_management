<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class TesterController extends BaseController
{
    // Function to check if the user has the tester role
     private function checkTesterRole()
    {
       if(!session()->has('user_role') || session()->get('user_role') !== 'tester'){
            return redirect()->to('/login')->with('error', 'Access denied. You must be a tester to access this page.');
        }
        return view('tester/dashboard');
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
                'defect_severity' => 'required|in_list[low,medium,high]',
            ];
            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            $defectModel = new DefectModel();
            $defectModel->save([
                'defect_title' => $this->request->getPost('defect_title'),
                'defect_description' => $this->request->getPost('defect_description'),
                'defect_severity' => $this->request->getPost('defect_severity'),
                'defect_priority' => $this->request->getPost('defect_priority'),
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