<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

use App\Notifications\reorderNotification;
use Illuminate\Support\Facades\Notification;
use DB;

class itemReorder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'daily:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'items reached re order values';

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
        $user = User::all();
        $c=DB::select('SELECT COUNT(regitems.id) AS ReorderCount FROM regitems WHERE regitems.LowStock>(SELECT (SUM(COALESCE(StockIn,0))-SUM(COALESCE(StockOut,0)))FROM transactions WHERE transactions.ItemId=regitems.id) AND COALESCE(regitems.LowStock,0)>0');
        foreach($c as $coutn){
            $cc=$coutn->ReorderCount;
        }
        if($cc>0){
            Notification::send($user, new reorderNotification('Reorder',$cc.' items are reached re order values','/reorder'));
        }


    }
}
