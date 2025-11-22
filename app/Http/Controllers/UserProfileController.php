<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    private function getUsers()
    {
        // Simple data structure to simulate Eloquent objects
        return collect([
            (object)['id' => 1, 'name' => 'Jhandy Selencio', 'email' => 'jhandyselencio1@example.com', 'bio' => 'Currently enrolled in UCLM as a BSIT Student', 'active' => true],
            (object)['id' => 2, 'name' => 'Raymond John Sotelo', 'email' => 'raymondsotelo75@gmail.com', 'bio' => null, 'active' => true],
            (object)['id' => 3, 'name' => 'Kiervy Hernani', 'email' => 'kiervyhernani99@gmail.com', 'bio' => 'An IT student that is determined to graduate this course!', 'active' => false],
        ]);
    }

    public function index()
    {
        $users = $this->getUsers();
        //$users = collect([]);
        return view('users.index', compact('users'));
    }

    public function show($id)
    {
        $user = $this->getUsers()->firstWhere('id', $id);

        if (!$user) {
            abort(404);
        }
        return view('users.show', compact('user'));
    }
}