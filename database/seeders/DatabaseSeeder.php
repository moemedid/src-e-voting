<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Election;
use App\Models\Position;
use App\Models\Candidate;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@ub.ac.bw',
            'password' => Hash::make('password'),
            'student_id' => 'ADMIN001',
            'faculty' => 'Administration',
            'program' => 'System Administration',
            'year_of_study' => 0,
            'is_admin' => true,
            'is_active' => true,
            'email_verified_at' => now()
        ]);

        // Create test voters
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => "Student {$i}",
                'email' => "student{$i}@ub.ac.bw",
                'password' => Hash::make('password'),
                'student_id' => "2021{$i}",
                'faculty' => 'Science',
                'program' => 'Computer Science',
                'year_of_study' => rand(1, 4),
                'is_admin' => false,
                'is_active' => true,
                'email_verified_at' => now()
            ]);
        }

        // Create sample election
        $election = Election::create([
            'name' => 'SRC Elections 2025/2026',
            'description' => 'Student Representative Council Elections for the 2025/2026 academic year.',
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(14),
            'status' => 'upcoming',
            'is_published' => true,
            'created_by' => $admin->id
        ]);

        // Create positions
        $positions = [
            'President' => 1,
            'Vice President' => 1,
            'Secretary General' => 1,
            'Treasurer' => 1,
            'Academic Affairs Secretary' => 1,
            'Sports and Recreation Secretary' => 1,
        ];

        $displayOrder = 0;
        foreach ($positions as $positionName => $maxVotes) {
            $position = Position::create([
                'election_id' => $election->id,
                'name' => $positionName,
                'description' => "Candidates for {$positionName} position",
                'max_votes' => $maxVotes,
                'display_order' => $displayOrder++
            ]);

            // Create candidates for each position
            for ($j = 1; $j <= 3; $j++) {
                Candidate::create([
                    'position_id' => $position->id,
                    'name' => "Candidate {$j} for {$positionName}",
                    'student_id' => "CAND{$j}",
                    'party_affiliation' => $j % 2 == 0 ? 'UDC' : 'BDP',
                    'manifesto' => "Manifesto for candidate {$j} for {$positionName}. Focus on student welfare and academic excellence.",
                    'is_approved' => true,
                    'display_order' => $j
                ]);
            }
        }
    }
}