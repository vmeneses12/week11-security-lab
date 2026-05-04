<?php namespace App\Controllers;

class Feedback extends BaseController
{
    public function index()
    {
        return view('feedback_form');
    }

    public function submit()
    {
        // ⚠️ VULNERABLE: No validation, no escaping
        $input = $this->request->getPost('feedback');
        session()->setFlashdata('message', $input);
        return redirect()->to('/feedback');
    }
}