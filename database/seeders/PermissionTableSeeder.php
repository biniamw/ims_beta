<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $data = [
            [
                'name' => 'PR-View',
                'guard_name' =>'web',
                'Page' => 'PR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PR-Add',
                'guard_name' =>'web',
                'Page' => 'PR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PR-Edit',
                'guard_name' =>'web',
                'Page' => 'PR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PR-Pending',
                'guard_name' =>'web',
                'Page' => 'PR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PR-Verify',
                'guard_name' =>'web',
                'Page' => 'PR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PR-Review',
                'guard_name' =>'web',
                'Page' => 'PR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PR-Approved',
                'guard_name' =>'web',
                'Page' => 'PR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PR-Void',
                'guard_name' =>'web',
                'Page' => 'PR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            [
                'name' => 'PR-Reject',
                'guard_name' =>'web',
                'Page' => 'PR',
                'created_at' => now(),
                'updated_at' => now(),
            ]
            ,
            [
                'name' => 'RFQ-View',
                'guard_name' =>'web',
                'Page' => 'RFQ',
                'created_at' => now(),
                'updated_at' => now(),
            ]
            ,
            [
                'name' => 'RFQ-Add',
                'guard_name' =>'web',
                'Page' => 'RFQ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'RFQ-Edit',
                'guard_name' =>'web',
                'Page' => 'RFQ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'RFQ-Pending',
                'guard_name' =>'web',
                'Page' => 'RFQ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'RFQ-Verify',
                'guard_name' =>'web',
                'Page' => 'RFQ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'RFQ-Approved',
                'guard_name' =>'web',
                'Page' => 'RFQ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'RFQ-Submission',
                'guard_name' =>'web',
                'Page' => 'RFQ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'RFQ-Void',
                'guard_name' =>'web',
                'Page' => 'RFQ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'RFQ-Reject',
                'guard_name' =>'web',
                'Page' => 'RFQ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PE-View',
                'guard_name' =>'web',
                'Page' => 'PE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PE-Add',
                'guard_name' =>'web',
                'Page' => 'PE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PE-Edit',
                'guard_name' =>'web',
                'Page' => 'PE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PE-Pending',
                'guard_name' =>'web',
                'Page' => 'PE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PE-Verify',
                'guard_name' =>'web',
                'Page' => 'PE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            [
                'name' => 'PE-Approved',
                'guard_name' =>'web',
                'Page' => 'PE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PE-Void',
                'guard_name' =>'web',
                'Page' => 'PE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PE-Reject',
                'guard_name' =>'web',
                'Page' => 'PE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'FE-View',
                'guard_name' =>'web',
                'Page' => 'FEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'FE-Progress',
                'guard_name' =>'web',
                'Page' => 'FEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'FE-Edit',
                'guard_name' =>'web',
                'Page' => 'FEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'FE-Finish',
                'guard_name' =>'web',
                'Page' => 'FEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'FE-Confirm',
                'guard_name' =>'web',
                'Page' => 'FEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'FE-Approve',
                'guard_name' =>'web',
                'Page' => 'FEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            [
                'name' => 'FE-Void',
                'guard_name' =>'web',
                'Page' => 'FEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'FE-Reject',
                'guard_name' =>'web',
                'Page' => 'FEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            [
                'name' => 'TE-View',
                'guard_name' =>'web',
                'Page' => 'TEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TE-Progress',
                'guard_name' =>'web',
                'Page' => 'TEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TE-Edit',
                'guard_name' =>'web',
                'Page' => 'TEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TE-Finish',
                'guard_name' =>'web',
                'Page' => 'TEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TE-Back-To-Verify',
                'guard_name' =>'web',
                'Page' => 'TEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TE-Back-To-Pending',
                'guard_name' =>'web',
                'Page' => 'TEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TE-Void',
                'guard_name' =>'web',
                'Page' => 'TEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TE-Reject',
                'guard_name' =>'web',
                'Page' => 'TEV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            [
                'name' => 'PO-View',
                'guard_name' =>'web',
                'Page' => 'PO',
                'created_at' => now(),
                'updated_at' => now(),
            ], 
            [
                'name' => 'PO-Add',
                'guard_name' =>'web',
                'Page' => 'PO',
                'created_at' => now(),
                'updated_at' => now(),
            ]
            ,
            [
                'name' => 'PO-Edit',
                'guard_name' =>'web',
                'Page' => 'PO',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PO-Verify',
                'guard_name' =>'web',
                'Page' => 'PO',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PO-Approve',
                'guard_name' =>'web',
                'Page' => 'PO',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PO-Void',
                'guard_name' =>'web',
                'Page' => 'PO',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PO-Reject',
                'guard_name' =>'web',
                'Page' => 'PO',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
        ];
            
            DB::table('permissions')->insert($data);
    }
}
