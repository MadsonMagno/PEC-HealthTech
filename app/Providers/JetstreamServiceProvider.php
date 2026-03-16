<?php

namespace App\Providers;

use App\Actions\Jetstream\DeleteUser;
use Illuminate\Support\ServiceProvider;
use Laravel\Jetstream\Jetstream;
use App\Models\User;
use App\Ldap\User as LdapUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Fortify;
use LdapRecord\Container;

class JetstreamServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configurePermissions();

        Jetstream::deleteUsersUsing(DeleteUser::class);


        Fortify::authenticateUsing(function (Request $request) {

            $colaborador = strpos($request->email, '@hospitaldaher.com.br');

            $user = User::where('email', $request->email)->first();

            if($colaborador){
                $name = str_replace('@hospitaldaher.com.br','', $request->email);
                $connection = Container::getConnection('default');
                $ldapuser = LdapUser::findByOrFail('samaccountname', $name);
                if ($connection->auth()->attempt($ldapuser->getDn(), $request->password)) {
                    $user = User::where('email', $request->email)->first();
                    if ($user ){
                        return $user;
                    }
                }
            }


            if ($user && Hash::check($request->password, $user->password)) {
                return $user;
            }

        });


    }

    /**
     * Configure the permissions that are available within the application.
     */
    protected function configurePermissions(): void
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        Jetstream::permissions([
            'create',
            'read',
            'update',
            'delete',
        ]);
    }
}
