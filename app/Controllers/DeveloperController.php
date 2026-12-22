<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DefectModel;
use App\Models\UserModel;

class DeveloperController extends BaseController
{
    // Function to check if the user has the developer role
    private function checkDeveloperRole()
    {
       if(!session()->get('isLoggedIn') || session()->get('user_role') !== 'developer'){
            return redirect()->to('/login');
        }
        return null;
    }
    public function dashboard()
{
    if ($response = $this->checkDeveloperRole()) {
        return $response;
    }
    
    $defectModel = new DefectModel();
    $userModel = new UserModel();

    $data['users'] = session()->get('user_name');
    $data['users'] = $userModel->select('user_id, user_name')->findAll();
    $data['defects'] = $defectModel
        ->where('reported_by', session()->get('user_id'))
        ->orderBy('defect_id', 'DESC')
        ->findAll();

    return view('developer/dashboard', $data);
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

