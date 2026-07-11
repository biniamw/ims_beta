<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Mail;
use App\Mail\DbBackupEmail;

class AutoBackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        
        $cdate = Carbon::today()->toDateString();
        $nws = Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('g:i A');
        $currentdateandtime=$cdate."@".$nws;
        $emailadd="db.backup07@gmail.com";
        $emailbody="Backup has been made on ".$currentdateandtime;
        $emailsubject="Database backup ".$currentdateandtime;
        
        $filename = "IMSDEMO-" .Carbon::now()->format('Y-m-d').time(). ".gz";
        
        $command = "mysqldump -u erpeth_wimstestuser -p'VAgm27qsG359x' erpeth_wimstest | gzip > " . public_path()."/db_backup/" . $filename;
        

         $returnVar = NULL;
        $output  = NULL;
        exec($command, $output, $returnVar);
        
        $updpath = public_path('/db_backups');
        $dbbackupfile = $updpath.'/'.$filename;
        
        Mail::to($emailadd)->send(new DbBackupEmail($emailbody,$emailsubject,$filename));
        return 0;
    }
}
