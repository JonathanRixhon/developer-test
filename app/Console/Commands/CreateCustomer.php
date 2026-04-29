<?php

namespace App\Console\Commands;

use App\Models\Customer;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('customer:create {--name=} {--email=} {--password=}')]
#[Description('Command description')]
class CreateCustomer extends Command
{
    private Validator $validator;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->validator = ValidatorFacade::make($this->options(), ['email' => 'email|unique:customers']);

        $name = $this->getFullName();
        $email = $this->getEmail();
        $password = $this->getPassword();

        $customer = new Customer;
        $customer->name = $name;
        $customer->email = $email;
        $customer->password = $password;
        $customer->email_verified_at = now();
        $customer->remember_token = Str::random(10);

        if ($customer->save()) {
            $this->info("The customer $customer->name with the email $customer->email has been created");

            return Command::SUCCESS;
        }

        return Command::FAILURE;
    }

    private function getFullName(): string
    {
        return $this->option('name')
            ? $this->option('name')
            : text(
                label: 'Full name',
                placeholder: 'Ex: John Doe',
                required: true
            );
    }

    private function getEmail(): string
    {
        if ($this->validator->errors()->has('email')) {
            return text(
                label: 'Email',
                placeholder: 'Ex: John Doe',
                validate: ['email' => 'email|unique:customers'],
                required: true
            );
        }

        return $this->option('email');
    }

    private function getPassword(): string
    {
        $password = $this->option('password')
            ? $this->option('password')
            : password(
                label: 'Password',
                placeholder: 'Ex: NOT QWERTY',
                hint: 'Leave empty to let the app generate it',
            );
            
        return $password
            ? $password
            : Str::random(40);
    }
}
