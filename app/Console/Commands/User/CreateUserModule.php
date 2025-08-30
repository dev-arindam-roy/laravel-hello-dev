<?php

namespace App\Console\Commands\User;

use Illuminate\Console\Command;
use function Laravel\Prompts\text;
use function Laravel\Prompts\select;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Spatie\Permission\Models\Role;
use App\Models\UserAdditionalInformation;
use App\Models\UserBusinessAccountUser;
use App\Models\UserAccountBusiness;
use App\Models\UserAccount;
use App\Models\UserProfile;
use App\Models\User;
use DB;

class CreateUserModule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'onex:user-module {action?} {--count=}';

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
            $randomUserCount = $this->option('count');
            
            if (empty($randomUserCount)) {
                $randomUserCount = text(
                    label: 'How many business users, you want to create?',
                    placeholder: 'Enter a value',
                    default: 10,
                    hint: 'Maximum value is 10',
                    required: 'Please enter a value.'
                );
            }

            if (!empty($randomUserCount) && $randomUserCount > 10) {
                $this->error('Maximum accepted user count is 10');
                return false;
            }

            if (empty($moduleAction)) {
                $moduleAction = select(
                    label: 'Are you want to create a fresh user module?',
                    options: [
                        'yes' => 'Yes',
                        'no' => 'No'
                    ],
                    default: 'yes'
                );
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
                    User::factory()
                    ->has(
                        UserProfile::factory()
                        ->state(function (array $attributes, User $user) {
                            return [
                                'deleted_at' => $user->deleted_at
                            ];
                        }),
                        'userProfile'
                    )
                    ->has(
                        UserAdditionalInformation::factory()
                        ->state(function (array $attributes, User $user) {
                            return [
                                'deleted_at' => $user->deleted_at
                            ];
                        }),
                        'userAdditionalInfo'
                    )
                    ->has(
                        UserAccount::factory()
                        ->count(rand(1, 5))
                        ->state(function (array $attributes, User $user) {
                            return [
                                'deleted_at' => $user->deleted_at
                            ];
                        })
                        ->has(
                            UserAccountBusiness::factory()
                            ->state(function (array $attributes, UserAccount $userAccount) {
                                return [
                                    'user_id' => $userAccount->user_id,
                                    'deleted_at' => $userAccount->deleted_at
                                ];
                            })
                            ->has(
                                UserBusinessAccountUser::factory()
                                ->count(rand(5, 15))
                                ->state(function (array $attributes, UserAccountBusiness $userAccountBusiness) use(&$businessAccounts, &$businessAccountUsers) {
                                    
                                    // Check if the data already exists to prevent duplicates
                                    $existing = array_filter($businessAccounts, function ($item) use ($userAccountBusiness) {
                                        return $item['user_id'] === $userAccountBusiness->user_id && 
                                            $item['user_account_id'] === $userAccountBusiness->user_account_id &&
                                            $item['user_business_account_id'] === $userAccountBusiness->id;
                                    });

                                    if (empty($existing)) {
                                        $businessAccounts[] = [
                                            'user_id' => $userAccountBusiness->user_id,
                                            'user_account_id' => $userAccountBusiness->user_account_id,
                                            'user_business_account_id' => $userAccountBusiness->id
                                        ];
                                    }
                                    // Create new users for business accounts
                                    $businessAccountUserId = User::factory()->create()->id;
                                    $businessAccountUsers[] = [
                                        'user_id' => $businessAccountUserId,
                                        'user_account_id' => $userAccountBusiness->user_account_id
                                    ];
                                    return [
                                        'user_id' => $businessAccountUserId,
                                        'user_account_id' => $userAccountBusiness->user_account_id,
                                        'deleted_at' => $userAccountBusiness->deleted_at
                                    ];
                                }),
                                'userBusinessAccountUsers'
                            ),
                            'userAccountBusiness'
                        ),
                        'userAccounts'
                    )
                    ->create();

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
