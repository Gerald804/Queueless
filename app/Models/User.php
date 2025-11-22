<?php
namespace  App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Specify custom primary key
    protected $primaryKey = 'userID';

    // If your primary key is NOT 'id', Laravel assumes it's not auto-incrementing.
    // Since yours is auto-increment, explicitly tell Laravel:
    public $incrementing = true;

    // If the primary key is an integer (not UUID), keep key type as int
    protected $keyType = 'int';

    // Mass assignable fields
    protected $fillable = [
        'name',
        'email',
        'areaofresidence',
        'phone',
        'password',
    ];

    // Hide sensitive fields
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casts
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
?>
<html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    
</body>
</html>
</html>
<p> Want to book an appointment </p>
<input type="button" class="btn" value="Book Appointment" onclick="window.location.href='booking.php'">
<br>
<br>
<br>
<a href="logout.php" class="btn">Logout</a>

