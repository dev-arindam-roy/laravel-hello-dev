<?php

namespace App\Console\Commands\User;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Spatie\Permission\Models\Role;
use App\Models\UserAdditionalInformation;
use App\Models\UserBusinessAccountUser;
use App\Models\UserAccountBusiness;
use App\Models\UserAccount;
use App\Models\UserProfile;
use App\Models\User;
use DB;

class CreateUserModuleAnotherWay extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'onex:user-module-way2 {action?} {--count=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create user module by atrisan command';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {

            $businessAccounts = [];
            $businessAccountUsers = [];

            $moduleAction = $this->argument('action');
            $randomUserCount = !empty($this->option('count')) ? $this->option('count') : 2; 

            if (!empty($randomUserCount) && $randomUserCount > 2) {
                $this->error('Maximum accepted user count is 2');
                return false;
            }

            $isConfirm = $this->ask('Are you sure, You want to create new users? (Y/N)');
            
            if (strtolower($isConfirm) == 'y') {
                $this->comment('System is randomly creating ' . $randomUserCount . ' business account users');
                $this->line('Please wait...');

                if (!empty($moduleAction)) {
                    if ($moduleAction == 'fresh') {
                        $this->comment('System will delete existing user module from the database and will create a fresh user module dataset');
                        DB::table('users')->delete();
                    }
                }
                
                $this->output->progressStart($randomUserCount);
                for ($i = 1; $i <= $randomUserCount; $i++) {

                    //Create an user and user profile
                    $user = User::factory()
                    ->has(UserProfile::factory()->state(function (array $attributes, User $user) {
                        return ['deleted_at' => $user->deleted_at];
                    }), 'userProfile')->create();

                    //Create an user's additional information
                    $userAdditionalInformation = UserAdditionalInformation::factory()
                    ->state(function (array $attributes) use ($user) {
                        return [
                            'user_id' => $user->id,
                            'deleted_at' => $user->deleted_at,
                        ];
                    })
                    ->create(['user_id' => $user->id]);

                    //Create user accounts associated with the user
                    $userAccounts = UserAccount::factory()
                    ->count(rand(1, 5))
                    ->state(function (array $attributes) use ($user) {
                        return [
                            'user_id' => $user->id,
                            'deleted_at' => $user->deleted_at,
                        ];
                    })
                    ->create(['user_id' => $user->id]);

                    //Create user's multiple businesses account
                    foreach ($userAccounts as $userAccount) {
                        $userBusinessAccounts[] = UserAccountBusiness::factory()
                        ->state(function (array $attributes) use ($user, $userAccount) {
                            return [
                                'user_id' => $user->id,
                                'user_account_id' => $userAccount->id,
                                'deleted_at' => $user->deleted_at,
                            ];
                        })
                        ->create(['user_account_id' => $userAccount->id]);
                    }

                    //Create multiple users associated with each business account
                    if (isset($userBusinessAccounts) && !empty($userBusinessAccounts)) {
                        foreach ($userBusinessAccounts as $userBusinessAccount) {
                            UserBusinessAccountUser::factory()
                            ->count(rand(5, 15))
                            ->state(function (array $attributes) use ($userBusinessAccount, &$businessAccounts, &$businessAccountUsers) {

                                // Check if the data already exists to prevent duplicates
                                $existing = array_filter($businessAccounts, function ($item) use ($userBusinessAccount) {
                                    return $item['user_id'] === $userBusinessAccount->user_id && 
                                        $item['user_account_id'] === $userBusinessAccount->user_account_id &&
                                        $item['user_business_account_id'] === $userBusinessAccount->id;
                                });

                                if (empty($existing)) {
                                    $businessAccounts[] = [
                                        'user_id' => $userBusinessAccount->user_id,
                                        'user_account_id' => $userBusinessAccount->user_account_id,
                                        'user_business_account_id' => $userBusinessAccount->id
                                    ];
                                }
                                // Create new users for business accounts
                                $businessAccountUserId = User::factory()->create()->id;
                                $businessAccountUsers[] = [
                                    'user_id' => $businessAccountUserId,
                                    'user_account_id' => $userBusinessAccount->user_account_id
                                ];

                                return [
                                    'user_id' => User::factory()->create()->id,
                                    'user_account_id' => $userBusinessAccount->user_account_id,
                                    'user_business_account_id' => $userBusinessAccount->id,
                                    'deleted_at' => $userBusinessAccount->deleted_at,
                                ];
                            })
                            ->create(['user_business_account_id' => $userBusinessAccount->id]);
                        }
                    }

                    sleep(1);
                    $this->output->progressAdvance();
                }
                $this->output->progressFinish();
                $this->line('Done!');

                $this->comment('System is randomly creating multiple operational users for the given business accounts');
                $this->line('Please wait...');
                DB::table('user_business_account_users')->insert($businessAccounts);
                $this->line('Done!');

                $this->comment('System is randomly generating roles and permissions for all the users');
                $this->line('Please wait...');

                $superAdminRole = Role::findByName('Super-Admin', 'web');
                foreach ($businessAccounts as $users) {
                    DB::table('model_has_roles')->insert([
                        'role_id' => $superAdminRole->id,
                        'model_type' => User::class,
                        'model_id' => $users['user_id'],
                        'user_account_id' => $users['user_account_id'],
                    ]);
                }
                foreach ($businessAccountUsers as $users) {
                    $randomRole = Role::where('name', '!=', 'Super-Admin')
                        ->inRandomOrder()
                        ->first();
                    DB::table('model_has_roles')->insert([
                        'role_id' => $randomRole->id,
                        'model_type' => User::class,
                        'model_id' => $users['user_id'],
                        'user_account_id' => $users['user_account_id'],
                    ]);
                }
                $this->line('Done!');

                $this->info('Currently, system has been successfully created ' . $randomUserCount . ' business accounts');

                $totalBusinessUserCount = UserAccount::distinct('user_id')->count();
                $this->info('Total business users is = ' . $totalBusinessUserCount);
                
                $totalBusinessAccountCount = UserAccountBusiness::count();
                $this->info('Total business account available in the system is = ' . $totalBusinessAccountCount);

                $totalUserCount = User::count();
                $this->info('Total users available in the system is = ' . $totalUserCount);
                
                app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
                $this->line('All Processes have been Completed Successfully.');
                $this->info('Done!');

            } else {
                $this->line('Cancelled!!');
            }
        } catch (\Exception $e) {
            $this->error('Query execution failed');
            $this->comment($e->getMessage());
            //return $e->getMessage();
        }
    }
}
