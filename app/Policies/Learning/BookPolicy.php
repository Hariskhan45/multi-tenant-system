<?php

namespace App\Policies\Learning;

use App\Models\Learning\Book;
use App\Models\Registration\Admin;

class BookPolicy
{
   /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasPermissionTo('book.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin): bool
    {
        return $admin->hasPermissionTo('book.viewAny');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->hasPermissionTo('book.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Book $book): bool
    {
        return $admin->hasPermissionTo('book.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, Book $book): bool
    {
        return $admin->hasPermissionTo('book.delete');
    }
}
