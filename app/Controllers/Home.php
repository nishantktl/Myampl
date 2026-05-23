<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view("website/header") .
            view("website/home") .
            view("website/footer");
    }

    public function viewplan()
    {
        $file = WRITEPATH . "uploads/plan/plan.pdf";

        return $this->response
            ->setHeader("Content-Type", "application/pdf")
            ->setHeader("Content-Disposition", 'inline; filename="sample.pdf"')
            ->setBody(file_get_contents($file));
    }

    public function auth_signup()
    {
        return view("auth_signup.php");
    }

    public function auth_signin()
    {
        return view("auth_signin.php");
    }

    public function user_register()
    {
        $rules = [
            "sponser_id" => "required|min_length[3]",
            "fullname" => "required|min_length[3]",
            "phone" => "required|min_length[10]",
            "emailaddress" => "required|valid_email",
            "password" => "required|min_length[6]",
            "conf_password" => "required|matches[password]",
        ];

        if (!$this->validate($rules)) {
            return view("register", [
                "validation" => $this->validator,
            ]);
        }

        $data = [
            "referral_id" => $this->request->getPost("sponser_id"),
            "fullname" => $this->request->getPost("fullname"),
            "mobile" => $this->request->getPost("phone"),
            "gmail" => $this->request->getPost("emailaddress"),
            "hash_password" => password_hash(
                $this->request->getPost("password"),
                PASSWORD_DEFAULT
            ),
            "password" => $this->request->getPost("password"),
        ];

        $userModel = new \App\Models\HomeModel();

       

        // model function call
        $userModel->user_register($data);

        return redirect()
            ->to("/auth_signup")
            ->with("success", "User registered successfully");
    }
}
