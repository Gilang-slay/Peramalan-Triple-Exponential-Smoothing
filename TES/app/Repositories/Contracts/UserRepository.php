<?php

namespace App\Repositories\Contracts;

interface UserRepository
{
    /**
     * Get all users
     */
    public function getAll();

    /**
     * Find user by ID
     */
    public function findById($id);

    /**
     * Find user by username
     */
    public function findByUsername($username);

    /**
     * Create new user
     */
    public function create(array $data);

    /**
     * Update user
     */
    public function update($id, array $data);

    /**
     * Delete user
     */
    public function delete($id);

    /**
     * Update user status
     */
    public function updateStatus($id);
}
