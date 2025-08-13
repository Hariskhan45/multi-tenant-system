<?php

namespace App\Models\Registration;

class SubmissionObject extends Submission
{
    public function save(array $options = [])
    {
        // Prevent saving
        return true;
    }

    public function delete()
    {
        // Prevent deleting
        return true;
    }
}
