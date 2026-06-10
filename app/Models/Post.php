<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class Post extends Model
{
	use HasFactory, SoftDeletes, Prunable;

	public function prunable()
	{
		// ⚠️Sempre acaba chamando o método prune.(Ver dentro da trait Prunable)

		// dd('prunable called');

		return static::onlyTrashed(); // select * from posts where deleted_at is not null
		// ->where(
		// 	'deleted_at',
		// 	'<=',
		// 	now()->subDays(30)
		// );
	}

	protected static function booted()
	{
		static::deleting(function (Post $post) {
			Log::info("deleting post {$post->id}");
		});

		static::deleted(function (Post $post) {
			Log::info("post {$post->id} deleted");
		});
	}

	public function user():BelongsTo
	{
		return $this->belongsTo(User::class);
	}
}
