<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignSuperAdminRole extends Command
{
    protected $signature = 'user:make-superadmin {email}';
    protected $description = 'Assign superadmin role to a user';

    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }

        $superadminRole = Role::where('name', 'superadmin')->first();
        
        if (!$superadminRole) {
            $this->error("Superadmin role not found!");
            return 1;
        }

        $user->syncRoles([$superadminRole]);
        $this->info("Successfully assigned superadmin role to {$email}");
        
        return 0;
    }
} 