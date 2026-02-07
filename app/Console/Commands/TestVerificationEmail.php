<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class TestVerificationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test-verify {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send test verification email to check spam score';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Sending test verification email to: {$email}");
        
        // Create temporary user for testing
        $testUser = new User([
            'name' => 'Test User',
            'email' => $email,
            'nik' => '1234567890123456',
        ]);
        
        // Don't save to database, just send notification
        try {
            $testUser->sendEmailVerificationNotification();
            
            $this->info("✓ Email sent successfully!");
            $this->newLine();
            $this->info("Next steps:");
            $this->line("1. Check your inbox (and spam folder)");
            $this->line("2. View email source to verify headers");
            $this->line("3. Test at: https://www.mail-tester.com");
            $this->newLine();
            $this->info("Expected headers:");
            $this->line("- X-Priority: 3");
            $this->line("- Organization: Pemerintah Desa Ciasmara");
            $this->line("- X-Mailer: SIAP SK Desa Ciasmara");
            $this->line("- List-Unsubscribe: present");
            $this->line("- Content-Type: multipart/alternative (HTML + text)");
            
        } catch (\Exception $e) {
            $this->error("✗ Failed to send email");
            $this->error($e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
