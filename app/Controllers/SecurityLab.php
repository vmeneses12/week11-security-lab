<?php

namespace App\Controllers;

class SecurityLab extends BaseController
{
    public function index()
    {
        // Displays the form
        return view('vulnerable_form');
    }

    public function submit()
    {
        // Retrieves user input directly (VULNERABLE!)
        $data['user_input'] = $this->request->getPost('user_input');
        return view('vulnerable_output', $data);
    }
}