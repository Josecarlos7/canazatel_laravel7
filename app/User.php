<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */


    protected $table='users';
    protected $primaryKey='ID_USU';

    // protected $fillable = [
    //     'name', 'email', 'password',
    // ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function sucursal(){
        return $this->hasMany('\App\Sucursal','ID_SUC','ID_SUC');//LO PONEMOS ASI PARA ESPECIFICAR QUE ES ID_SUC CON ID_SUC, SINO LARAVEL SE CONFUNDE
    }


    public static function validationStore($request){
        if (self::where('CI_USU',$request->ci_usu)->exists()) {
            $error="Un usuario con el CI ".$request->ci_usu." ya se encuentra registrado!";
            return $error;
        }
        if (self::where('email',$request->email)->exists()) {
            $error='El correo: "'.$request->email.'" ya se encuentra registrado!';
            return $error;
        }
    }
}
