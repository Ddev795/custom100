namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BasicSetup extends Model
{
    protected $table = 'table_basic_setup';

    protected $fillable = [
        'site_name',
        'site_logo',
        'css',
    ];

    protected $casts = [
        'css' => 'array', // automatically cast JSON to array
    ];
}
