<?php

namespace Modules\TransactionManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TransactionManagement\Entities\Transaction;
use Modules\UserManagement\Entities\User;
use Modules\TripManagement\Entities\TripRequest;

class TransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $debit = $this->faker->randomFloat(2, 0, 1000);
        $credit = $this->faker->randomFloat(2, 0, 1000);
        $balance = $credit - $debit;

        return [
            'attribute_id' => null,
            'attribute' => $this->faker->randomElement(['ride', 'parcel', 'wallet_recharge', 'commission']),
            'debit' => $debit,
            'credit' => $credit,
            'balance' => $balance,
            'user_id' => User::factory(),
            'account' => $this->faker->randomElement(['customer_wallet', 'driver_wallet', 'admin_commission']),
            'transaction_type' => $this->faker->randomElement(['debit', 'credit']),
            'trx_ref_id' => $this->faker->unique()->uuid(),
        ];
    }

    /**
     * State for ride transaction
     */
    public function ride()
    {
        return $this->state(function (array $attributes) {
            return [
                'attribute_id' => TripRequest::factory(),
                'attribute' => 'ride',
            ];
        });
    }

    /**
     * State for parcel transaction
     */
    public function parcel()
    {
        return $this->state(function (array $attributes) {
            return [
                'attribute' => 'parcel',
            ];
        });
    }

    /**
     * State for wallet recharge transaction
     */
    public function walletRecharge()
    {
        return $this->state(function (array $attributes) {
            return [
                'attribute' => 'wallet_recharge',
                'debit' => 0,
                'credit' => $this->faker->randomFloat(2, 10, 500),
                'transaction_type' => 'credit',
            ];
        });
    }

    /**
     * State for customer wallet
     */
    public function customerWallet()
    {
        return $this->state(function (array $attributes) {
            return [
                'account' => 'customer_wallet',
            ];
        });
    }

    /**
     * State for driver wallet
     */
    public function driverWallet()
    {
        return $this->state(function (array $attributes) {
            return [
                'account' => 'driver_wallet',
            ];
        });
    }

    /**
     * State for debit transaction
     */
    public function debit()
    {
        return $this->state(function (array $attributes) {
            return [
                'transaction_type' => 'debit',
                'credit' => 0,
                'debit' => $this->faker->randomFloat(2, 10, 500),
                'balance' => -1 * $this->faker->randomFloat(2, 10, 500),
            ];
        });
    }

    /**
     * State for credit transaction
     */
    public function credit()
    {
        return $this->state(function (array $attributes) {
            return [
                'transaction_type' => 'credit',
                'debit' => 0,
                'credit' => $this->faker->randomFloat(2, 10, 500),
            ];
        });
    }
}
