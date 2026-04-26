<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepository;
use Illuminate\Support\Facades\Hash;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Get all users
     */
    public function getAllUsers()
    {
        return $this->userRepository->getAll();
    }

    /**
     * Get user by ID
     */
    public function getUserById($id)
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Authenticate user with username and password
     */
    public function authenticateUser($username, $password)
    {
        $user = $this->userRepository->findByUsername($username);

        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }

    /**
     * Validate login with detailed error info
     * Returns array: ['success' => bool, 'user' => User|null, 'error' => string|null]
     */
    public function validateLogin($username, $password)
    {
        $user = $this->userRepository->findByUsername($username);

        if (!$user) {
            return [
                'success' => false,
                'user' => null,
                'error' => 'Username dan Password salah'
            ];
        }

        if (!Hash::check($password, $user->password)) {
            return [
                'success' => false,
                'user' => null,
                'error' => 'Password salah'
            ];
        }

        return [
            'success' => true,
            'user' => $user,
            'error' => null
        ];
    }

    /**
     * Create new user with hashed password
     */
    public function createUser(array $data)
    {
        $data['password'] = bcrypt($data['password']);
        return $this->userRepository->create($data);
    }

    /**
     * Update user (with optional password hashing)
     */
    public function updateUser($id, array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->userRepository->update($id, $data);
    }

    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        return $this->userRepository->delete($id);
    }

    /**
     * Toggle user status
     */
    public function toggleUserStatus($id)
    {
        return $this->userRepository->updateStatus($id);
    }
}
