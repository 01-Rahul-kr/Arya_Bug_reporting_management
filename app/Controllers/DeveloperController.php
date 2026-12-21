<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DeveloperController extends BaseController
{
    // Function to check if the user has the developer role
    private function checkDeveloperRole()
    {
       if(!session()->has('user_role') || session()->get('user_role') !== 'developer'){
            return redirect()->to('/login')->with('error', 'Access denied. You must be a developer to access this page.');
        }
        return view('developer/dashboard');
    }
    //function to update the status of a defect
     public function updateDefectStatus()
        {
            //change the status of the defect to "In Progress" or "Resolved" based on the developer's action
            if($response= $this->checkDeveloperRole()){
            $defect_id = $this->request->getPost('defect_id');
            $status = $this->request->getPost('defect_status');
            $defectModel = new DefectModel();
            $defectModel->update($defect_id, ['defect_status' => $status]);
            return redirect()->back()->with('success', 'Defect status updated successfully.');
            }
        }

}

