<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasApiTokens, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public $appends = ['user_image_url', 'format_created_at', 'gender_text', 'status_text'];

    public function getUserImageUrlAttribute(){
        return get_uploaded_image_url($this->user_image,'user_image_upload_dir');
    }

    /*public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }*/

    public function company()
    {
        return $this->hasOne(Companies::class);
    }
    public function getFormatCreatedAtAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }

    public function getGenderTextAttribute()
    {
        if($this->gender== 1){
            return 'Male';
        } elseif ($this->gender==2){
            return 'Female';
        } else {
            return 'N/A';
        }
    }

    public function driver_details(){
        return $this->hasOne(DriverDetails::class,'user_id');
    }

    /**
     * Relationship with the Complaint model as a complainant.
     */
    public function complaints()
    {
        return $this->hasMany(Complaints::class, 'complainant_id');
    }

    public function driverCompany(){
        return $this->belongsTo(Companies::class, 'company_id', 'id');
    }
    public function getStatusTextAttribute()
    {
        return match($this->status){
            1 => 'Active',
            0 => 'Inactive',
            default => 'No Status!',
        };
    }

    public function driverBookings()
    {
        return $this->hasMany(Bookings::class, 'driver_id');
    }

    public function userBookings()
    {
        return $this->hasMany(Bookings::class, 'user_id');
    }

}
