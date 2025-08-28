<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
    protected $fillable=['title','body','user_id','image'];
    //relation  -> users

    // one to one => user -> one profile

    // one to many => user -> posts

    // many to many => order -> products   => product => orders

    // user  have many posts

    // post have one user


    // commnts  => users -> posts
    // comment -> user_id

    // post => comment post ?????
    // user_id

    public function  user(){
        return $this->belongsTo(User::class); /// belongs to -> forign key
    }

    // have many comments

    public function comments(){
        return $this->hasMany(Comment::class);
    }


}
