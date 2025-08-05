<?php
/**
 * Created by PhpStorm.
 * User: dell
 * Date: 2019-01-01
 * Time: 2:45 PM
 */

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class GradeStep extends Model
{
    protected $table = 'mas_gradestep';
    protected $primaryKey = "Id";
    public $timestamps = false;
    protected $fillable = ["Id","GradeId","Name","Status",
        "StartingSalary","FirstIncrement","SecondSalary","SecondIncrement","ThirdSalary","ThirdIncrement","Increment","EndingSalary",
        "PayScale","CreatedBy","EditedBy","updated_at"];
}
