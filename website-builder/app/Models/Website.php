<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Website extends Model { protected $fillable=['user_id','business_name','city','slug','input_data','draft_data','published_data','status','open_questions','source_records']; protected function casts(): array { return ['input_data'=>'array','draft_data'=>'array','published_data'=>'array','open_questions'=>'array','source_records'=>'array']; } }
