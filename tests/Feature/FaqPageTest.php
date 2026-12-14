<?php

it('renders the FAQ page', function () {
    $this->get(route('faq'))
        ->assertOk()
        ->assertSee('Frequently asked questions')
        ->assertSee('About CleanSea')
        ->assertSee('Donations')
        ->assertSee('Account')
        ->assertSee('Still have a question?');
});
