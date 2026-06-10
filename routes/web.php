<?php

use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	$posts = Post::query()
			->withTrashed()
			->with('user')
			->paginate(100);

	return view(
		'home',
		[
			'posts' => $posts,
			'totalPosts' => Post::withTrashed()->count(),
			'keep' => Post::count(),
			'trashedPosts' => Post::query()
				->onlyTrashed()
				->count(),
		]
	);
})->name('home');

Route::post('/prunbable/run', function () {
	(new Post)->pruneAll(); // o pruneAll chama o prunable do Model Post

	return back();
})->name('prunable.run');
