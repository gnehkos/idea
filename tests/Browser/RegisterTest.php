<?php

it('registers a user', function(){
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'John@gmail.com')
        ->fill('password', '123123123')
        ->click('Create Account')
        ->assertPathIs('/');
});