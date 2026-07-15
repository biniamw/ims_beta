<?php return array (
  'app' => 
  array (
    'name' => 'Laravel',
    'env' => 'local',
    'debug' => true,
    'url' => 'http://localhost',
    'asset_url' => NULL,
    'timezone' => 'Africa/Addis_Ababa',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'key' => 'base64:T2AtRTjZOGrxS8Ar65r8EQAh3/U4J9RMsV3AlXEMQxI=',
    'cipher' => 'AES-256-CBC',
    'providers' => 
    array (
      0 => 'Illuminate\\Auth\\AuthServiceProvider',
      1 => 'Illuminate\\Broadcasting\\BroadcastServiceProvider',
      2 => 'Illuminate\\Bus\\BusServiceProvider',
      3 => 'Illuminate\\Cache\\CacheServiceProvider',
      4 => 'Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider',
      5 => 'Illuminate\\Cookie\\CookieServiceProvider',
      6 => 'Illuminate\\Database\\DatabaseServiceProvider',
      7 => 'Illuminate\\Encryption\\EncryptionServiceProvider',
      8 => 'Illuminate\\Filesystem\\FilesystemServiceProvider',
      9 => 'Illuminate\\Foundation\\Providers\\FoundationServiceProvider',
      10 => 'Illuminate\\Hashing\\HashServiceProvider',
      11 => 'Illuminate\\Mail\\MailServiceProvider',
      12 => 'Illuminate\\Notifications\\NotificationServiceProvider',
      13 => 'Illuminate\\Pagination\\PaginationServiceProvider',
      14 => 'Illuminate\\Pipeline\\PipelineServiceProvider',
      15 => 'Illuminate\\Queue\\QueueServiceProvider',
      16 => 'Illuminate\\Redis\\RedisServiceProvider',
      17 => 'Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider',
      18 => 'Illuminate\\Session\\SessionServiceProvider',
      19 => 'Illuminate\\Translation\\TranslationServiceProvider',
      20 => 'Illuminate\\Validation\\ValidationServiceProvider',
      21 => 'Illuminate\\View\\ViewServiceProvider',
      22 => 'Yajra\\DataTables\\DataTablesServiceProvider',
      23 => 'Yajra\\DataTables\\ButtonsServiceProvider',
      24 => 'Intervention\\Image\\ImageServiceProvider',
      25 => 'Spatie\\Permission\\PermissionServiceProvider',
      26 => 'ConsoleTVs\\Charts\\ChartsServiceProvider',
      27 => 'SamuelTerra22\\ReportGenerator\\ServiceProvider',
      28 => 'Jimmyjs\\ReportGenerator\\ServiceProvider',
      29 => 'Barryvdh\\DomPDF\\ServiceProvider',
      30 => 'LaravelDaily\\Invoices\\InvoiceServiceProvider',
      31 => 'Milon\\Barcode\\BarcodeServiceProvider',
      32 => 'App\\Providers\\AppServiceProvider',
      33 => 'App\\Providers\\AuthServiceProvider',
      34 => 'App\\Providers\\BroadcastServiceProvider',
      35 => 'App\\Providers\\EventServiceProvider',
      36 => 'App\\Providers\\RouteServiceProvider',
    ),
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Arr' => 'Illuminate\\Support\\Arr',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
      'Blade' => 'Illuminate\\Support\\Facades\\Blade',
      'Broadcast' => 'Illuminate\\Support\\Facades\\Broadcast',
      'Bus' => 'Illuminate\\Support\\Facades\\Bus',
      'Cache' => 'Illuminate\\Support\\Facades\\Cache',
      'Config' => 'Illuminate\\Support\\Facades\\Config',
      'Cookie' => 'Illuminate\\Support\\Facades\\Cookie',
      'Crypt' => 'Illuminate\\Support\\Facades\\Crypt',
      'Date' => 'Illuminate\\Support\\Facades\\Date',
      'DB' => 'Illuminate\\Support\\Facades\\DB',
      'Eloquent' => 'Illuminate\\Database\\Eloquent\\Model',
      'Event' => 'Illuminate\\Support\\Facades\\Event',
      'File' => 'Illuminate\\Support\\Facades\\File',
      'Gate' => 'Illuminate\\Support\\Facades\\Gate',
      'Hash' => 'Illuminate\\Support\\Facades\\Hash',
      'Http' => 'Illuminate\\Support\\Facades\\Http',
      'Lang' => 'Illuminate\\Support\\Facades\\Lang',
      'Log' => 'Illuminate\\Support\\Facades\\Log',
      'Mail' => 'Illuminate\\Support\\Facades\\Mail',
      'Notification' => 'Illuminate\\Support\\Facades\\Notification',
      'Password' => 'Illuminate\\Support\\Facades\\Password',
      'Queue' => 'Illuminate\\Support\\Facades\\Queue',
      'Redirect' => 'Illuminate\\Support\\Facades\\Redirect',
      'Request' => 'Illuminate\\Support\\Facades\\Request',
      'Response' => 'Illuminate\\Support\\Facades\\Response',
      'Route' => 'Illuminate\\Support\\Facades\\Route',
      'Schema' => 'Illuminate\\Support\\Facades\\Schema',
      'Session' => 'Illuminate\\Support\\Facades\\Session',
      'Storage' => 'Illuminate\\Support\\Facades\\Storage',
      'Str' => 'Illuminate\\Support\\Str',
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
      'DataTables' => 'Yajra\\DataTables\\Facades\\DataTables',
      'Image' => 'Intervention\\Image\\Facades\\Image',
      'Charts' => 'ConsoleTVs\\Charts\\Facades\\Charts',
      'PdfReport' => 'SamuelTerra22\\ReportGenerator\\Facades\\PdfReportFacade',
      'ExcelReport' => 'SamuelTerra22\\ReportGenerator\\Facades\\ExcelReportFacade',
      'CSVReport' => 'SamuelTerra22\\ReportGenerator\\Facades\\CSVReportFacade',
      'PDF' => 'Barryvdh\\DomPDF\\Facade',
      'DNS1D' => 'Milon\\Barcode\\Facades\\DNS1DFacade',
      'DNS2D' => 'Milon\\Barcode\\Facades\\DNS2DFacade',
    ),
  ),
  'auth' => 
  array (
    'defaults' => 
    array (
      'guard' => 'web',
      'passwords' => 'users',
    ),
    'guards' => 
    array (
      'web' => 
      array (
        'driver' => 'session',
        'provider' => 'users',
      ),
      'api' => 
      array (
        'driver' => 'sanctum',
        'provider' => 'users',
        'hash' => false,
      ),
      'sanctum' => 
      array (
        'driver' => 'sanctum',
        'provider' => NULL,
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\User',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'table' => 'password_resets',
        'expire' => 60,
        'throttle' => 60,
      ),
    ),
    'password_timeout' => 10800,
  ),
  'barcode' => 
  array (
    'store_path' => 'C:\\laragon\\www\\ims_beta_v_01\\public\\/',
  ),
  'broadcasting' => 
  array (
    'default' => 'pusher',
    'connections' => 
    array (
      'pusher' => 
      array (
        'driver' => 'pusher',
        'key' => 'a93a447b170a2510c513',
        'secret' => 'd616c04bc6bf0730653e',
        'app_id' => '2021192',
        'options' => 
        array (
          'cluster' => 'mt1',
          'encrypted' => true,
        ),
      ),
      'ably' => 
      array (
        'driver' => 'ably',
        'key' => NULL,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
      'log' => 
      array (
        'driver' => 'log',
      ),
      'null' => 
      array (
        'driver' => 'null',
      ),
    ),
  ),
  'cache' => 
  array (
    'default' => 'file',
    'stores' => 
    array (
      'apc' => 
      array (
        'driver' => 'apc',
      ),
      'array' => 
      array (
        'driver' => 'array',
        'serialize' => false,
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'cache',
        'connection' => NULL,
        'lock_connection' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\framework/cache/data',
      ),
      'memcached' => 
      array (
        'driver' => 'memcached',
        'persistent_id' => NULL,
        'sasl' => 
        array (
          0 => NULL,
          1 => NULL,
        ),
        'options' => 
        array (
        ),
        'servers' => 
        array (
          0 => 
          array (
            'host' => '127.0.0.1',
            'port' => 11211,
            'weight' => 100,
          ),
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'cache',
        'lock_connection' => 'default',
      ),
      'dynamodb' => 
      array (
        'driver' => 'dynamodb',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'table' => 'cache',
        'endpoint' => NULL,
      ),
    ),
    'prefix' => 'laravel_cache',
  ),
  'charts' => 
  array (
    'default_library' => 'Chartjs',
  ),
  'cors' => 
  array (
    'paths' => 
    array (
      0 => 'api/*',
      1 => 'sanctum/csrf-cookie',
    ),
    'allowed_methods' => 
    array (
      0 => '*',
    ),
    'allowed_origins' => 
    array (
      0 => '*',
    ),
    'allowed_origins_patterns' => 
    array (
    ),
    'allowed_headers' => 
    array (
      0 => '*',
    ),
    'exposed_headers' => 
    array (
    ),
    'max_age' => 0,
    'supports_credentials' => true,
  ),
  'database' => 
  array (
    'default' => 'mysql',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'url' => NULL,
        'database' => 'erpeth',
        'prefix' => '',
        'foreign_key_constraints' => true,
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'erpeth',
        'username' => 'root',
        'password' => '',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => false,
        'engine' => NULL,
        'options' => 
        array (
        ),
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'erpeth',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'schema' => 'public',
        'sslmode' => 'prefer',
      ),
      'sqlsrv' => 
      array (
        'driver' => 'sqlsrv',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'erpeth',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
    ),
    'migrations' => 'migrations',
    'redis' => 
    array (
      'client' => 'phpredis',
      'options' => 
      array (
        'cluster' => 'redis',
        'prefix' => 'laravel_database_',
      ),
      'default' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'password' => NULL,
        'port' => '6379',
        'database' => '0',
      ),
      'cache' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'password' => NULL,
        'port' => '6379',
        'database' => '1',
      ),
    ),
  ),
  'datatables' => 
  array (
    'search' => 
    array (
      'smart' => true,
      'multi_term' => true,
      'case_insensitive' => true,
      'use_wildcards' => false,
      'starts_with' => false,
    ),
    'index_column' => 'DT_RowIndex',
    'engines' => 
    array (
      'eloquent' => 'Yajra\\DataTables\\EloquentDataTable',
      'query' => 'Yajra\\DataTables\\QueryDataTable',
      'collection' => 'Yajra\\DataTables\\CollectionDataTable',
      'resource' => 'Yajra\\DataTables\\ApiResourceDataTable',
    ),
    'builders' => 
    array (
    ),
    'nulls_last_sql' => ':column :direction NULLS LAST',
    'error' => NULL,
    'columns' => 
    array (
      'excess' => 
      array (
        0 => 'rn',
        1 => 'row_num',
      ),
      'escape' => '*',
      'raw' => 
      array (
        0 => 'action',
      ),
      'blacklist' => 
      array (
        0 => 'password',
        1 => 'remember_token',
      ),
      'whitelist' => '*',
    ),
    'json' => 
    array (
      'header' => 
      array (
      ),
      'options' => 0,
    ),
  ),
  'dn_company' => 
  array (
    'name' => 'Dr. Emebt Higher Special Dental Clinic',
    'name_amh' => 'ዶ/ር እመቤት ልዩ የጥርስ ህክምና ክሊኒክ',
    'phone_no' => '+251 116 18 13 57',
    'email' => 'info@dremebetclinic.com',
    'street' => 'Menarol Building, Addis Ababa',
  ),
  'dn_constants' => 
  array (
    'patient_id_prefix' => 'PT',
    'radiography_prefix' => 'RAD',
    'curr_fiscal_year_code' => '24-25',
    'curr_fiscal_year' => '2022',
    'laboratory_prefix' => 'LAB',
    'case_prefix' => 'CASE',
    'concent_id_prefix' => 'CON',
    'service_id_prefix' => 'SC',
    'service_code_prefix' => 'SER',
    'booking_code_prefix' => 'BKG',
    'prescription_code_prefix' => 'PRE',
    'chief_of_complaint_prefix' => 'CC',
    'clinical_finding_prefix' => 'CF',
    'treatment_plan_prefix' => 'TRTP',
    'Dignosois_prefix' => 'DG',
    'ongoing_treatment_prefix' => 'OG',
    'active_patient_status' => 1,
    'inactive_patient_status' => 2,
    'hold_patient_status' => 3,
    'active_employee_status' => 1,
    'patient_default_language' => 1,
    'patient_default_status' => 1,
    'patient_default_country' => 59,
    'patient_default_city' => 16837,
    'patient_default_nationality' => 59,
    'patient_default_card_Type' => 1,
    'patient_default_payment' => 1,
    'active_card_duration' => 60,
    'no_card_status' => 1,
    'draft_card_status' => 2,
    'pending_invoice_card_status' => 3,
    'active_card_status' => 4,
    'expired_card_status' => 5,
    'void_card_status' => 6,
    'confirmed_card_status' => 7,
    'hold_card_status' => 8,
    'old_card_type' => 1,
    'default_card_type' => 3,
    'patient_relative_type' => 1,
    'employee_relative_type' => 2,
    'active_relative_status' => 1,
    'void_relative_status' => 6,
    'benefiter_sponsor_type' => 1,
    'insurance_sponsor_type' => 2,
    'active_sponsor_status' => 1,
    'void_sponsor_status' => 6,
    'default_record_status' => 1,
    'default_active_record_status' => 1,
    'draft_file_status' => 1,
    'verified_file_status' => 2,
    'void_file_status' => 6,
    'active_sponsored_customer_status' => 1,
    'active_sponsor_company_status' => 1,
    'draft_invoice_status' => 1,
    'pending_invoice_status' => 2,
    'verified_invoice_status' => 3,
    'confirmed_invoice_status' => 4,
    'void_invoice_status' => 6,
    'refunded_invoice_status' => 7,
    'cancelled_invoice_status' => 8,
    'cancel_confirmed_invoice_status' => 9,
    'tested_invoice_status' => 10,
    'waiting_appointment_status' => 11,
    'dn_payment_order_id_prefix' => 'PYO',
    'dn_payment_order_waiting_prefix' => 'WYT',
    'dn_invoice_id_prefix' => 'IV',
    'card_item_id' => 2676,
    'card_item_code' => 'dncard001',
    'n/a_payment_order_status' => 0,
    'draft_payment_order_status' => 1,
    'waiting_payment_order_status' => 2,
    'inprogress_payment_order_status' => 3,
    'completed_payment_order_status' => 4,
    'void_payment_order_status' => 6,
    'hold_payment_order_status' => 7,
    'returned_from_waiting_payment_order_status' => 8,
    'refund_payment_order_status' => 9,
    'direct_invoice_reference' => 1,
    'payment_order_invoice_reference' => 2,
    'with_process_type' => 1,
    'without_process_type' => 2,
    'has-invoice' => 1,
    'has-no-invoice' => 0,
    'fiscal_receipt_type' => 1,
    'manual_receipt_type' => 2,
    'cash_payment_type' => 1,
    'credit_payment_type' => 2,
    'cash_credit_payment_type' => 3,
    'scheduled_appointment_status' => 1,
    'rescheduled_appointment_status' => 2,
    'cancelled_appointment_status' => 3,
    'checked_in_appointment_status' => 4,
    'called_appointment_status' => 5,
    'absent_on_call_appointment_status' => 6,
    'in_chair_appointment_status' => 7,
    'out_chair_appointment_status' => 8,
    'completed_appointment_status' => 9,
    'expired_appointment_status' => 10,
    'incompleted_appointment_status' => 12,
    'closed_appointment_status' => 13,
    'treatment_appointment_status' => 14,
    'checkout_appointment_status' => 15,
    'triage_checked_in_appointment_status' => 16,
    'triage_called_appointment_status' => 17,
    'triage_in_chair_appointment_status' => 18,
    'triage_waiting_appointment_status' => 19,
    'consult_checked_in_appointment_status' => 20,
    'consult_called_appointment_status' => 21,
    'consult_in_chair_appointment_status' => 22,
    'consult_waiting_appointment_status' => 23,
    'waiting_for_radiography_status' => 24,
    'on_call_for_radiography_status' => 25,
    'in_chair_for_radiography_status' => 26,
    'submited_radiography_status' => 27,
    'lab_requested_laboratory_status' => 28,
    'on_call_for_laboratory_status' => 29,
    'in_chair_for_laboratory_status' => 30,
    'appointed_laboratory_status' => 31,
    'triage_requested_appointment_status' => 32,
    'medquestion_requested_appointment_status' => 33,
    'absent_on_call_for_radiography_appointment_status' => 34,
    'absent_on_call_for_laboratory_appointment_status' => 35,
    'absent_on_call_for_treatment_appointment_status' => 36,
    'new_case_type' => 1,
    'existing_case_type' => 2,
    'dn_appointment_id_prefix' => 'APP',
    'dn_consultation_id_prefix' => 'CONS',
    'dn_queue_id_prefix' => 'QUE',
    'dn_vital_sign_id_prefix' => 'VTS',
    'dn_consult_sign_id_prefix' => 'CNST',
    'draft_vital_sign_status' => 1,
    'verified_vital_sign_status' => 2,
    'submitted_vital_sign_status' => 3,
    'expired_vital_sign_status' => 4,
    'void_vital_sign_status' => 6,
    'requested_vital_sign_status' => 7,
    'on_call_vital_sign_status' => 8,
    'in_chair_vital_sign_status' => 9,
    'queue_for_triage' => 1,
    'queue_for_treatment' => 2,
    'queue_for_consultation' => 3,
    'queue_for_radiography' => 4,
    'queue_for_laboratory' => 5,
    'priority_checking_type' => 1,
    'walkin_appointment_type' => 1,
    'emergency_appointment_type' => 2,
    'consultation_appointment_type' => 1,
    'treatment_appointment_type' => 3,
    'walkin_appointment_mode' => 1,
    'byphone_appointment_mode' => 2,
    'non_emergency_checking_type' => 1,
    'emergency_checking_type' => 2,
    'consultancy_visiting_type' => 1,
    'dn_med_quest_id_prefix' => 'MDQ',
    'medical_question_duration' => 180,
    'draft_med_quest_status' => 1,
    'verified_med_quest_status' => 2,
    'submitted_med_quest_status' => 3,
    'void_med_quest_status' => 6,
    'staff_med_quest_mode' => 1,
    'assist_med_quest_mode' => 2,
    'self_med_quest_mode' => 3,
    'category_med_quest_type' => 1,
    'service_med_quest_type' => 2,
    'send-to-treatment' => 1,
    'initiate-treatment' => 2,
    'draft_radiography_status' => 0,
    'requested_radiography_status' => 1,
    'submitted_radiography_status' => 2,
    'finding_added_radiography_status' => 3,
    'completed_radiography_status' => 4,
    'void_radiography_status' => 5,
    'on_call_radiography_status' => 6,
    'in_chair_radiography_status' => 7,
    'on_call_finding_radiography_status' => 8,
    'in_chair_finding_radiography_status' => 9,
    'absent_on_call_radiography_status' => 10,
    'draft_laboratory_status' => 0,
    'requested_laboratory_status' => 1,
    'submitted_laboratory_status' => 2,
    'delivered_laboratory_status' => 3,
    'completed_laboratory_status' => 4,
    'void_laboratory_status' => 5,
    'on_call_laboratory_status' => 6,
    'in_chair_laboratory_status' => 7,
    'on_appointed_laboratory_status' => 8,
    'in_chair_finding_laboratory_status' => 9,
    'finding_added_laboratory_status' => 10,
    'absent_on_call_laboratorty_status' => 11,
    'verified_laboratory_status' => 12,
    'active_case_status' => 1,
    'closed_case_status' => 2,
    'draft_prescription_status' => 1,
    'verified_prescription_status' => 2,
    'void_prescription_status' => 3,
    'cancelled_prescription_status' => 4,
    'on_treatment_prescription_status' => 5,
    'undo_prescription_status' => 6,
    'draft_treatment_status' => 0,
    'submitted_treatment_status' => 1,
    'void_treatment_status' => 2,
    'checked_in_queue_status' => 1,
    'called_queue_status' => 2,
    'in_chair_queue_status' => 3,
    'absent_on_call_queue_status' => 4,
    'out_chair_queue_status' => 10,
    'void_queue_status' => 6,
    'completed_queue_status' => 7,
    'waiting_queue_status' => 8,
    'rescheduled_queue_status' => 9,
    'called_for_triage_queue_status' => 10,
    'called_for_treatment_queue_status' => 11,
    'called_for_consultation_queue_status' => 12,
    'in_chair_queue_for_treatment_status' => 13,
    'queue_checkin_for_triage_status' => 1,
    'queue_inchair_for_triage_status' => 2,
    'queue_inchair_for_treatment_status' => 3,
    'queue_send_to_for_treatment_status' => 4,
    'queue_checkin_assign_treatment_status' => 5,
    'queue_waiting_for_treatment_queue_status' => 6,
    'queue_assigned_treatment_queue_status' => 7,
    'queue_completed_treatment_queue_status' => 8,
    'waiting_for_consultation_queue_status' => 9,
    'queue_transfer_treatment_status' => 11,
    'check_out_queue_status' => 12,
    'case_closed_queue_status' => 13,
    'requested_lab_queue_status' => 14,
    'requested_rad_queue_status' => 15,
    'submitted_rad_queue_status' => 16,
    'submitted_lab_queue_status' => 17,
    'queue_inchair_rad_status' => 18,
    'queue_inchair_lab_status' => 19,
    'queue_on_void_rad_status' => 20,
    'queue_void_lab_status' => 21,
    'queue_case_closed_status' => 22,
    'queue_check_out_status' => 23,
    'queue_called_for_triage_status' => 24,
    'queue_called_for_treatment_status' => 25,
    'queue_called_for_consultation_status' => 26,
    'triage_requested_queue_status' => 27,
  ),
  'dn_options' => 
  array (
    'search_by' => 
    array (
      1 => 'PID',
      2 => 'Phone Number',
      3 => 'Patient Name',
    ),
    'title' => 
    array (
      1 => 'Mr',
      2 => 'Ms',
      3 => 'Mrs',
      4 => 'Dr',
      5 => 'Prof.',
      6 => 'Amb',
      7 => 'General',
      8 => 'Brigadier',
      9 => 'Major',
      10 => 'Colonel',
      11 => 'Captain',
    ),
    'gender' => 
    array (
      1 => 'Male',
      2 => 'Female',
    ),
    'status' => 
    array (
      1 => 'Active',
      2 => 'Inactive',
      3 => 'Hold',
    ),
    'blood_type' => 
    array (
      1 => 'A',
      2 => 'A+',
      3 => 'B',
      4 => 'B+',
      5 => 'AB',
      6 => 'AB+',
      7 => 'O',
      8 => 'O+',
      9 => 'Unknown',
    ),
    'occupation' => 
    array (
      1 => 'Employed',
      2 => 'Self-employed',
      3 => 'Student',
      4 => 'Others',
      10 => 'Unknown',
    ),
    'marital_status' => 
    array (
      1 => 'Single',
      2 => 'Married',
      3 => 'Divorced',
      4 => 'Widowed',
      10 => 'Unknown',
    ),
    'language' => 
    array (
      1 => 'Amharic',
      2 => 'English',
      3 => 'Afaan Oromo',
      4 => 'Tigrinya',
      5 => 'Somali',
      6 => 'Afar',
      7 => 'Gurage',
      8 => 'Silte',
      9 => 'Hadiya',
      10 => 'Sidama',
      11 => 'Wolayta',
      12 => 'Gedeo',
      13 => 'Gamo',
      14 => 'Gumuz',
      15 => 'Gambella',
      16 => 'Hamer',
      17 => 'Agew',
      18 => 'Erob',
      19 => 'Kunama',
      20 => 'Kambata',
    ),
    'religion' => 
    array (
      1 => 'Orthodox',
      2 => 'Islam',
      3 => 'Protestant',
      4 => 'Catholic',
      5 => 'Unspecified',
    ),
    'loyalty_status' => 
    array (
      1 => 'Bronze',
      2 => 'Silver',
      3 => 'Gold',
      4 => 'Platinum',
      5 => 'Diamond',
      6 => 'Sapphire',
    ),
    'payment_info' => 
    array (
      1 => 'Self',
      2 => 'Benefiter',
      3 => 'Insurance',
      4 => 'Benefiter & Insurance',
    ),
    'country' => 
    array (
      1 => 'Ethiopia',
    ),
    'card_type' => 
    array (
      1 => 'New Card',
      2 => 'Renew Card',
    ),
    'first_card_type' => 
    array (
      1 => 'New Card',
    ),
    'renew_card_type' => 
    array (
      2 => 'Renew Card',
    ),
    'card_status' => 
    array (
      1 => 'N/A',
      2 => 'Draft',
      3 => 'Invoice Pending',
      4 => 'Active',
      5 => 'Expired',
      6 => 'Void',
      7 => 'Confirmed',
      8 => 'Hold',
    ),
    'relative_type' => 
    array (
      1 => 'patient',
      2 => 'employee',
    ),
    'relative_relation' => 
    array (
      1 => 'Child',
      2 => 'Spouse',
      3 => 'Father',
      4 => 'Mother',
    ),
    'relative_status' => 
    array (
      1 => 'Active',
      6 => 'Void',
    ),
    'sponsor_type' => 
    array (
      1 => 'Benefiter',
      2 => 'Insurance',
    ),
    'sponsor_status' => 
    array (
      1 => 'Active',
      6 => 'Void',
    ),
    'sponsor_company_status' => 
    array (
      1 => 'Active',
      2 => 'Inactive',
    ),
    'sponsored_customer_status' => 
    array (
      1 => 'Active',
      2 => 'Inactive',
    ),
    'file_status' => 
    array (
      1 => 'Draft',
      2 => 'Verified',
      6 => 'Void',
    ),
    'payment_order_status' => 
    array (
      0 => 'N/A',
      1 => 'Draft',
      2 => 'Submitted',
      3 => 'In Progress',
      4 => 'Paid',
      6 => 'Void',
      7 => 'Hold',
      8 => 'Draft',
      9 => 'Refund',
    ),
    'waiting_payment_order_status' => 
    array (
      0 => 'N/A',
      1 => 'Return',
      2 => 'Waiting',
      3 => 'In Progress',
      4 => 'Paid',
      6 => 'Void',
      7 => 'Hold',
      8 => 'Return',
    ),
    'invoice_type' => 
    array (
      1 => 'Direct',
      2 => 'Payment Order',
    ),
    'process_type' => 
    array (
      1 => 'With',
      2 => 'WIthout',
    ),
    'receipt_type' => 
    array (
      1 => 'Fiscal Receipt',
      2 => 'Manual Receipt',
    ),
    'payment_type' => 
    array (
      1 => 'Cash',
      2 => 'Credit',
      3 => 'Cash & Credit',
    ),
    'invoice_status' => 
    array (
      0 => 'N/A',
      1 => 'Draft',
      2 => 'Pending',
      3 => 'Verified',
      4 => 'Confirmed',
      6 => 'Void',
      7 => 'Refund',
      8 => 'Cancelled',
      9 => 'Cancel Confirmed',
      10 => 'Tested',
    ),
    'case_type' => 
    array (
      1 => 'New',
      2 => 'Follow up',
    ),
    'appointment_mode' => 
    array (
      1 => 'Walk-in',
      2 => 'By phone',
    ),
    'checking_type' => 
    array (
      1 => 'Non-Emergency',
      2 => 'Emergency',
    ),
    'visiting_type' => 
    array (
      1 => 'Walk-in',
      3 => 'Emergency',
    ),
    'appointment_type' => 
    array (
      3 => 'Treatment',
      1 => 'Consultation',
    ),
    'appointment_status' => 
    array (
      1 => 'Scheduled',
      2 => 'Rescheduled',
      3 => 'Void',
      4 => 'Check-in for treatement',
      5 => 'On call for treatement',
      6 => 'Absent on call',
      7 => 'In-chair for treatement',
      8 => 'Out chair',
      9 => 'Appointment seated',
      10 => 'Out of date',
      11 => 'Waiting for treatement',
      12 => 'In complete',
      13 => 'Case closed',
      14 => 'On treatment',
      15 => 'Check out',
      16 => 'Check-in for triage',
      17 => 'On call for triage',
      18 => 'In-chair for triage',
      19 => 'Waiting for triage',
      20 => 'Check-in for consultation',
      21 => 'On call for consultation',
      22 => 'In-chair for consultation',
      23 => 'Waiting for consultation',
      24 => 'Waiting for radiograpy',
      25 => 'On call for radiograpy',
      26 => 'In-chair for radiograpy',
      27 => 'Radiography Submited',
      28 => 'Waiting for Laboratory',
      29 => 'On call for laboratory',
      30 => 'In-chair for laboratory',
      31 => 'Scheduled for laboratory',
      32 => 'Waiting for triage',
      33 => 'Medical Questionary Requested',
      34 => 'Absent on call for radiography',
      35 => 'Absent on call for laboratory',
      36 => 'Absent on call',
    ),
    'vital_sign_status' => 
    array (
      1 => 'Draft',
      2 => 'Verified',
      3 => 'Submitted',
      4 => 'Expired',
      6 => 'Void',
      7 => 'Requested',
      8 => 'On Call',
      9 => 'In-chair',
    ),
    'queue_for' => 
    array (
      1 => 'Triage',
      2 => 'Treatment',
      3 => 'Consultation',
      4 => 'Radiography',
      5 => 'Laboratory',
    ),
    'med_quest_status' => 
    array (
      1 => 'Draft',
      2 => 'Verified',
      3 => 'Submitted',
      6 => 'Void',
    ),
    'med_quest_mode' => 
    array (
      1 => 'Staff',
      2 => 'Assist',
      3 => 'Self',
    ),
    'med_quest_language' => 
    array (
      1 => 'English',
      2 => 'Amharic',
      3 => 'Amharic & English',
    ),
    'med_quest_type' => 
    array (
      1 => 'Category',
      2 => 'Service',
    ),
    'treatment_procedure' => 
    array (
      1 => 'Radiographgy',
      3 => 'Laboratory',
      2 => 'Prescription',
      4 => 'Payment Order',
    ),
    'treatment_types' => 
    array (
      1 => 'Chief Complaint',
      2 => 'CLinical Findings',
      3 => 'Diagnosis',
      4 => 'Treatment Plan',
      5 => 'ogoing_treatment',
    ),
    'radio_graphy_priority' => 
    array (
      0 => 'Non-Emergency',
      2 => 'Emergency',
      1 => 'Give Priority',
    ),
    'radio_graphy_examiniation' => 
    array (
      1 => 'Panoramic X-Ray',
      2 => 'Cone Beam CT (CBCT)',
      3 => 'Intraoral Periapical X-Ray (IOPTA)',
      4 => 'Cephalometric X-Ray',
    ),
    'radio_graphy_status' => 
    array (
      0 => 'Draft',
      1 => 'Waiting for radiogrpahy',
      2 => 'Radiogrpay Submitted',
      3 => 'Finding Added',
      4 => 'Completed',
      5 => 'Void',
      6 => 'On call for radiography',
      7 => 'In-chair for radiography',
      8 => 'On call for radiography',
      9 => 'In-chair for radiography',
      10 => 'Absent on call',
    ),
    'fixed_prostodentics' => 
    array (
      0 => 'Zirconia',
      1 => 'Porcelain Fused to Metal (PFM)',
      2 => 'E-max',
      3 => 'Post and Core',
      4 => 'Other',
    ),
    'removable_prostodentics' => 
    array (
      0 => 'Complete denture',
      1 => 'Partial denture',
    ),
    'implant_supported_prostodentics' => 
    array (
      0 => 'Over denture',
      1 => 'Multunit Fixed',
      3 => 'Single Unit Fixed',
    ),
    'laboratory_status' => 
    array (
      0 => 'Draft',
      1 => 'Waiting for laboratory',
      2 => 'Submitted',
      3 => 'Delivered',
      4 => 'Completed',
      5 => 'Void',
      6 => 'On call for laboratory',
      7 => 'In-chair for laboratory',
      8 => 'sheduled for laboratory',
      9 => 'Waiting for lab result',
      10 => 'Docter note added',
      11 => 'Absent on call',
      12 => 'Verified',
    ),
    'laboratory_type' => 
    array (
      0 => 'Internal',
      1 => 'External',
    ),
    'prescription_status' => 
    array (
      1 => 'Draft',
      2 => 'Verified',
      3 => 'Void',
      4 => 'Cancelled',
      5 => 'On treatment',
      6 => 'Undo Void',
    ),
    'treatment_status' => 
    array (
      0 => 'Draft',
      1 => 'Submit',
      2 => 'Void',
    ),
    'queue_status' => 
    array (
      1 => 'Check-in for triage',
      2 => 'On call for triage',
      3 => 'In-chair for triage',
      4 => 'In-chair',
      5 => 'Out-chair',
      6 => 'Absent on call',
      7 => 'Completed',
      8 => 'Waiting for treatment',
      9 => 'Rescheduled',
      10 => 'On call for triage',
      11 => 'On call for treatment',
      12 => 'On call for consultation',
      24 => 'On Call for triage',
      25 => 'On Call for treatment',
      26 => 'On Call for consultation',
      27 => 'Triage Requested',
      13 => 'In-chair for treatment',
    ),
    'sequence_status' => 
    array (
      0 => 'N/A',
      1 => 'Check in for triage',
      2 => 'In-chair for triage',
      3 => 'Inchair for treatment',
      4 => 'Send To Treatment',
      5 => 'Check in for treatment',
      6 => 'Waiting for treatment',
      7 => 'Assigned',
      8 => 'Waiting for consultation',
      9 => 'Out chair',
      10 => 'Transfer Treatment',
      11 => 'Check Out',
      12 => 'Case Closed',
      13 => 'Check in for trearment',
      14 => 'Requested Laboratory',
      15 => 'Requested Radiography',
      16 => 'Submitted Radiography',
      17 => 'Submitted Laboratory',
      18 => 'in-chair for radiography',
      19 => 'in-chair for laboratory',
      20 => 'Void Radiography',
      21 => 'Void Laboratory',
      22 => 'Case Closed',
      23 => 'Check Out',
      24 => 'On Call for triage',
      25 => 'On Call for treatment',
      26 => 'On Call for consultation',
      27 => 'Triage Requested',
    ),
  ),
  'dn_paths' => 
  array (
    'patient_photo_path' => 'dn_patient_photo',
    'patient_id_path' => 'dn_patient_id',
    'patient_card_path' => 'dn_patient_card',
    'sponsor_contract_attachment_path' => 'dn_sponsor_contract_attachment',
    'customer_id_attachment_path' => 'dn_customer_id_attachment',
    'file_attachment_path' => 'dn_file_attachment',
  ),
  'dompdf' => 
  array (
    'show_warnings' => false,
    'orientation' => 'portrait',
    'defines' => 
    array (
      'font_dir' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\fonts/',
      'font_cache' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\fonts/',
      'temp_dir' => 'C:\\Users\\jason\\AppData\\Local\\Temp',
      'chroot' => 'C:\\laragon\\www\\ims_beta_v_01',
      'enable_font_subsetting' => false,
      'pdf_backend' => 'CPDF',
      'default_media_type' => 'screen',
      'default_paper_size' => 'a4',
      'default_font' => 'serif',
      'dpi' => 96,
      'enable_php' => false,
      'enable_javascript' => true,
      'enable_remote' => true,
      'font_height_ratio' => 1.1,
      'enable_html5_parser' => false,
    ),
  ),
  'excel' => 
  array (
    'exports' => 
    array (
      'chunk_size' => 1000,
      'pre_calculate_formulas' => false,
      'strict_null_comparison' => false,
      'csv' => 
      array (
        'delimiter' => ',',
        'enclosure' => '"',
        'line_ending' => '
',
        'use_bom' => false,
        'include_separator_line' => false,
        'excel_compatibility' => false,
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
    ),
    'imports' => 
    array (
      'read_only' => true,
      'ignore_empty' => false,
      'heading_row' => 
      array (
        'formatter' => 'slug',
      ),
      'csv' => 
      array (
        'delimiter' => ',',
        'enclosure' => '"',
        'escape_character' => '\\',
        'contiguous' => false,
        'input_encoding' => 'UTF-8',
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
    ),
    'extension_detector' => 
    array (
      'xlsx' => 'Xlsx',
      'xlsm' => 'Xlsx',
      'xltx' => 'Xlsx',
      'xltm' => 'Xlsx',
      'xls' => 'Xls',
      'xlt' => 'Xls',
      'ods' => 'Ods',
      'ots' => 'Ods',
      'slk' => 'Slk',
      'xml' => 'Xml',
      'gnumeric' => 'Gnumeric',
      'htm' => 'Html',
      'html' => 'Html',
      'csv' => 'Csv',
      'tsv' => 'Csv',
      'pdf' => 'Dompdf',
    ),
    'value_binder' => 
    array (
      'default' => 'Maatwebsite\\Excel\\DefaultValueBinder',
    ),
    'cache' => 
    array (
      'driver' => 'memory',
      'batch' => 
      array (
        'memory_limit' => 60000,
      ),
      'illuminate' => 
      array (
        'store' => NULL,
      ),
    ),
    'transactions' => 
    array (
      'handler' => 'db',
    ),
    'temporary_files' => 
    array (
      'local_path' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\framework/laravel-excel',
      'remote_disk' => NULL,
      'remote_prefix' => NULL,
      'force_resync_remote' => NULL,
    ),
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\app',
      ),
      'public' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\app/public',
        'url' => 'http://localhost/storage',
        'visibility' => 'public',
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'bucket' => '',
        'url' => NULL,
        'endpoint' => NULL,
      ),
    ),
    'links' => 
    array (
      'C:\\laragon\\www\\ims_beta_v_01\\public\\storage' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\app/public',
    ),
  ),
  'flare' => 
  array (
    'key' => NULL,
    'reporting' => 
    array (
      'anonymize_ips' => true,
      'collect_git_information' => false,
      'report_queries' => true,
      'maximum_number_of_collected_queries' => 200,
      'report_query_bindings' => true,
      'report_view_data' => true,
      'grouping_type' => NULL,
      'report_logs' => true,
      'maximum_number_of_collected_logs' => 200,
      'censor_request_body_fields' => 
      array (
        0 => 'password',
      ),
    ),
    'send_logs_as_events' => true,
    'censor_request_body_fields' => 
    array (
      0 => 'password',
    ),
  ),
  'hashing' => 
  array (
    'driver' => 'bcrypt',
    'bcrypt' => 
    array (
      'rounds' => 10,
    ),
    'argon' => 
    array (
      'memory' => 1024,
      'threads' => 2,
      'time' => 2,
    ),
  ),
  'ignition' => 
  array (
    'editor' => 'phpstorm',
    'theme' => 'light',
    'enable_share_button' => true,
    'register_commands' => false,
    'ignored_solution_providers' => 
    array (
      0 => 'Facade\\Ignition\\SolutionProviders\\MissingPackageSolutionProvider',
    ),
    'enable_runnable_solutions' => NULL,
    'remote_sites_path' => '',
    'local_sites_path' => '',
    'housekeeping_endpoint_prefix' => '_ignition',
  ),
  'image' => 
  array (
    'driver' => 'gd',
  ),
  'invoices' => 
  array (
    'date' => 
    array (
      'format' => 'Y-m-d',
      'pay_until_days' => 7,
    ),
    'serial_number' => 
    array (
      'series' => 'AA',
      'sequence' => 1,
      'sequence_padding' => 5,
      'delimiter' => '.',
      'format' => '{SERIES}{DELIMITER}{SEQUENCE}',
    ),
    'currency' => 
    array (
      'code' => 'eur',
      'fraction' => 'ct.',
      'symbol' => '€',
      'decimals' => 2,
      'decimal_point' => '.',
      'thousands_separator' => '',
      'format' => '{VALUE} {SYMBOL}',
    ),
    'paper' => 
    array (
      'size' => 'a4',
      'orientation' => 'portrait',
    ),
    'disk' => 'local',
    'seller' => 
    array (
      'class' => 'LaravelDaily\\Invoices\\Classes\\Seller',
      'attributes' => 
      array (
        'name' => 'Towne, Smith and Ebert',
        'address' => '89982 Pfeffer Falls Damianstad, CO 66972-8160',
        'code' => '41-1985581',
        'vat' => '123456789',
        'phone' => '760-355-3930',
        'custom_fields' => 
        array (
          'SWIFT' => 'BANK101',
        ),
      ),
    ),
    'decimals' => 2,
    'logo' => 'http://i.imgur.com/t9G3rFM.png',
    'logo_height' => 60,
    'business_details' => 
    array (
      'name' => 'Laravel',
      'id' => '1234567890',
      'phone' => '+34 123 456 789',
      'location' => 'Main Street 1st',
      'zip' => '08241',
      'city' => 'Barcelona',
      'country' => 'Spain',
    ),
    'footnote' => '',
    'tax_rates' => 
    array (
      0 => 
      array (
        'name' => '',
        'tax' => 0,
        'tax_type' => 'percentage',
      ),
    ),
    'due_date' => 'Oct 15th ,2026',
    'with_pagination' => true,
    'duplicate_header' => false,
  ),
  'log-viewer' => 
  array (
    'enabled' => true,
    'route_domain' => NULL,
    'route_path' => 'log-viewer',
    'back_to_system_url' => 'http://localhost',
    'back_to_system_label' => NULL,
    'timezone' => NULL,
    'middleware' => 
    array (
      0 => 'web',
      1 => 'Opcodes\\LogViewer\\Http\\Middleware\\AuthorizeLogViewer',
    ),
    'api_middleware' => 
    array (
      0 => 'Opcodes\\LogViewer\\Http\\Middleware\\EnsureFrontendRequestsAreStateful',
      1 => 'Opcodes\\LogViewer\\Http\\Middleware\\AuthorizeLogViewer',
    ),
    'hosts' => 
    array (
      'local' => 
      array (
        'name' => 'Local',
      ),
    ),
    'include_files' => 
    array (
      0 => '*.log',
      1 => '**/*.log',
      2 => '/var/log/httpd/*',
      3 => '/var/log/nginx/*',
      4 => '/opt/homebrew/var/log/nginx/*',
      5 => '/opt/homebrew/var/log/httpd/*',
      6 => '/opt/homebrew/var/log/php-fpm.log',
      7 => '/opt/homebrew/var/log/postgres*log',
      8 => '/opt/homebrew/var/log/redis*log',
      9 => '/opt/homebrew/var/log/supervisor*log',
    ),
    'exclude_files' => 
    array (
    ),
    'hide_unknown_files' => true,
    'shorter_stack_trace_excludes' => 
    array (
      0 => '/vendor/symfony/',
      1 => '/vendor/laravel/framework/',
      2 => '/vendor/barryvdh/laravel-debugbar/',
    ),
    'cache_driver' => NULL,
    'lazy_scan_chunk_size_in_mb' => 50,
    'strip_extracted_context' => true,
  ),
  'logging' => 
  array (
    'default' => 'stack',
    'channels' => 
    array (
      'stack' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'single',
        ),
        'ignore_exceptions' => false,
      ),
      'single' => 
      array (
        'driver' => 'single',
        'path' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\logs/laravel.log',
        'level' => 'debug',
      ),
      'daily' => 
      array (
        'driver' => 'daily',
        'path' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\logs/laravel.log',
        'level' => 'debug',
        'days' => 14,
      ),
      'slack' => 
      array (
        'driver' => 'slack',
        'url' => NULL,
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => 'debug',
      ),
      'papertrail' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\SyslogUdpHandler',
        'handler_with' => 
        array (
          'host' => NULL,
          'port' => NULL,
        ),
      ),
      'stderr' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\StreamHandler',
        'formatter' => NULL,
        'with' => 
        array (
          'stream' => 'php://stderr',
        ),
      ),
      'syslog' => 
      array (
        'driver' => 'syslog',
        'level' => 'debug',
      ),
      'errorlog' => 
      array (
        'driver' => 'errorlog',
        'level' => 'debug',
      ),
      'null' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\NullHandler',
      ),
      'emergency' => 
      array (
        'path' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\logs/laravel.log',
      ),
    ),
  ),
  'mail' => 
  array (
    'default' => 'smtp',
    'mailers' => 
    array (
      'smtp' => 
      array (
        'transport' => 'smtp',
        'host' => 'mailpit',
        'port' => '1025',
        'encryption' => NULL,
        'username' => NULL,
        'password' => NULL,
        'timeout' => NULL,
        'auth_mode' => NULL,
      ),
      'ses' => 
      array (
        'transport' => 'ses',
      ),
      'mailgun' => 
      array (
        'transport' => 'mailgun',
      ),
      'postmark' => 
      array (
        'transport' => 'postmark',
      ),
      'sendmail' => 
      array (
        'transport' => 'sendmail',
        'path' => '/usr/sbin/sendmail -bs',
      ),
      'log' => 
      array (
        'transport' => 'log',
        'channel' => NULL,
      ),
      'array' => 
      array (
        'transport' => 'array',
      ),
    ),
    'from' => 
    array (
      'address' => 'hello@example.com',
      'name' => 'Laravel',
    ),
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => 'C:\\laragon\\www\\ims_beta_v_01\\resources\\views/vendor/mail',
      ),
    ),
  ),
  'mqtt-client' => 
  array (
    'default_connection' => 'default',
    'connections' => 
    array (
      'default' => 
      array (
        'host' => 'erpeth.com',
        'port' => 1883,
        'protocol' => '3.1',
        'client_id' => NULL,
        'use_clean_session' => true,
        'enable_logging' => true,
        'log_channel' => NULL,
        'repository' => 'PhpMqtt\\Client\\Repositories\\MemoryRepository',
        'connection_settings' => 
        array (
          'tls' => 
          array (
            'enabled' => false,
            'allow_self_signed_certificate' => false,
            'verify_peer' => true,
            'verify_peer_name' => true,
            'ca_file' => NULL,
            'ca_path' => NULL,
            'client_certificate_file' => NULL,
            'client_certificate_key_file' => NULL,
            'client_certificate_key_passphrase' => NULL,
          ),
          'auth' => 
          array (
            'username' => 'admin',
            'password' => 'Lock@Admin',
          ),
          'last_will' => 
          array (
            'topic' => NULL,
            'message' => NULL,
            'quality_of_service' => 0,
            'retain' => false,
          ),
          'connect_timeout' => 60,
          'socket_timeout' => 5,
          'resend_timeout' => 10,
          'keep_alive_interval' => 10,
          'auto_reconnect' => 
          array (
            'enabled' => false,
            'max_reconnect_attempts' => 3,
            'delay_between_reconnect_attempts' => 0,
          ),
        ),
      ),
    ),
  ),
  'permission' => 
  array (
    'models' => 
    array (
      'permission' => 'Spatie\\Permission\\Models\\Permission',
      'role' => 'Spatie\\Permission\\Models\\Role',
    ),
    'table_names' => 
    array (
      'roles' => 'roles',
      'permissions' => 'permissions',
      'model_has_permissions' => 'model_has_permissions',
      'model_has_roles' => 'model_has_roles',
      'role_has_permissions' => 'role_has_permissions',
    ),
    'column_names' => 
    array (
      'model_morph_key' => 'model_id',
    ),
    'display_permission_in_exception' => false,
    'display_role_in_exception' => false,
    'enable_wildcard_permission' => false,
    'cache' => 
    array (
      'expiration_time' => 
      DateInterval::__set_state(array(
         'y' => 0,
         'm' => 0,
         'd' => 0,
         'h' => 24,
         'i' => 0,
         's' => 0,
         'f' => 0.0,
         'weekday' => 0,
         'weekday_behavior' => 0,
         'first_last_day_of' => 0,
         'invert' => 0,
         'days' => false,
         'special_type' => 0,
         'special_amount' => 0,
         'have_weekday_relative' => 0,
         'have_special_relative' => 0,
      )),
      'key' => 'spatie.permission.cache',
      'model_key' => 'name',
      'store' => 'default',
    ),
  ),
  'queue' => 
  array (
    'default' => 'sync',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
        'after_commit' => false,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => 0,
        'after_commit' => false,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => '',
        'secret' => '',
        'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
        'queue' => 'default',
        'suffix' => NULL,
        'region' => 'us-east-1',
        'after_commit' => false,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => NULL,
        'after_commit' => false,
      ),
    ),
    'failed' => 
    array (
      'driver' => 'database-uuids',
      'database' => 'mysql',
      'table' => 'failed_jobs',
    ),
  ),
  'report-generator' => 
  array (
    'flush' => false,
    'pdfLibrary' => 'snappy',
  ),
  'sanctum' => 
  array (
    'stateful' => 
    array (
      0 => 'localhost',
      1 => 'localhost:3000',
      2 => '127.0.0.1',
      3 => '127.0.0.1:8000',
      4 => '::1',
      5 => 'localhost',
    ),
    'guard' => 
    array (
      0 => 'web',
    ),
    'expiration' => NULL,
    'middleware' => 
    array (
      'verify_csrf_token' => 'App\\Http\\Middleware\\VerifyCsrfToken',
      'encrypt_cookies' => 'App\\Http\\Middleware\\EncryptCookies',
    ),
  ),
  'services' => 
  array (
    'mailgun' => 
    array (
      'domain' => NULL,
      'secret' => NULL,
      'endpoint' => 'api.mailgun.net',
    ),
    'postmark' => 
    array (
      'token' => NULL,
    ),
    'ses' => 
    array (
      'key' => '',
      'secret' => '',
      'region' => 'us-east-1',
    ),
    'gemini' => 
    array (
      'api_key' => NULL,
    ),
  ),
  'session' => 
  array (
    'driver' => 'file',
    'lifetime' => '120',
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\framework/sessions',
    'connection' => NULL,
    'table' => 'sessions',
    'store' => NULL,
    'lottery' => 
    array (
      0 => 2,
      1 => 100,
    ),
    'cookie' => 'laravel_session',
    'path' => '/',
    'domain' => NULL,
    'secure' => NULL,
    'http_only' => true,
    'same_site' => 'lax',
  ),
  'spa' => 
  array (
    'languages_spa' => 
    array (
      1 => 'Amharic',
      2 => 'English',
      3 => 'Spanish',
      4 => 'French',
      5 => 'German',
      6 => 'Italian',
      7 => 'Portuguese',
      8 => 'Russian',
      9 => 'Chinese',
      10 => 'Japanese',
      11 => 'Korean',
      12 => 'Arabic',
      13 => 'Hindi',
      14 => 'Turkish',
      15 => 'Dutch',
      16 => 'Polish',
    ),
  ),
  'tinker' => 
  array (
    'commands' => 
    array (
    ),
    'alias' => 
    array (
    ),
    'dont_alias' => 
    array (
      0 => 'App\\Nova',
    ),
  ),
  'trustedproxy' => 
  array (
    'proxies' => NULL,
    'headers' => 94,
  ),
  'view' => 
  array (
    'paths' => 
    array (
      0 => 'C:\\laragon\\www\\ims_beta_v_01\\resources\\views',
    ),
    'compiled' => 'C:\\laragon\\www\\ims_beta_v_01\\storage\\framework\\views',
  ),
  'websockets' => 
  array (
    'dashboard' => 
    array (
      'port' => 6001,
    ),
    'apps' => 
    array (
      0 => 
      array (
        'id' => '2021192',
        'name' => 'Laravel',
        'key' => 'a93a447b170a2510c513',
        'secret' => 'd616c04bc6bf0730653e',
        'path' => NULL,
        'capacity' => NULL,
        'enable_client_messages' => false,
        'enable_statistics' => true,
      ),
    ),
    'app_provider' => 'BeyondCode\\LaravelWebSockets\\Apps\\ConfigAppProvider',
    'allowed_origins' => 
    array (
    ),
    'max_request_size_in_kb' => 250,
    'path' => 'laravel-websockets',
    'middleware' => 
    array (
      0 => 'web',
      1 => 'BeyondCode\\LaravelWebSockets\\Dashboard\\Http\\Middleware\\Authorize',
    ),
    'statistics' => 
    array (
      'model' => 'BeyondCode\\LaravelWebSockets\\Statistics\\Models\\WebSocketsStatisticsEntry',
      'logger' => 'BeyondCode\\LaravelWebSockets\\Statistics\\Logger\\HttpStatisticsLogger',
      'interval_in_seconds' => 60,
      'delete_statistics_older_than_days' => 60,
      'perform_dns_lookup' => false,
    ),
    'ssl' => 
    array (
      'local_cert' => NULL,
      'local_pk' => NULL,
      'passphrase' => NULL,
    ),
    'channel_manager' => 'BeyondCode\\LaravelWebSockets\\WebSockets\\Channels\\ChannelManagers\\ArrayChannelManager',
  ),
  'datatables-buttons' => 
  array (
    'namespace' => 
    array (
      'base' => 'DataTables',
      'model' => '',
    ),
    'pdf_generator' => 'snappy',
    'snappy' => 
    array (
      'options' => 
      array (
        'no-outline' => true,
        'margin-left' => '0',
        'margin-right' => '0',
        'margin-top' => '10mm',
        'margin-bottom' => '10mm',
      ),
      'orientation' => 'landscape',
    ),
    'parameters' => 
    array (
      'dom' => 'Bfrtip',
      'order' => 
      array (
        0 => 
        array (
          0 => 0,
          1 => 'desc',
        ),
      ),
      'buttons' => 
      array (
        0 => 'create',
        1 => 'export',
        2 => 'print',
        3 => 'reset',
        4 => 'reload',
      ),
    ),
    'generator' => 
    array (
      'columns' => 'id,add your columns,created_at,updated_at',
      'buttons' => 'create,export,print,reset,reload',
      'dom' => 'Bfrtip',
    ),
  ),
  'datatables-html' => 
  array (
    'namespace' => 'LaravelDataTables',
    'table' => 
    array (
      'class' => 'table',
      'id' => 'dataTableBuilder',
    ),
    'callback' => 
    array (
      0 => '$',
      1 => '$.',
      2 => 'function',
    ),
    'script' => 'datatables::script',
    'editor' => 'datatables::editor',
  ),
);
