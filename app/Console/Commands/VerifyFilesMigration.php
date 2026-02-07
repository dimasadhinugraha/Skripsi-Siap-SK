<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Biodata;
use App\Models\FamilyMember;
use App\Models\TransferRequest;
use App\Models\User;

class VerifyFilesMigration extends Command
{
    protected $signature = 'files:verify-migration';
    protected $description = 'Verify that all files have been migrated to private storage';

    public function handle()
    {
        $this->info('Verifying files migration...');
        $this->newLine();

        $errors = 0;
        $success = 0;

        // Check KTP and KK files
        $this->info('Checking KTP and KK documents...');
        $biodatas = Biodata::whereNotNull('ktp_photo')
            ->orWhereNotNull('kk_photo')
            ->get();

        foreach ($biodatas as $biodata) {
            if ($biodata->ktp_photo) {
                if (Storage::disk('local')->exists($biodata->ktp_photo)) {
                    $success++;
                } else {
                    $this->error("Missing: KTP for user {$biodata->user->name} - {$biodata->ktp_photo}");
                    $errors++;
                }
            }

            if ($biodata->kk_photo) {
                if (Storage::disk('local')->exists($biodata->kk_photo)) {
                    $success++;
                } else {
                    $this->error("Missing: KK for user {$biodata->user->name} - {$biodata->kk_photo}");
                    $errors++;
                }
            }
        }

        // Check family member documents
        $this->info('Checking family member documents...');
        $familyMembers = FamilyMember::whereNotNull('supporting_document')->get();

        foreach ($familyMembers as $member) {
            if (Storage::disk('local')->exists($member->supporting_document)) {
                $success++;
            } else {
                $this->error("Missing: Family document for {$member->name} - {$member->supporting_document}");
                $errors++;
            }
        }

        // Check transfer documents
        $this->info('Checking transfer documents...');
        $transfers = TransferRequest::whereNotNull('supporting_document')->get();

        foreach ($transfers as $transfer) {
            if (Storage::disk('local')->exists($transfer->supporting_document)) {
                $success++;
            } else {
                $this->error("Missing: Transfer document - {$transfer->supporting_document}");
                $errors++;
            }
        }

        // Check profile photos
        $this->info('Checking profile photos...');
        $users = User::whereNotNull('profile_photo')->get();

        foreach ($users as $user) {
            if (Storage::disk('local')->exists($user->profile_photo)) {
                $success++;
            } else {
                $this->error("Missing: Profile photo for {$user->name} - {$user->profile_photo}");
                $errors++;
            }
        }

        $this->newLine();
        $this->info("=== VERIFICATION SUMMARY ===");
        $this->info("✅ Files found: {$success}");
        
        if ($errors > 0) {
            $this->error("❌ Files missing: {$errors}");
            return Command::FAILURE;
        } else {
            $this->info("✅ All files migrated successfully!");
            return Command::SUCCESS;
        }
    }
}
