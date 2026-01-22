<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Place;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Reservation::class;

    public function definition(): array
    {
        $userIds = User::where('rol_id',3)->pluck('id')->toArray();

        $reservationDate = $this->faker->dateTimeBetween('now','+30 days')->format('Y-m-d');
        $startTime = $this->faker->numberBetween(8,17);
        $endTime = $startTime + 1;

        return [
            'user_id' => $this->faker->randomElement($userIds),
            'reservation_date' => $reservationDate,
            'start_time' => sprintf('%02d:00',$startTime),
            'end_time' => sprintf('%02d:00',$endTime),
            'reservation_status' => $this->faker->randomElement(['pendiente','confirmada','cancelada']),
            'payment_status' => $this->faker->randomElement(['pendiente','pagado','fallido']),
            'total_amount' => $this->faker->numberBetween(0, 200000),
        ];
    }
}

