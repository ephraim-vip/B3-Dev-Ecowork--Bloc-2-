<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Sleep;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class RegistrationTest extends DuskTestCase
{
    /**
     * A Dusk test example.
     */
    public function testExample(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/register')
          ->typeSlowly('name', 'Sidibé Armel')
          ->typeSlowly('email', 'Sidibe@gmail.com')
          ->typeSlowly('password', 'secret')
          ->typeSlowly('password_confirmation', 'secret')
          ->press('register')
          -> assertPathIs('/dashboard');
                 Sleep::for(3)->second();
                 $browser->visit('/categories');
        });
    }
}
