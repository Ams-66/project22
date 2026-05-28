<?php
namespace App\Http\Controllers;

use App\Repositories\UserRepository;

class UserController extends Controller {
    protected $userRepository;

    public function __construct(UserRepository $userRepository) {
        $this->userRepository = $userRepository;
    }

    public function index() {
        return $this->userRepository->getAll();
    }

    public function show($id) {
        return $this->userRepository->getById($id);
    }
}
