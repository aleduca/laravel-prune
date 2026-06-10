<?php

namespace Database\Factories;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
	protected $model = AuditLog::class;

	public function definition(): array
	{
		$events = [
			'Login realizado',
			'Logout realizado',
			'Senha alterada',
			'Perfil atualizado',
			'Post criado',
			'Post atualizado',
			'Post excluído',
			'Comentário criado',
			'Comentário removido',
			'Categoria criada',
			'Categoria atualizada',
			'Permissão concedida',
			'Role atribuída',
		];

		return [
			'event' => fake()->randomElement($events),
			'user_name' => fake()->name(),
			'description' => fake()->sentence(),
		];
	}
}
